<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubCategoryController extends Controller
{
    //
    public function index(Request $request)
    {
        $subCategories =SubCategory::select('sub_categories.*', 'categories.name as categoryName')->latest('sub_categories.id')->leftJoin('categories', 'sub_categories.category_id', '=', 'categories.id');
        // if($request->has('keyword')){
        //     $keyword = $request->keyword;

        if(!empty($request->get('keyword'))){
            $keyword = $request->get('keyword');
            $subCategories = $subCategories->where('sub_categories.name', 'like', '%'.$keyword.'%');
            $subCategories = $subCategories->orWhere('categories.name', 'like', '%'.$keyword.'%');

        }

        $subCategories = $subCategories->paginate(10);
        return view('admin.sub-category.list', compact('subCategories'));
    }
    public function create()
    {
        $categories = Category::orderBy('name', 'ASC')->get();
        $data['categories'] = $categories;
        return view('admin.sub-category.create', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sub_categories,slug',
            'category' => 'required|exists:categories,id',
            'status' => 'required|boolean',
        ]);

        if($validator->passes()) {

            $subCategory = new SubCategory();
            $subCategory->name = $request->name;
            $subCategory->slug = $request->slug;
            $subCategory->category_id = $request->category;
            $subCategory->status = $request->status;
            $subCategory->showHome = $request->showHome;
            $subCategory->save();

            $request->session()->flash('success', 'Sub-category created successfully!');
            return response()->json([
                'status' => true,
                'message' => 'Sub-category created successfully!'
            ]);
            // Validation and storing logic for sub-category
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()->toArray()
            ]);
        }
    }

    public function edit($id, Request $request)
    {
        $subCategory = SubCategory::find($id);

        if (empty($subCategory))
        {
            return redirect()->route('admin.sub_categories.index');
        }

        return view('admin.sub-category.edit', compact('subCategory'));
    }


     public function update(Request $request, $id)
    {

    $subCategory = SubCategory::find($id);
    // $request->session()->flash('error', 'Sub-category not found');
    if (empty($subCategory)){
        return response()->json([
            'status' => false,
            'notFound' => true,
            'message' => 'Sub-category not found'
        ]);
    }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sub_categories,slug,' . $subCategory  ->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'showHome' => 'required|in:Yes,No'
        ]);
        if($validator->passes()) {

            $subCategory = SubCategory::find($id);
            $subCategory->name = $request->name;
            $subCategory->slug = $request->slug;
            $subCategory->status = $request->status;
            $subCategory->showHome = $request->showHome;
            $subCategory->save();

            $request->session()->flash('success', 'Sub-category updated successfully');

            return response()->json([
                'status' => true,
                'message' => 'Sub-category updated successfully'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()->toArray()

            ]);

        }
    }


    public function destroy($id, Request $request)
    {
        $subCategory = SubCategory::find($id);
        $request->session()->flash('error', 'Sub-category not found');
        if (empty($subCategory)){
            return response()->json([
                'status' => true,
                'message' => 'Sub-category not found'
            ]);
        }
        $subCategory->delete();

        $request->session()->flash('success', 'Sub-category deleted successfully');
        return response()->json([
            'status' => true,
            'message' => 'Sub-category deleted successfully'
        ]);
    }
}
