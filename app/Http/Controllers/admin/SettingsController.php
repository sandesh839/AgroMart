<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    //
    public function showChangePasswordForm(){
        return view('admin.change-password');
    }

    public function changePassword(Request $request){
        $validator = Validator::make($request->all(), [
           'old_password' => 'required',
        'new_password' => 'required|string|min:8|same:confirm_password',
        'confirm_password' => 'required|string|min:8|same:new_password',
        ]);
        if($validator->passes()){

        $admin = User::where('id',Auth::guard('admin')->id())->first();

        if(!Hash::check($request->old_password, $admin->password)){

        session()->flash('error', 'Your old password is incorrect');
            return response()->json([
                'status' => false,
                'message' => 'Old password is incorrect'
            ]);
        }

        //for update password
        User::where('id', Auth::guard('admin')->id())->update([
            'password' => Hash::make($request->new_password)
        ]);

        session()->flash('success', 'Password updated successfully');
            return response()->json([
                'status' => true,
                'message' => 'Password updated successfully'
            ]);
        }

        else{
            return response()->json([
                'status' => false,
                'message' => $validator->errors()
            ]);
        }

        }

    }



