<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $lowStockProducts = Product::whereColumn('current_stock', '<=', 'low_stock_alert')
            ->orderBy('current_stock')
            ->get();
        $outOfStockPurchases = PurchaseItem::where('was_out_of_stock', true)
            ->with(['purchase', 'product'])
            ->latest()
            ->limit(20)
            ->get();

        return view('reports.index', compact('lowStockProducts', 'outOfStockPurchases'));
    }

    public function inventory(Request $request)
    {
        $query = Product::query();
        if ($request->filled('low_stock')) {
            $query->whereColumn('current_stock', '<=', 'low_stock_alert');
        }
        $products = $query->orderBy('name')->get();

        return view('reports.inventory', compact('products'));
    }

    public function sales(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));

        $sales = Sale::whereBetween('sold_at', [$from, $to . ' 23:59:59'])
            ->with('items.product')
            ->orderBy('sold_at', 'desc')
            ->get();

        $totalRevenue = $sales->sum('total_amount');
        $totalCost = $sales->sum('total_cost');
        $profit = $totalRevenue - $totalCost;

        return view('reports.sales', compact('sales', 'totalRevenue', 'totalCost', 'profit', 'from', 'to'));
    }

    public function purchases(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));

        $purchases = Purchase::whereBetween('purchased_at', [$from, $to . ' 23:59:59'])
            ->with('items.product')
            ->orderBy('purchased_at', 'desc')
            ->get();

        $totalAmount = $purchases->sum('total_amount');

        return view('reports.purchases', compact('purchases', 'totalAmount', 'from', 'to'));
    }
}
