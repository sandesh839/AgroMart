<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderEmail;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Start builder query explicitly selecting order details
        $orders = Order::select('orders.*', 'users.name as user_name', 'users.email as user_email')
            ->leftJoin('users', 'users.id', '=', 'orders.user_id')
            ->latest('orders.created_at');

        // Apply search filtering conditionally
        if ($request->get('keyword') != '') {

        $orders =$orders->where('users.name', 'LIKE', "%{$request->keyword}%")
                    //   ->orWhere('orders.name', 'LIKE', "%{$request->keyword}%")
                      ->orWhere('orders.email', 'LIKE', "%{$request->keyword}%")
                      ->orWhere('orders.id', 'LIKE', "%{$request->keyword}%");
            // $orders->where(function($query) use ($request) {
            //     $query->where('orders.id', 'LIKE', "%{$request->keyword}%")
            //           ->orWhere('orders.first_name', 'LIKE', "%{$request->keyword}%")
            //           ->orWhere('orders.last_name', 'LIKE', "%{$request->keyword}%")
            //           ->orWhere('orders.email', 'LIKE', "%{$request->keyword}%");
            // });
        }

        // FIX: Ensure pagination runs for BOTH search and normal indexing paths
        $orders = $orders->paginate(10);

        return view('admin.orders.list', compact('orders'));
    }

    public function detail($orderId)
    {
        $order = Order::select('orders.*', 'countries.name as countryName')
        ->where('orders.id', $orderId)

        //leftjoin kina use garya-> orders page ma countries vanne xaina teslai le country_id vanne field bata countries table sanga join garna parcha
        ->leftJoin('countries', 'countries.id', '=', 'orders.country_id')
        ->first();

        // $orderItems = $order->orderItems()->with('product')->get();

        $orderItems = OrderItem::where('order_id', $orderId)
            // ->with('product')
            ->get();

        return view('admin.orders.detail', compact('order', 'orderItems'));
    }



    //for chaging order status by admin
    public function changeOrderStatus(Request $request, $orderId)
    {
        // Implementation for changing order status
        $order = Order::find($orderId);
        $order->status = $request->status;
        $order->shipped_date = $request->shipped_date; // Save the shipped date
        $order->save();

            session()->flash('success', 'Order status updated successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Order status updated successfully.']);
}


//for send mail to the user when order status is changed by admin
    public function sendInvoiceEmail(Request $request, $orderId)
    {
       sendOrderEmail($orderId, $request->userType);

        session()->flash('success', 'Order email sent successfully.');
        return response()->json([
            'status' => true,
            'message' => 'Order email sent successfully.']);
    }
}
