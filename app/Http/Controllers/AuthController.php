<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordEmail;
use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\wishlist;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
        return view('front.account.login');

}
public function register(){

return view('front.account.register');
}

public function ProcessRegister(Request $request){
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'required|string|max:20',
        'password' => 'required|string|min:8|confirmed',
    ]);
    if($validator->passes()){
        // Create the user
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->password = Hash::make($request->password);
        $user->save();

        session()->flash('success', 'Registration successful! You can now log in.');

        return response()->json([
        'status' => 'true',
        'message' => 'Registration successful!'
        ]);

    }


        else{
            return response()->json([
                'status' => 'false',
                'errors'=>$validator->errors()
                ]);

        }
     }

    public function authenticate(Request $request)
{
    // Prevent unrelated old success alerts from appearing on failed login attempts.
    $request->session()->forget('success');

    $validator = Validator::make($request->all(), [
        'email'=>'required|email',
        'password'=>'required',
    ]);

    if($validator->fails()){
        return redirect()
            ->route('account.login')
            ->withErrors($validator)
            ->withInput();
    }

    if(Auth::attempt([
        'email'=>$request->email,
        'password'=>$request->password
    ])){

        $request->session()->regenerate();
        $intended = session('url.intended');
        session()->forget('url.intended');

        if (!empty($intended)) {
            $intendedPath = parse_url($intended, PHP_URL_PATH) ?? '';

            // Avoid redirect loops to auth pages after successful login.
            if (!in_array($intendedPath, ['/account/login', '/account/register', '/account/logout'], true)) {
                return redirect($intended);
            }
        }

        return redirect()
            ->route('account.profile');
    }

    return redirect()
        ->route('account.login')
        ->withInput()
        ->with('error','Invalid email or password');
}

        //for profile page
        public function profile(){
            $userId = Auth::user()->id;

        $countries = Country::orderBy('name', 'asc')->get();
            $user =User::where('id', $userId)->first();
            $customerAddress = CustomerAddress::where('user_id', $userId)->first();

            return view('front.account.profile',[
                'user'=>$user,
                'countries'=>$countries,
                'customerAddress'=>$customerAddress
            ]);
        }

        //for update profile
        public function updateProfile(Request $request){
            $userId = Auth::user()->id;
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $userId,
                'phone' => 'required|string|max:20',
            ]);
            if($validator->passes()){
                $user = User::find($userId);
                $user->name = $request->name;
                $user->email = $request->email;
                $user->phone = $request->phone;
                $user->save();

                session()->flash('success', 'Profile updated successfully!');

                return response()->json([
                    'status' => 'true',
                    'message' => 'Profile updated successfully!'
                ]);
            }
            else{
                return response()->json([
                    'status' => 'false',
                    'errors'=>$validator->errors()
                    ]);
            }
        }


        //for update address
        public function updateAddress(Request $request){
    $userId = Auth::user()->id;

    $validator = Validator::make($request->all(), [
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'email'      => 'required|string|email|max:255|unique:customer_addresses,email,' . $userId . ',user_id',
        'mobile'     => 'required|string|max:20',
        'country'    => 'required|exists:countries,id', // FIXED: matches input name="country"
        'address'    => 'required|string',
        'apartment'  => 'nullable|string|max:255',
        'city'       => 'required|string|max:255',
        'state'      => 'required|string|max:255',
        'zip_code'   => 'required|string|max:10', // FIXED: matches input name="zip_code"
    ]);

    if($validator->passes()){
        $customerAddress = CustomerAddress::updateOrCreate(
            ['user_id' => $userId],
            [
                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'email'      => $request->email,
                'mobile'     => $request->mobile,
                'country_id' => $request->country, // Maps form input 'country' to DB column 'country_id'
                'address'    => $request->address,
                'apartment'  => $request->apartment,
                'city'       => $request->city,
                'state'      => $request->state,
                'zip'        => $request->zip_code, // Maps form input 'zip_code' to DB column 'zip'
            ]
        );

        session()->flash('success', 'Address updated successfully!');

        return response()->json([
            'status' => true,
            'message' => 'Address updated successfully!',
            'customerAddress' => $customerAddress
        ]);
    }
    else{
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }
        }



       public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()
        ->route('account.login')
        ->with('success','You have been logged out successfully.');
}


//this all for order page
// for orders we add alter methos for migration and after migration add i write code on cartcontroller and add
// in processcheckout method in that add payment method and status
    // for oders page
    public function orders(){

    $user = Auth::user();
    $orders = Order::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();


        return view('front.account.order', compact('orders'));
     }

     //for Orders detail page
     public function orderDetail($id){

        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->where('id', $id)->first();

        //for fetch order item data
        $orderItems = OrderItem::where('order_id', $id)->get();

        $orderItemsCount = OrderItem::where('order_id', $id)->count();


        return view('front.account.order-detail', compact('order', 'orderItems', 'orderItemsCount'));
     }
     //after this we add code in order detail page then..
     //go on helper class access image andd then..

     //access image using this ....

    //   @php
    //         $productImage = getProductImage($item->product_id);
    //@endphp
    //  @if(!empty($productImage->image))
    //  <img src="{{ asset('uploads/product/' . $productImage->image) }}" class="img-fluid">
    // @else
    // <img src="{{ asset('uploads/product/default.png') }}" class="img-fluid">
    //
    // @endif





    //for wishlist page show in frontend for user
    public function wishlist(Request $request){
        $wishlists = wishlist::where('user_id', Auth::user()->id)->with('product')->get();
        return view('front.account.wishlist', compact('wishlists'));
    }


    //for remove product from wishlist
    public function removeFromWishlist(Request $request) {
    $wishlist = wishlist::where('user_id', Auth::user()->id)
                        ->where('product_id', $request->product_id)
                        ->first();

    if ($wishlist == null) {
        session()->flash('error', 'Product not found in wishlist.');
        return response()->json([
            'status' => false, // Using proper boolean types
            'message' => 'Product not found in wishlist.'
        ]);
    } else {
        // FIXED: Call delete directly on the singular instance
        $wishlist->delete();

        session()->flash('success', 'Product removed from wishlist successfully.');
        return response()->json([
            'status' => true, // Using proper boolean types
            'message' => 'Product removed from wishlist successfully.'
        ]);
    }
}



//for chnage password
     public function ShowChangePasswordForm(Request $request){

        return view('front.account.change-password');
}

public function changePassword(Request $request){
    $validator = Validator::make($request->all(), [
        'old_password' => 'required',
        'new_password' => 'required|string|min:8|same:confirm_password',
        'confirm_password' => 'required|string|min:8|same:new_password',

    ]);

    if ($validator->passes()) {
        $user = User::select('id','password')->where('id', Auth::user()->id)->first();

        if (Hash::check($request->old_password, $user->password)) {
            $user->password = Hash::make($request->new_password);
            $user->save();

            session()->flash('success', 'Password changed successfully!');

            return response()->json([
                'status' => true,
                'message' => 'Password changed successfully!'
            ]);
        } else {
            session()->flash('error', 'Old password is incorrect.');

            return response()->json([
                'status' => false,
                'message' => 'Old password is incorrect.'
            ]);
        }

    }
    else {

        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }
    }


   //for forget password
    public function showForgetPasswordForm(){

        return view('front.account.forget-password');
     }

     public function processForgetPassword(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

       if($validator->fails()){
        return redirect()
            ->route('account.forgetPassword')
            ->withErrors($validator)
            ->withInput();
       }

       $token = Str::random(60);

       DB::table('password_reset_tokens')->where('email', $request->email)->delete();

    // Insert new token with timestamp
    DB::table('password_reset_tokens')->insert([
        'email' => $request->email,
        'token' => $token,
        'created_at' => now()
    ]);

    // Create the reset link
    $resetUrl = route('account.resetPassword', ['token' => $token]);

    $mailData = [
        'user' => User::where('email', $request->email)->first(),
        'resetUrl' => $resetUrl
    ];

    // Dispatch the email
    Mail::to($request->email)->send(new ResetPasswordEmail($mailData));

    return back()->with('success', 'A secure password reset link has been dispatched to your inbox.');

     }


     // Put this inside your AuthController class
public function showResetPasswordForm($token) {
    // Check if the token exists in the database token store
    $tokenExists = DB::table('password_reset_tokens')->where('token', $token)->first();

    if (!$tokenExists) {
        return redirect()->route('account.forgetPassword')->with('error', 'This reset link is invalid or has expired.');
    }

    // Pass the valid token along to the form view layout
    return view('front.account.reset-password', compact('token'));
}


public function processResetPassword(Request $request) {
    // Validate form entries
    $request->validate([
        'token'            => 'required',
        'new_password'     => 'required|string|min:8|same:confirm_password',
        'confirm_password' => 'required|string|min:8'
    ], [
        'new_password.same' => 'The password confirmation entry does not match.'
    ]);

    // Track matching database token entry details
    $tokenData = DB::table('password_reset_tokens')->where('token', $request->token)->first();

    if (!$tokenData) {
        return redirect()->route('account.forgetPassword')->with('error', 'Invalid token context. Please try again.');
    }

    // Retrieve and update the user record
    $user = User::where('email', $tokenData->email)->first();

    if (!$user) {
        return redirect()->route('account.forgetPassword')->with('error', 'User account not found.');
    }

    $user->update([
        'password' => Hash::make($request->new_password)
    ]);

    // Delete token from database so it cannot be used a second time
    DB::table('password_reset_tokens')->where('email', $tokenData->email)->delete();

    return redirect()->route('account.login')->with('success', 'Your password has been changed successfully. You can now log in.');
}

}




