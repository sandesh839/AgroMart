<?php

use App\Mail\OrderEmail;
use App\Models\Category;
use App\Models\Order;
use App\Models\page;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Mail;

function getCategories()
{
    return Category::orderBy('name', 'ASC')
    ->orderBy('id','DESC')
    ->with('sub_category')
    ->where('status', 1)
    ->where('showHome', 'Yes')
    ->get();
}

function getProductImage($productId)
{
    return ProductImage::where('product_id', $productId)->first();

}

//for mail send for user
function sendOrderEmail($orderId, $userType = 'customer')
{
    $order = Order::where('id', $orderId)->with('items')->first();

    if($userType === 'customer')
    {
        $subject = 'Thanks for your order';
        $email = $order->email;
    }
    else
    {
        $subject = 'You have received a new order';
        $email = env('ADMIN_EMAIL');
    }

    $mailData = [
        'subject' => $subject,
        'order' => $order,
        'userType' => $userType
    ];

    Mail::to($email)->send(new OrderEmail($mailData));
}


function staticPages()
{
    $pages = page::orderBy('name', 'ASC')->get();
    return $pages;

    // return view('front.page', compact('pages'));
    // return page::where('slug', $slug)->first();
}

?>
