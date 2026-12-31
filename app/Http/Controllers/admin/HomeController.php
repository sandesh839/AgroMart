<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //

    public function dashboard()
    {

    //for get the admin data for admin dashboard

    //for orders sum and count for admin dashboard
    $totalOrders = Order::where('status','!=','cancelled')->count();
    //for total customers
    $totalCustomers = User::where('role', 1)->count();
    //for total sales/revenue
    $totalSales = Order::where('status','!=','cancelled')->sum('grand_total');

    //for total products
    $totalProducts = Product::count();

    //revenue this month
    $startOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
    $currentDate = Carbon::now()->format('Y-m-d');
    $revenueThisMonth = Order::where('status','!=','cancelled')
        ->whereDate('created_at', '>=', $startOfMonth)
        ->whereDate('created_at', '<=', $currentDate)
        ->sum('grand_total');


        //revenue last month
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
        //last monh name
        $lastMonthName = Carbon::now()->subMonth()->endOfMonth()->format('M');


        $revenueLastMonth = Order::where('status','!=','cancelled')
            ->whereDate('created_at', '>=', $startOfLastMonth)
            ->whereDate('created_at', '<=', $endOfLastMonth)
            ->sum('grand_total');

            //revenue last 30 days
            $startOfLast30Days = Carbon::now()->subDays(30)->format('Y-m-d');
            $revenueLast30Days = Order::where('status','!=','cancelled')
                ->whereDate('created_at', '>=', $startOfLast30Days)
                ->whereDate('created_at', '<=', $currentDate)
                ->sum('grand_total');





        // $admin = Auth()->guard('admin')->user();
        return view('admin.dashboard', compact('totalOrders', 'totalCustomers',
        'totalProducts', 'totalSales', 'revenueThisMonth', 'revenueLastMonth', 'revenueLast30Days', 'lastMonthName'));
    }

    public function logout(Request $request)
    {
       Auth()->guard('admin')->logout();

        return redirect()->route('admin.login');
    }
}
