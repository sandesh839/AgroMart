<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::latest();

        if (!empty($request->get('keyword'))) {
            $keyword = $request->get('keyword');
            $users = $users->where(function($query) use ($keyword) {
                $query->where('name', 'like', '%'.$keyword.'%')
                      ->orWhere('email', 'like', '%'.$keyword.'%')
                      ->orWhere('phone', 'like', '%'.$keyword.'%');
            });
        }

        $users = $users->paginate(10);
        return view('admin.users.list', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'status'   => 'required|in:0,1',
        ]);

        if ($validator->passes()) {
            $user = new User();
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->phone    = $request->phone;
            $user->status   = $request->status;
            $user->password = Hash::make($request->password);
            $user->save();

            $request->session()->flash('success', 'User created successfully');

            return response()->json([
                'status'  => true,
                'message' => 'User created successfully'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()->toArray()
            ]);
        }
    }

    public function edit($id)
    {
        $user = User::find($id);

        if (empty($user)) {
            return redirect()->route('admin.users.index');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (empty($user)) {
            return response()->json([
                'status'   => false,
                'notFound' => true,
                'message'  => 'User not found'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'    => 'required|string|max:20',
            'password' => 'nullable|string|min:6',
            'status'   => 'required|in:0,1',
        ]);

        if ($validator->passes()) {
            $user->name   = $request->name;
            $user->email  = $request->email;
            $user->phone  = $request->phone;
            $user->status = $request->status;

            if (!empty($request->password)) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            $request->session()->flash('success', 'User updated successfully');

            return response()->json([
                'status'  => true,
                'message' => 'User updated successfully'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()->toArray()
            ]);
        }
    }

    public function destroy($id, Request $request)
    {
        $user = User::find($id);

        if (empty($user)) {
            return response()->json([
                'status'  => false,
                'message' => 'User not found'
            ]);
        }

        $user->delete();

        $request->session()->flash('success', 'User deleted successfully');
        return response()->json([
            'status'  => true,
            'message' => 'User deleted successfully'
        ]);
    }
}
