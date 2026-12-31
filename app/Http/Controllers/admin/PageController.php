<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    //
     public function index(Request $request)
    {
        $pages =page::latest();
        if($request->has('keyword')){
            $keyword = $request->keyword;
            $pages = $pages->where('name', 'like', "%$keyword%")
                ->orWhere('slug', 'like', "%$keyword%");
        }

        $pages = $pages->paginate(10);
        return view('admin.pages.list', compact('pages'));
    }

        public function create()
        {
            return view('admin.pages.create');
        }

        public function store(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:pages,name',
                'slug' => 'required|unique:pages,slug',
                // 'content' => 'required'
            ]);

            if($validator->fails()){
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ]);
            }

            $page = new page();
            $page->name = $request->name;
            $page->slug = $request->slug;
            $page->content = $request->content;
            $page->save();

            session()->flash('success', 'Page created successfully');

            return response()->json([
                'status' => true,
                'message' => 'Page created successfully'
            ]);

        }

        public function edit($id, Request $request)
    {
        $page = Page::find($id);

        if (empty($page)) {
            $request->session()->flash('error', 'Page not found');
            return redirect()->route('admin.pages.index');
        }

        return view('admin.pages.edit', compact('page'));
    }

        public function update(Request $request, $id)
        {
            // Logic for updating a page
                $page = Page::find($id);
                if (empty($page)) {
                    return response()->json([
                        'status' => false,
                        'notFound' => true,
                        'message' => 'Page not found'
                    ]);
                }

                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255|unique:pages,name,' . $page->id,
                    'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id,
                    // 'content' => 'required'
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'status' => false,
                        'errors' => $validator->errors()
                    ]);
                }

                $page->name = $request->name;
                $page->slug = $request->slug;
                $page->content = $request->content;
                $page->save();
                $request->session()->flash('success', 'Page updated successfully');
                return response()->json([
                    'status' => true,
                    'message' => 'Page updated successfully'
                ]);


        }

        public function destroy($id)
        {
            $page = Page::find($id);
            if (empty($page)) {
                return response()->json([
                    'status' => false,
                    'notFound' => true,
                    'message' => 'Page not found'
                ]);
            }

            session()->flash('success', 'Page deleted successfully');
                $page->delete();
                return response()->json([
                    'status' => true,
                    'message' => 'Page deleted successfully'
                ]);



            // Logic for deleting a page
        }


}
