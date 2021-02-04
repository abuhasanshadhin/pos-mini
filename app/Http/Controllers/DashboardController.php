<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboardData()
    {
        $dashboardData = [];

        $dashboardData['total_sale'] = Sale::count();
        $dashboardData['total_earning'] = Sale::sum('grand_total');
        $dashboardData['total_product'] = Product::count();
        $dashboardData['total_user'] = User::count();
        $dashboardData['recent_transaction'] = Sale::latest()->take(8)->get();

        $tempArray = [];

        for ($i = 0; $i < 7; $i++) {
            $date = date('Y-m-d', strtotime("-{$i} day"));
            $dayName = date('l', strtotime($date));
            $daySales = Sale::whereDate('created_at', $date)->sum('grand_total');
            $daySales = $daySales ? (int) $daySales : 0;
            $tempArray[] = [$dayName, $daySales];
        }

        $dashboardData['last_seven_days_sale'] = array_reverse($tempArray);

        return response()->json(['dashboard_data' => $dashboardData], 200);
    }
}
