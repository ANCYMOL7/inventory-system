<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(
        protected InventoryService $inventory
    ) {}

    public function index()
    {
        $sales = Sale::with('items.product')->latest('sold_at')->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('current_stock', '>', 0)->orderBy('name')->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'sold_at' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $sale = Sale::create([
            'sale_number' => Sale::generateSaleNumber(),
            'customer_name' => $validated['customer_name'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'sold_at' => $validated['sold_at'],
        ]);

        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $sale->items()->create([
                ...$item,
                'unit_price' => $item['unit_price'] ?: $product->sale_price,
            ]);
        }

        $this->inventory->processSale($sale->fresh(['items.product']));

        return redirect()->route('sales.index')->with('success', 'Sale recorded successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load('items.product');
        return view('sales.show', compact('sale'));
    }
}
