<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $lowStockCount = Product::whereColumn('current_stock', '<=', 'low_stock_alert')->count();
        $outOfStockCount = Product::where('current_stock', 0)->count();
        $totalProducts = Product::count();
        $recentPurchases = Purchase::with('items.product')->latest('purchased_at')->limit(5)->get();
        $recentSales = Sale::with('items.product')->latest('sold_at')->limit(5)->get();

        return view('dashboard', compact(
            'lowStockCount',
            'outOfStockCount',
            'totalProducts',
            'recentPurchases',
            'recentSales'
        ));
    }
}
