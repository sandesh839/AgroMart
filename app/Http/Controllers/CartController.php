<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\DiscountCoupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingCharge;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    //this method will add the product to the cart and return the cart view
    public function addToCart(Request $request)
    {
        $product = Product::with('images')->find($request->product_id);

        if($product == null){
            return response()->json([
                'status' => 'false',
                'message' => 'Product not found'
            ]);
        }

        $cartItem = Cart::search(function($cartItem) use ($product) {
            return $cartItem->id == $product->id;
        });

        if($cartItem->isNotEmpty()){
            return response()->json([
                'status' => 'false',
                'message' => 'Product is already added in cart'

            ]);
        }

        $productImage = $product->images->first();

        Cart::add(
            $product->id,
            $product->title,
            1,
            $product->price,
            ['image' => $productImage ? $productImage->image : ''] );

            $successMsg ='<strong>' . $product->title . '</strong>  added to cart successfully';
               session()->flash('success', $successMsg);



        return response()->json([
            'status' => 'true',
            'message' => 'Product added to cart successfully'
        ]);
    }



    //this method will return the cart view
        public function cart()
        {
            $cartContent = Cart::content();

            $productIds = [];
            foreach ($cartContent as $item) {
                $productIds[] = $item->id;
            }

            $cartProductImages = Product::with('images')
                ->whereIn('id', $productIds)
                ->get()
                ->mapWithKeys(function ($product) {
                    $firstImage = $product->images->first();
                    return [$product->id => $firstImage ? $firstImage->image : ''];
                });

            return view('front.cart', compact('cartContent', 'cartProductImages'));
        }



        //this fucntion is for update cart item quantity
        public function updateCart(Request $request)
        {
            $rowId = $request->rowId;
            $quantity = $request->qty;

            //check quantity available in stock
            $cartItem = Cart::get($rowId);
            $product = Product::find($cartItem->id);

            if($product->track_qty == 'Yes'){
                if($quantity <= $product->qty){
                   Cart::update($rowId, $quantity);

                 $message = 'Cart updated successfully';
                 $status = 'true';
                 session()->flash('success', $message);

                }
                else{
                    $message = 'Request.quantity('.$quantity.') is not available in stock';
                    $status = 'false';
                    session()->flash('error', $message);
                }
                }

                else{
                    Cart::update($rowId, $quantity);
                    $message = 'Cart updated successfully';
                    $status = 'true';
                    session()->flash('success', $message);
                }
            return response()->json([
                'status' => $status,
                'message' => $message
            ]);
        }


        //for remove item from cart
        public function deleteItem(Request $request)
        {
            $itemInfo = Cart::get($request->rowId);
            if($itemInfo ==null){
                $errorMsg = 'Item not found in cart';
                session()->flash('error', $errorMsg);

                return response()->json([
                    'status' => 'false',
                    'message' => $errorMsg
                ]);
            }
               Cart::remove($request->rowId);

                $successMsg = 'Item removed from cart successfully';
               session()->flash('success', $successMsg);

                return response()->json([
                    'status' => 'true',
                    'message' => $successMsg
                ]);
        }



        //for checkout page
        public function checkout()
        {
            $discount = 0;
            //if cart is empty then redirect to cart page with error message
            if(Cart::count() == 0){
                $errorMsg = 'Your cart is empty. Please add some products to checkout.';
                session()->flash('error', $errorMsg);
                return redirect()->route('front.cart');
            }

            //if user is not logged in then redirect to login page with error message
            if(!Auth::check()){

    session([
        'url.intended' => route('front.checkout')
    ]);

    return redirect()->route('account.login');
}


            //for get user saved address in checkout page
                $customerAddress = CustomerAddress::where('user_id', Auth::user()->id)->first();

            // session()->forget('url.intended');

            $countries = Country::orderBy('name', 'ASC')->get();



             $subTotal = Cart::subtotal(2, '.', '');

             //Apply discount code if available in session
            if(session()->has('discount_code')){
    $code = session()->get('discount_code');

    // Add this check to prevent the crash
    if (is_string($code)) {
        session()->forget('discount_code');
        return redirect()->route('front.checkout');
    }

    if($code->type == 'percent'){
           $discount = ($code->discount_amount / 100) * $subTotal;
            }
            else{
                $discount = $code->discount_amount;

            }
        }

            //calculate shipping here
            $shippingInfo = null;
            $totalQty = 0;
            $totalShippingCharge = 0;
            $grandTotal = 0;

            if($customerAddress != null){

            $userCountry = $customerAddress->country_id;

           $shippingInfo = ShippingCharge::where('country_id', $userCountry)->first();


           $totalQty = 0;
            $totalShippingCharge =0;
            $grandTotal = 0;

           //for calculate how many qty of each product in cart
           foreach(Cart::content() as $item){

            // $product = Product::find($item->id);
            // $item->available_qty = $product->qty;

            $totalQty += $item->qty;
           }

           $totalShippingCharge = $totalQty * $shippingInfo->amount;
           $grandTotal = ($subTotal - $discount) + $totalShippingCharge;
            }
            else{
                 $grandTotal = ($subTotal - $discount);
                 $totalShippingCharge = 0;
           }

            return view('front.checkout', compact('countries', 'customerAddress', 'shippingInfo', 'totalQty', 'totalShippingCharge', 'grandTotal', 'discount'));
        }



        //for process checkout form and place order
        public function processCheckout(Request $request)
{
    $subTotal = Cart::subtotal(2, '.', '');

    // step1 validate the form data
    $validator = Validator::make($request->all(), [
        'first_name' => 'required|string|min:5|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'country' => 'required|exists:countries,id',
        'address' => 'required|string|max:500',
        'state' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'zip' => 'required|string|max:20',
        'mobile' => 'required|string|max:20',
    ]);

    if($validator->fails()){
        return response()->json([
            'message' => 'Please fill all required fields correctly',
            'status' => 'false',
            'errors' => $validator->errors()
        ]);
    }

    // step 2- save user addresses
    $user = Auth::user();

    CustomerAddress::updateOrCreate(
        [
            'user_id' => $user->id,
        ],
        [
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'country_id' => $request->country,
            'address' => $request->address,
            'apartment' => $request->apartment,
            'state' => $request->state,
            'city' => $request->city,
            'zip' => $request->zip,
            'mobile' => $request->mobile,
        ]
    );

    // step-3 store data in orders table
    if($request->payment_method == 'cod'){

        $shipping = 0;
        $promoCode = '';
        $discount = 0;
        // $discountCodeId = NULL;

        // Apply discount code if available in session
        if(session()->has('discount_code')){
            $code = session()->get('discount_code');
            if($code->type == 'percent'){
                $discount = ($code->discount_amount / 100) * $subTotal;
            } else {
                $discount = $code->discount_amount;
            }
            $promoCode = $code->code;
        }

        // Calculate shipping charge and grand total here before place order
        $shippingInfo = ShippingCharge::where('country_id', $request->country)->first();
        $totalQty = 0;
        foreach(Cart::content() as $item){
            $totalQty += $item->qty;
        }

        if($shippingInfo != null){
            $shipping = $totalQty * $shippingInfo->amount;
        } else {
            $shippingInfo = ShippingCharge::where('country_id', 'rest_of_world')->first();
            // Added check to make sure 'rest_of_world' row actually exists to prevent crashes
            $shipping = ($shippingInfo != null) ? ($totalQty * $shippingInfo->amount) : 0;
        }

        // Calculate final grand total with the active values
        $grandTotal = ($subTotal - $discount) + $shipping;

        // --- REMOVED THE DUPLICATE RESET CODE FROM HERE ---

        // Place order and save calculations to database
        $order = new Order();
        $order->subtotal = $subTotal;
        $order->shipping = $shipping;     // Will now save the correct calculated amount
        $order->discount = $discount;     // Will now save the correct discount amount
        $order->coupon_code = $promoCode;
        $order->grand_total = $grandTotal; // Will save the correct combined total

        $order->payment_status = 'not paid';
        $order->status = 'pending';

        $order->user_id = $user->id;
        $order->first_name = $request->first_name;
        $order->last_name = $request->last_name;
        $order->email = $request->email;
        $order->country_id = $request->country;
        $order->address = $request->address;
        $order->apartment = $request->apartment;
        $order->state = $request->state;
        $order->city = $request->city;
        $order->zip = $request->zip;
        $order->mobile = $request->mobile;
        $order->save();

        // step-4 save order items in order_items table
        foreach(Cart::content() as $item){
            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $item->id;
            $orderItem->name = $item->name;
            $orderItem->quantity = $item->qty;
            $orderItem->price = $item->price;
            $orderItem->total = $item->qty * $item->price;
            $orderItem->save();


            //update product stock quantity after order placed
            $productData = Product::find($item->id);

            if($productData->track_qty == 'Yes'){
                $currentQty = $productData->qty;
                $newQty = $currentQty - $item->qty;
                $productData->qty = $newQty;
                $productData->save();
            }
        }

        //for send order email to user
        sendOrderEmail($order->id, 'customer');

        session()->flash('success', 'Order placed successfully');

        // step-5 clear the cart
        Cart::destroy();
        session()->forget('discount_code');

        return response()->json([
            'status' => 'true',
            'orderId' => $order->id,
            'message' => 'You have successfully placed your order.'
        ]);
    } else {
        // Handle alternative payment methods
    }
}

        //for Thank you page after order placed successfully
        public function thankYou()
        {
            // 'id' => $id;
            return view('front.thankyou');
        }



        //for get shipping charge by ajax when user select country in checkout page
       public function getOrderSummary(Request $request)
{
    $discount = 0;
    $discountString = '';
    $subTotal = Cart::subtotal(2, '.', '');

    // Apply discount code if available in session
    if (session()->has('discount_code')) {
        $code = session()->get('discount_code');

        // Check if $code is a string (old session data) and convert to object
        if (is_string($code)) {
            $code = DiscountCoupon::where('code', $code)->first();
        }

        // Only process if $code is a valid object
        if (is_object($code)) {
            if ($code->type == 'percent') {
                $discount = ($code->discount_amount / 100) * $subTotal;
            } else {
                $discount = $code->discount_amount;
            }

            $discountString = '<div class="input-group mt-4" id="discount-response">
                <div class="alert alert-success w-100 mb-0" role="alert">
                    <strong>' . $code->code . '</strong> applied successfully!
                    <a class="btn btn-sm btn-danger float-end" type="button" id="remove-discount">
                        <i class="fas fa-times"></i> Remove
                    </a>
                </div>
            </div>';
        } else {
            // Clear invalid session data
            session()->forget('discount_code');
        }
    }

    // Calculate shipping and grand total
    $shippingCharge = 0;
    $grandTotal = $subTotal - $discount;

    if ($request->country_id > 0) {
        $shippingInfo = ShippingCharge::where('country_id', $request->country_id)->first();

        $totalQty = 0;
        foreach (Cart::content() as $item) {
            $totalQty += $item->qty;
        }

        if ($shippingInfo == null) {
            $shippingInfo = ShippingCharge::where('country_id', 'rest_of_world')->first();
        }

        if ($shippingInfo != null) {
            $shippingCharge = $totalQty * $shippingInfo->amount;
        }

        $grandTotal = ($subTotal - $discount) + $shippingCharge;

        return response()->json([
            'status' => 'true',
            'discount' => number_format($discount, 2),
            'discountString' => $discountString,
            'shippingCharge' => number_format($shippingCharge, 2),
            'grandTotal' => number_format($grandTotal, 2)
        ]);
    } else {
        // Handle invalid country or initial state
        return response()->json([
            'status' => 'false',
            'discount' => number_format($discount, 2),
            'discountString' => $discountString,
            'grandTotal' => number_format($grandTotal, 2),
            'shippingCharge' => number_format(0, 2),
            'message' => 'Please select a country'
        ]);
    }
}



        ///for apply discount code in checkout page
        public function applyDiscountCode(Request $request)
        {
            // $validator = Validator::make($request->all(), [
            $code = DiscountCoupon::where('code', $request->discount_code)->first();

            if($code == null){
                return response()->json([
                    'status' => 'false',
                    'message' => 'Invalid discount coupon'
                ]);
            }

            //check if coupon start date is valid or not

            $now = Carbon::now();
            if($code->start_at != ""){
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $code->start_at);
                if($now->lt($startAt)){
                    return response()->json([
                        'status' => 'false',
                        'message' => 'This coupon is not valid yet. It will be valid from '. $startAt->format('d M Y')
                    ]);
                }
            }

            //for check expire date
            if($code->expire_at != ""){
                $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $code->expire_at);
                if($now->gt($endDate)){
                    return response()->json([
                        'status' => 'false',
                        'message' => 'This coupon has expired on '. $endDate->format('d M Y')
                    ]);
                }
            }

             //we add if conditon -> admin le max uses vareko xa vane matra yo condition check hunxa
            if($code->max_uses >0){
            //this query gives how many times this coupon has been used in orders table
                $couponUsageCount = Order::where('coupon_code', $code->code)->count();

            //check if coupon is already used by the current user
            if($couponUsageCount >= $code->max_uses){
                return response()->json([
                    'status' => 'false',
                    'message' => 'This coupon has reached its usage limit'
                ]);
            }
            }


            //we check this for min amount of order for apply coupon
            $subTotal = Cart::subtotal(2, '.', '');

            //min amount condition check
            if($code->min_amount > 0 && $subTotal < $code->min_amount){
                return response()->json([
                    'status' => 'false',
                    'message' => 'You need to have minimum order amount of '. number_format($code->min_amount, 2) . ' to apply this coupon'
                ]);
            }




             //we add if conditon -> admin le max uses user vareko xa vane matra yo condition check hunxa
            if($code->max_uses_user >0){

            //a single user how many times uses a coupon
            $userCouponUsageCount = Order::where('coupon_code', $code->code)
            ->where('user_id', Auth::user()->id)
            ->count();

            //check if the current user has already used this coupon
            if($userCouponUsageCount >= $code->max_uses_user){
                return response()->json([
                    'status' => 'false',
                    'message' => 'You have reached the usage limit for this coupon'
                ]);
            }
            }



            session()->put('discount_code', $code->code);


            return $this->getOrderSummary($request);
        }


        //for remove discount code from session in checkout page
        public function removeDiscountCode(Request $request)
        {
            session()->forget('discount_code');

            return $this->getOrderSummary($request);
        }

}

