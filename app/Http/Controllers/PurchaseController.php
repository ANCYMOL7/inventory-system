<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function __construct(
        protected InventoryService $inventory
    ) {}

    public function index()
    {
        $purchases = Purchase::with('items.product')->latest('purchased_at')->paginate(15);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'purchased_at' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'items.*.batch_number' => 'nullable|string|max:100',
            'items.*.expiry_date' => 'nullable|date',
        ]);

        $purchase = Purchase::create([
            'purchase_number' => Purchase::generatePurchaseNumber(),
            'supplier_name' => $validated['supplier_name'],
            'notes' => $validated['notes'] ?? null,
            'purchased_at' => $validated['purchased_at'],
        ]);

        foreach ($validated['items'] as $item) {
            $purchase->items()->create($item);
        }

        $this->inventory->processPurchase($purchase->fresh(['items']));

        return redirect()->route('purchases.index')->with('success', 'Purchase recorded successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('items.product');
        return view('purchases.show', compact('purchase'));
    }
}
