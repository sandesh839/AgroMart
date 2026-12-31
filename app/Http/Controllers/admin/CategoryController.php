<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories =Category::latest();
        if($request->has('keyword')){
            $keyword = $request->keyword;
            $categories = $categories->where('name', 'like', "%$keyword%")
                ->orWhere('slug', 'like', "%$keyword%");
        }

        $categories = $categories->paginate(10);
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:0,1',
            'showHome' => 'required|in:Yes,No',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->slug = $request->slug;
        $category->status = $request->status;
        $category->showHome = $request->showHome;

        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/category'), $imageName);
        $category->image = $imageName;
        $category->save();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully');
    }

    public function edit($id, Request $request)
    {
        $category = Category::find($id);

        if (empty($category))
        {
            return redirect()->route('admin.categories.index');
        }

        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {

    $category = Category::find($id);
    // $request->session()->flash('error', 'Category not found');
    if (empty($category)){
        return response()->json([
            'status' => false,
            'notFound' => true,
            'message' => 'Category not found'
        ]);
    }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if($validator->passes()) {

            $category = Category::find($id);
            $category->name = $request->name;
            $category->slug = $request->slug;
            $category->status = $request->status;
            $category->showHome = $request->showHome;
            if (!empty($request->image_id)) {
                $tempImage = TempImage::find($request->image_id);

                if ($tempImage) {
                    $extArray = explode('.', $tempImage->name);
                    $extension = last($extArray);
                    $newImageName = $category->id . '_' . time() . '.' . $extension;

                    $sourcePath = public_path() . '/temp_images/' . $tempImage->name;
                    $destinationPath = public_path() . '/uploads/category/' . $newImageName;

                    File::copy($sourcePath, $destinationPath);
                    $category->image = $newImageName;
                }
            }

            $category->save();

            $request->session()->flash('success', 'Category updated successfully');

            return response()->json([
                'status' => true,
                'message' => 'Category updated successfully'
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
        $category = Category::find($id);
        // $request->session()->flash('error', 'Category not found');
        if (empty($category)){
            return response()->json([
                'status' => true,
                'message' => 'Category not found'
            ]);
        }
        $category->delete();

        $request->session()->flash('success', 'Category deleted successfully');
        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}
