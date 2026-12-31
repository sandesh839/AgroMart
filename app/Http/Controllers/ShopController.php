<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductRating;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShopController extends Controller
{
    public function index(Request $request, $categorySlug = null, $subCategorySlug = null)
    {
        $categorySelected = '';
        $subCategorySelected = '';

        // $brandArray =[];

        // $brandArray = $request->get('brand', '');



        $categories = Category::orderBy('name', 'ASC')
            ->with('sub_category')
            ->where('status', 1)
            ->get();


        $products = Product::where('status', 1);


        //apply filters here
        //this code can show the category products in shop page
        if (!empty($categorySlug)) {
            $category = Category::where('slug', $categorySlug)->first();
            // if($category){
            $products = $products->where('category_id', $category->id);
            $categorySelected = $category->id;
        };
        //end of category products show code

        //this code can show the subcategory products in shop page
        if (!empty($subCategorySlug)) {
            $subCategory = SubCategory::where('slug', $subCategorySlug)->first();
            // if($category){
            $products = $products->where('sub_category_id', $subCategory->id);
            $subCategorySelected = $subCategory->id;
        };
        //end of subcategory products show code


        if(!empty($request->brand)){
            $brandArray = explode(',', $request->brand);
            $products = $products->whereIn('brand_id', $brandArray);
          }

          //for price filter
           if($request->get('price_max')!= '' && $request->get('price_min')!= ''){

           //this condition is for price filter when user select max price 1000 then it will show all products which have price above 1000
            if($request->get('price_max')==1000){
                $products = $products->whereBetween('price', [intval($request->price_min),100000]);
            }
            else{
                $products = $products->whereBetween('price', [intval($request->price_min),intval($request->price_max)]);
            }
            //end of price filter code

        }

                // 2. Apply your search filter condition
    // 1. Globally apply your smart search filter condition
if (!empty($request->get('search'))) {
    $searchString = $request->get('search');

    // Break the search string into individual words (e.g., "Nike Shoes" becomes ['Nike', 'Shoes'])
    $words = explode(' ', $searchString);

    // Group the word matching queries together cleanly
    $products = $products->where(function($query) use ($words) {
        foreach ($words as $word) {
            // Trim spaces and ensure the word isn't blank
            if (!empty(trim($word))) {
                // This ensures ALL typed words must exist somewhere in the title, in any order!
                $query->where('title', 'LIKE', '%' . trim($word) . '%');
            }
        }
    });
}


        // Apply sorting
        if ($request->get('sort')) {
            if ($request->get('sort') == 'latest') {
                $products = $products->orderBy('id', 'DESC');
            } elseif ($request->get('sort') == 'price_high') {
                $products = $products->orderBy('price', 'DESC');
            } elseif ($request->get('sort') == 'price_low') {
                $products = $products->orderBy('price', 'ASC');
            }
        } else {
            $products = $products->orderBy('id', 'DESC');
        }

        // Always eager-load images and execute query
        $products = $products->with('images')->paginate(8);

        $data['price_min'] = intval($request->price_min);
        $data['price_max'] = (intval($request->price_max) == 0) ? 1000 : intval($request->price_max);
        $data['sort'] = $request->get('sort');

        return view('front.shop', compact('categories', 'products', 'categorySelected', 'subCategorySelected', 'data'));
    }




    //for product page
public function product($slug)
    {
        $product = Product::where('slug', $slug)

        //for show ratings in product page
        ->withCount('product_ratings')
        ->withSum('product_ratings', 'rating')

        // end of ratings code
        ->with('images', 'product_ratings')->first();

        if ($product== null) {
            abort(404);
        }


//calculate average rating
        if($product->product_ratings_count > 0){
            $averageRating = round($product->product_ratings_sum_rating / $product->product_ratings_count, 2);
        }
        else{
            $averageRating = 0;
        }

        //calculate average rating percentage for star rating display
        $averageRatingPercentage = ($averageRating / 5) * 100;



        $relatedProducts = [];
        //fetch related products
        if($product->related_products != null){
            $productArray = explode(',', $product->related_products);
                $relatedProducts = Product::whereIn('id', $productArray)->where('status', 1)->with('images')->get();

        }


        $data['product'] = $product;
        $data['related_products'] = $relatedProducts;
        $data['averageRating'] = $averageRating;
        $data['averageRatingPercentage'] = $averageRatingPercentage;

        return view('front.product', $data, compact('product', 'relatedProducts', 'averageRating', 'averageRatingPercentage'));
    }




    //for rating product
    public function submitRating(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'rating'   => 'required|integer|min:1|max:5',
        'username' => 'required|string|min:5|max:255',
        'email'    => 'required|email|max:255',
        'comment'  => 'required|string|max:1000',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Check if the user already rated this product
    $count = ProductRating::where('product_id', $id)->where('email', $request->email)->count();

    if ($count > 0) {
        return response()->json([
            'status' => false,
            'isDuplicate' => true,
            'message' => 'You have already rated this product.'
        ]);
    }

    $productRating = new ProductRating();
    $productRating->product_id = $id;
    $productRating->rating = $request->rating;
    $productRating->username = $request->username;
    $productRating->email = $request->email;
    $productRating->comment = $request->comment;
    $productRating->status = 0; // Pending by default
    $productRating->save();

    // Flash message to the session so it displays after the page reload
    session()->flash('success', 'Thank you for your rating! It has been submitted successfully.');

    return response()->json([
        'status' => true,
        'message' => 'Thank you for your rating! It has been submitted successfully.'
    ]);
}


}


