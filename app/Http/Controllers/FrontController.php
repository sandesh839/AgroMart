<?php

namespace App\Http\Controllers;

use App\Mail\ContactEmail;
use App\Models\Banner;
use App\Models\page;
use App\Models\Product;
use App\Models\User;
use App\Models\wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class FrontController extends Controller
{
    //
    public function index(){

    $banners = Banner::where('status', 1)
        ->latest()
        ->get();

    $products = Product::with('images')
    ->where('is_featured', 'Yes')
    ->orderBy('id','DESC')->where('status', '1')
    ->take(8)
    ->get();

    $data['featuredProducts'] =$products;

    $latestProducts = Product::with('images')
    ->orderBy('id','DESC')
    ->where('status', '1')
    ->take(8)
    ->get();

    $data['latestProducts'] = $latestProducts;
    $data['banners'] = $banners;

        return view('front.home', $data);
    }


    //for wishlist page show in frontend for user
    public function addToWishlist(Request $request){

    //this is for user login or not check
        if(Auth::check() == false){

        //this is for if user click on whishlist and redirect in login page after lofin they return on same page
    //see on authcontroller 75,76 line we use url intended for redirect on same page after login and register

         session(['url.intended' => url()->previous()]);

                     return response()->json([
                'status' => false,
                'message' => 'Please login to add to wishlist'
                ]);

        }

        wishlist::updateOrCreate([
            'user_id' => Auth::user()->id,
            'product_id' => $request->id,
        ],
        [
            'user_id' => Auth::user()->id,
            'product_id' => $request->id,
        ] );

        //now do code for add to wishlist
        // $wishlist = new wishlist();
        // $wishlist->user_id = Auth::user()->id;
        // $wishlist->product_id = $request->id;
        // $wishlist->save();

        $product = Product::where('id', $request->id)->first();

        return response()->json([
            'status' => true,
            'message' => $product->title . ' added to wishlist'
            ]);

        // return view('front.wishlist');
    }

    //for pages
    public function page($slug){
        $page = page::where('slug', $slug)->first();

        if($page ==null){
            abort(404);
        }

        // if(empty($page)){
        //     session()->flash('error', 'Page not found');
        //     return redirect()->route('front.home');
        // }

        return view('front.page', compact('page'));
    }


    //for sent email from contact us page
    public function sendContactEmail(Request $request) {
    $validator = Validator::make($request->all(), [
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'subject' => 'required|min:5',
        'message' => 'required|min:10',
    ]);

    if ($validator->passes()) {
        $mailData = [
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'mail_subject' => 'You have received a contact email: ' . $request->subject
        ];

        $admin = User::where('id', 1)->first();

        //  Mail::to($admin->email)->send(new \App\Mail\ContactEmail($mailData));
        // Replace administrative address targets inside the env configuration or down below
        Mail::to($admin->email)->send(new ContactEmail($mailData));

        // Mail::to

        session()->flash('success', 'Your message has been sent successfully!');

        return response()->json([
            'status' => true,
            'message' => 'Your message has been sent successfully!'
        ]);
    } else {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }
}
    }

