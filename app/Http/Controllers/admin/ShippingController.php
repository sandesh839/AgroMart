<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\ShippingCharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    //
    public function create()
    {
        $countries = Country::get();


        //fetch shipping charges with country name
        $shippingCharges = ShippingCharge::leftjoin('countries', 'shipping_charges.country_id', '=', 'countries.id')->select('shipping_charges.*', 'countries.name as country_name')->get();

        return view('admin.shipping.create', compact('countries', 'shippingCharges'));
    }

    //for saving shipping charges
    public function store(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'country' => 'required',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->passes()) {

        //this is for if country is exist or not

        $count =  ShippingCharge::where('country_id', $request->country)->count();
         if($count > 0){
            session()->flash('error', 'Shipping charge for this country already exists');
            return response()->json([
                'status' => true,
                // 'errors' => $validator->errors()
            ]);
         }

            $shipping = new ShippingCharge();
            $shipping->country_id = $request->country;
            $shipping->amount = $request->amount;
            $shipping->save();

            session()->flash('success', 'Shipping charge added successfully');
            return response()->json([
                'status' => true,
                // 'message' => 'Shipping charge added successfully'
            ]);

        }
        else{
            return response()->json([
                'status' => false,
                'errors'=>$validator->errors()]);

        }
}


//for shipping edit
public function edit($id)
{
    $shippingCharge = ShippingCharge::find($id);
    $countries = Country::get();
    return view('admin.shipping.edit', compact('shippingCharge', 'countries'));
}

//for shipping update
public function update(Request $request, $id)
{
    $shipping = ShippingCharge::find($id);

    $validator = Validator::make($request->all(), [
        'country' => 'required',
        'amount' => 'required|numeric|min:0',
    ]);

    if ($validator->passes()) {
    if($shipping == null){
        session()->flash('error', 'Shipping charge not found');
        return redirect()->route('admin.shipping.create');
    }

        $shipping->country_id = $request->country;
        $shipping->amount = $request->amount;
        $shipping->save();

        session()->flash('success', 'Shipping charge updated successfully');
        return response()->json([
            'status' => true,
            // 'message' => 'Shipping charge updated successfully'
        ]);

    }
    else{
        return response()->json([
            'status' => false,
            'errors'=>$validator->errors()]);
}
}

//for shipping delete
public function destroy($id)
{
    $shipping = ShippingCharge::find($id);

    if($shipping == null){
        session()->flash('error', 'Shipping charge not found');
        return redirect()->route('admin.shipping.create');
    }

    if ($shipping) {
        $shipping->delete();
        session()->flash('success', 'Shipping charge deleted successfully');
        return redirect()->route('admin.shipping.create');
    } else {
        session()->flash('error', 'Shipping charge not found');
        return redirect()->route('admin.shipping.create');
    }
}
}
