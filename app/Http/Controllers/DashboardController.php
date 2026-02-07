<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $stats = Dashboard::getDashboardStats();

        return view('dashboard', [
            'totalSales' => $stats['total_sales'],
            'totalTransactions' => $stats['total_transactions'],
            'totalProducts' => $stats['total_products'],
            'totalCustomers' => $stats['total_customers'],
            'recentTransactions' => $stats['recent_transactions'],
            'lowStockProducts' => $stats['low_stock_products'],
            'weeklySales' => $stats['weekly_sales'],
            'topSellingProducts' => $stats['top_selling_products'],
        ]);
    }

    /**
     * Get dashboard statistics as JSON (for AJAX requests)
     */
    public function stats()
    {
        return response()->json(Dashboard::getDashboardStats());
    }
}
