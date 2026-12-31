<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountCoupon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DiscountCodeController extends Controller
{
    //
    public function index(Request $request)
    {

        $discountCoupons = DiscountCoupon::latest();
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $discountCoupons = $discountCoupons->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('code', 'like', "%{$keyword}%");
            });
        }

        $discountCoupons = $discountCoupons->paginate(10);

        return view('admin.coupon.list', compact('discountCoupons'));
    }
        public function create()
        {
            return view('admin.coupon.create');
        }

        public function store(Request $request)
        {
            $validator = Validator::make($request->all(), [
                // 'name' => 'required|unique:discount_coupons,name',
                'code' => 'required|unique:discount_coupons,code',
                // 'type' => 'required',
                'discount_amount' => 'required|numeric',
                // 'status' => 'required',
                // 'value' => 'required',
                'start_at' => 'required|date',
                'expire_at' => 'required|date|after:start_at',
            ]);
            if($validator->passes()){

            //starting date must be greater than curent date
            if(!empty($request->start_at)){
                $now = Carbon::now();
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->start_at);

                if($startAt->lte($now)==true){
                    return response()->json([
                        'status' => false,
                        'errors' => ['start_at' => ['Starting date must be greater than current date']]

                    ]);
                }
            }

            //expire date must be greater than starting date
            if(!empty($request->expire_at) && !empty($request->start_at)){
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->start_at);
                $expireAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->expire_at);

                if($expireAt->gt($startAt)==false){
                    return response()->json([
                        'status' => false,
                        'errors' => ['expire_at' => ['Expire date must be greater than starting date']]
                    ]);
                }
            }

            $discountCode = new DiscountCoupon();
            $discountCode->name = $request->name;
            $discountCode->code = $request->code;
            $discountCode->description = $request->description;
            $discountCode->max_uses = $request->max_uses;
            $discountCode->max_uses_user = $request->max_uses_user;
            $discountCode->type = $request->type;
            $discountCode->discount_amount = $request->discount_amount;
            $discountCode->min_amount = $request->min_amount;
            $discountCode->status = $request->status;
            $discountCode->start_at = $request->start_at;
            $discountCode->expires_at = $request->expire_at;
            $discountCode->save();

            session()->flash('success', 'Discount code added successfully');
                 return response()->json([
                    'status' => true,
                    'message' => 'Discount code added successfully'
                 ]);
        }
        else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
             ]);
        }
        }

        public function edit($id)
        {
            $coupon = DiscountCoupon::find($id);

            if (empty($coupon)) {
                return redirect()->route('admin.discount_codes.list');
            }

            return view('admin.coupon.edit', compact('coupon'));
        }

        public function update(Request $request, $id)
        {
            $coupon = DiscountCoupon::find($id);

            if (empty($coupon)) {
                return response()->json([
                    'status' => false,
                    'notFound' => true,
                    'message' => 'Coupon not found'
                ]);
            }

            $validator = Validator::make($request->all(), [
                'code' => 'required|unique:discount_coupons,code,' . $coupon->id,
                'discount_amount' => 'required|numeric',
                'start_at' => 'required|date',
                'expire_at' => 'required|date|after:start_at',
            ]);

            if ($validator->passes()) {

                //starting date must be greater than current date
                if (!empty($request->start_at)) {
                    $now = Carbon::now();
                    $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->start_at);

                    if ($startAt->lte($now) == true) {
                        return response()->json([
                            'status' => false,
                            'errors' => ['start_at' => ['Starting date must be greater than current date']]
                        ]);
                    }
                }

                //expire date must be greater than starting date
                if (!empty($request->expire_at) && !empty($request->start_at)) {
                    $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->start_at);
                    $expireAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->expire_at);

                    if ($expireAt->gt($startAt) == false) {
                        return response()->json([
                            'status' => false,
                            'errors' => ['expire_at' => ['Expire date must be greater than starting date']]
                        ]);
                    }
                }

                $coupon->name = $request->name;
                $coupon->code = $request->code;
                $coupon->description = $request->description;
                $coupon->max_uses = $request->max_uses;
                $coupon->max_uses_user = $request->max_uses_user;
                $coupon->type = $request->type;
                $coupon->discount_amount = $request->discount_amount;
                $coupon->min_amount = $request->min_amount;
                $coupon->status = $request->status;
                $coupon->start_at = $request->start_at;
                $coupon->expires_at = $request->expire_at;
                $coupon->save();

                $request->session()->flash('success', 'Coupon updated successfully');

                return response()->json([
                    'status' => true,
                    'message' => 'Coupon updated successfully'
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
            $coupon = DiscountCoupon::find($id);

            if (empty($coupon)) {
                return response()->json([
                    'status' => true,
                    'message' => 'Coupon not found'
                ]);
            }

            $coupon->delete();

            $request->session()->flash('success', 'Coupon deleted successfully');

            return redirect()->route('admin.discount_codes.list')->with('success', 'Coupon deleted successfully');
        }


}


