<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SubCategory;
use App\Models\ProductRating;


use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('images')->latest();

        if ($request->has('keyword')) {
            $keyword = $request->keyword;
            $products = $products->where('title', 'like', "%$keyword%")
                ->orWhere('slug', 'like', "%$keyword%");
        }

        $products = $products->paginate(10);

        return view('admin.product.list', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name', 'ASC')->get();
        $data['categories'] = $categories;

        //FOR SUB-CATEGORIES
        $sub_categories = SubCategory::orderBy('name', 'ASC')->get();
        // $Sub_data['sub_categories'] = $sub_categories;
        return view('admin.product.create', $data, compact('sub_categories'));
    }

    public function store(Request $request)
    {
        $rules =[
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products',
            'price' => 'required|numeric',
            'sku' => 'required|string|max:100|unique:products',
            'status' => 'required|in:0,1',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|exists:categories,id',
            'sub_category' => 'nullable|exists:sub_categories,id',
            'is_featured' => 'required|in:Yes,No',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'shipping_returns' => 'nullable|string',

            // Add other validation rules as needed
        ];

        if(!empty($request->track_qty) && $request->track_qty == 'Yes'){
            $rules['qty'] = 'required|numeric';
        }

        // Validation and storing logic for product
        $validator = Validator::make($request->all(), $rules);
        if ($validator->passes()){
            // Store the product in the database
            $product = new Product();
            $product->title = $request->title;
            $product->slug = $request->slug;
            $product->description = $request->description;
            $product->short_description = $request->short_description;
            $product->shipping_returns = $request->shipping_returns;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price;
            $product->sku = $request->sku;
            $product->barcode = $request->barcode;
            $product->status = $request->status;
            $product->track_qty = $request->track_qty;
            $product->related_products= (!empty($request->related_products)) ? implode(',', $request->related_products) : '';


            if($request->track_qty == 'Yes'){
                $product->qty = $request->qty;
            }
            $product->category_id = $request->category;
            if(!empty($request->sub_category)){
                $product->sub_category_id = $request->sub_category;
            }
            $product->is_featured = $request->is_featured;
            $product->save();

            if (!empty($request->image_ids) && is_array($request->image_ids)) {
                foreach ($request->image_ids as $imageId) {
                    $tempImage = TempImage::find($imageId);
                    if (!$tempImage) {
                        continue;
                    }

                    $sourcePath = public_path('temp_images/' . $tempImage->name);
                    if (!File::exists($sourcePath)) {
                        continue;
                    }

                    $destinationDir = public_path('uploads/product');
                    if (!File::exists($destinationDir)) {
                        File::makeDirectory($destinationDir, 0755, true);
                    }

                    $newImageName = $product->id . '_' . time() . '_' . uniqid() . '.' . pathinfo($tempImage->name, PATHINFO_EXTENSION);
                    $destinationPath = $destinationDir . '/' . $newImageName;

                    File::copy($sourcePath, $destinationPath);

                    $productImage = new ProductImage();
                    $productImage->product_id = $product->id;
                    $productImage->image = $newImageName;
                    $productImage->save();
                }
            }

            $request->session()->flash('success', 'Product created successfully');

            return response()->json([
                'status' => true,
                'message' => 'Product created successfully'
            ]);



        }
        else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function edit($id)
    {
        $product = Product::with('images')->find($id);
        if (empty($product)) {
            return redirect()->route('admin.products.index');
        }

        $categories = Category::orderBy('name', 'ASC')->get();
        $sub_categories = SubCategory::orderBy('name', 'ASC')->get();

        //fetch related products
        $productArray = (!empty($product->related_products))
            ? Product::whereIn('id', explode(',', $product->related_products))->get()
            : collect();

        return view('admin.product.edit', compact('product', 'categories', 'sub_categories', 'productArray'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (empty($product)) {
            return response()->json([
                'status' => false,
                'notFound' => true,
                'message' => 'Product not found'
            ]);
        }

        $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'price' => 'required|numeric',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'status' => 'required|in:0,1',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|exists:categories,id',
            'sub_category' => 'nullable|exists:sub_categories,id',
            'is_featured' => 'required|in:Yes,No',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'shipping_returns' => 'nullable|string',

        ];

        if (!empty($request->track_qty) && $request->track_qty === 'Yes') {
            $rules['qty'] = 'required|numeric';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()->toArray()
            ]);
        }

        $product->title = $request->title;
        $product->slug = $request->slug;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->compare_price = $request->compare_price;
        $product->sku = $request->sku;
        $product->barcode = $request->barcode;
        $product->status = $request->status;
        $product->track_qty = $request->track_qty;
        $product->short_description = $request->short_description;
        $product->shipping_returns = $request->shipping_returns;
        $product->related_products= (!empty($request->related_products)) ? implode(',', $request->related_products) : '';



        if ($request->track_qty === 'Yes') {
            $product->qty = $request->qty;
        } else {
            $product->qty = null;
        }

        $product->category_id = $request->category;
        $product->sub_category_id = $request->sub_category;
        $product->is_featured = $request->is_featured;
        $product->save();

        if (!empty($request->image_ids) && is_array($request->image_ids)) {
            foreach ($request->image_ids as $imageId) {
                $tempImage = TempImage::find($imageId);
                if (!$tempImage) {
                    continue;
                }

                $sourcePath = public_path('temp_images/' . $tempImage->name);
                if (!File::exists($sourcePath)) {
                    continue;
                }

                $destinationDir = public_path('uploads/product');
                if (!File::exists($destinationDir)) {
                    File::makeDirectory($destinationDir, 0755, true);
                }

                $newImageName = $product->id . '_' . time() . '_' . uniqid() . '.' . pathinfo($tempImage->name, PATHINFO_EXTENSION);
                $destinationPath = $destinationDir . '/' . $newImageName;

                File::copy($sourcePath, $destinationPath);

                $productImage = new ProductImage();
                $productImage->product_id = $product->id;
                $productImage->image = $newImageName;
                $productImage->save();
            }
        }

        $request->session()->flash('success', 'Product updated successfully');

        return response()->json([
            'status' => true,
            'message' => 'Product updated successfully'
        ]);
    }

    //for image upload using ajax
    public function upload(Request $request)
    {
        $image = $request->image;

        if (!empty($image) && $image->isValid()) {
            $extension = $image->getClientOriginalExtension();
            $newName = time() . '_' . uniqid() . '.' . $extension;

            $tempImage = new TempImage();
            $tempImage->name = $newName;
            $tempImage->save();

            $tempDir = public_path('temp_images');
            if (!File::exists($tempDir)) {
                File::makeDirectory($tempDir, 0755, true);
            }

            $image->move($tempDir, $newName);

            return response()->json([
                'status' => true,
                'image_id' => $tempImage->id,
                'message' => 'Image uploaded successfully'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'No image uploaded or upload failed'
        ], 400);
    }

    //for deleting product and its images
    public function destroy($id, Request $request)
    {
        $product = Product::with('images')->find($id);

        if (empty($product)) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found'
            ]);
        }

        foreach ($product->images as $image) {
            $imagePath = public_path('uploads/product/' . $image->image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
            $image->delete();
        }

        $product->delete();

        $request->session()->flash('success', 'Product deleted successfully');

        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully'
        ]);
    }

    //for deleting product image

    public function destroyImage($id, Request $request)
    {
        $image = ProductImage::find($id);

        if (empty($image)) {
            return response()->json([
                'status' => false,
                'message' => 'Image not found'
            ]);
        }

        $imagePath = public_path('uploads/product/' . $image->image);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $image->delete();

        $request->session()->flash('success', 'Product image deleted successfully');

        return response()->json([
            'status' => true,
            'message' => 'Product image deleted successfully'
        ]);
    }


    //for related products data show in select2 ajax call
    public function relatedProducts(Request $request)
    {
        $tempProduct = [];
        //  $products = [];

        if ($request->term != "") {
            $products = Product::where('title', 'like', "%$request->term%")->get();
        }
        if($products !=null){
            foreach($products as $product){

            $tempProduct[]=array('id' => $product->id, 'text' => $product->title);



            }
        }

        return response()->json([
            'tags' => $tempProduct ,
         'status' => true]);
    }




    //for show product ratings in admin page
    public function product_ratings(Request $request)
    {
        $ratings = ProductRating::orderBy('product_ratings.created_at', 'DESC')
        ->leftJoin('products', 'product_ratings.product_id', '=', 'products.id')
        ->select('product_ratings.*', 'products.title as productTitle')
        ->paginate(10);

        //For search
        if ($request->has('keyword')) {
            $keyword = $request->keyword;
            $ratings = ProductRating::orderBy('product_ratings.created_at', 'DESC')
                ->leftJoin('products', 'product_ratings.product_id', '=', 'products.id')
                ->select('product_ratings.*', 'products.title as productTitle')
                ->where('products.title', 'like', "%$keyword%")
                ->orWhere('product_ratings.username', 'like', "%$keyword%")
                ->orWhere('product_ratings.email', 'like', "%$keyword%")
                ->paginate(10);
        }


        return view('admin.product.ratings', compact('ratings'));
    }

    //for changr status of rating
    public function changeRatingStatus(Request $request)
    {
        $rating = ProductRating::find($request->id);
        $rating->status = $request->status;

        // if (!$rating) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Rating not found'
        //     ]);
        // }

        $rating->save();

        session()->flash('success', 'Rating status updated successfully');

        return response()->json([
            'status' => true,
            'message' => 'Rating status updated successfully'
        ]);
    }

}
