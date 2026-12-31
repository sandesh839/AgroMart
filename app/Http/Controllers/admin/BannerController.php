<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->paginate(10);

        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'status' => 'required|in:0,1'
        ]);

        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();

        $image->move(public_path('uploads/banners'), $imageName);

        Banner::create([
            'title' => $request->title,
            'heading' => $request->heading,
            'description' => $request->description,
            'image' => $imageName,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'status' => $request->status
        ]);

        return redirect()->route('banners.index')->with('success', 'Banner added successfully');
    }

    public function edit($id)
    {
        $banner = Banner::find($id);

        if (empty($banner)) {
            return redirect()->route('banners.index');
        }

        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::find($id);

        if (empty($banner)) {
            return redirect()->route('banners.index')->with('error', 'Banner not found');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'status' => 'required|in:0,1'
        ]);

        $banner->title = $request->title;
        $banner->heading = $request->heading;
        $banner->description = $request->description;
        $banner->button_text = $request->button_text;
        $banner->button_link = $request->button_link;
        $banner->status = $request->status;

        if ($request->hasFile('image')) {
            if (!empty($banner->image) && File::exists(public_path('uploads/banners/' . $banner->image))) {
                File::delete(public_path('uploads/banners/' . $banner->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/banners'), $imageName);
            $banner->image = $imageName;
        }

        $banner->save();

        return redirect()->route('banners.index')->with('success', 'Banner updated successfully');
    }

    public function destroy($id)
    {
        $banner = Banner::find($id);

        if (empty($banner)) {
            return redirect()->route('banners.index')->with('error', 'Banner not found');
        }

        if (!empty($banner->image) && File::exists(public_path('uploads/banners/' . $banner->image))) {
            File::delete(public_path('uploads/banners/' . $banner->image));
        }

        $banner->delete();

        return redirect()->route('banners.index')->with('success', 'Banner deleted successfully');
    }
}
