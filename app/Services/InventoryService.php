<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\StockBatch;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function processPurchase(Purchase $purchase): void
    {
        DB::transaction(function () use ($purchase) {
            $total = 0;
            foreach ($purchase->items as $item) {
                $product = $item->product;
                $wasOutOfStock = $product->current_stock <= 0;

                if ($wasOutOfStock) {
                    $item->update([
                        'was_out_of_stock' => true,
                        'quantity_when_out_of_stock' => $item->quantity,
                    ]);
                }

                StockBatch::create([
                    'product_id' => $item->product_id,
                    'batch_number' => $item->batch_number,
                    'quantity' => $item->quantity,
                    'unit_cost' => $item->unit_cost,
                    'expiry_date' => $item->expiry_date,
                    'purchase_id' => $purchase->id,
                ]);

                $product->increment('current_stock', $item->quantity);
                $total += $item->quantity * $item->unit_cost;
            }
            $purchase->update(['total_amount' => $total]);
        });
    }

    public function processSale(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            $totalAmount = 0;
            $totalCost = 0;

            foreach ($sale->items as $item) {
                $product = $item->product;
                $qtyNeeded = $item->quantity;

                if ($product->current_stock < $qtyNeeded) {
                    throw new \Exception("Insufficient stock for {$product->name}. Available: {$product->current_stock}");
                }

                $costingMethod = Setting::get('inventory_costing_method', $product->costing_method);
                $batches = $product->stockBatches()
                    ->where('quantity', '>', 0)
                    ->when($costingMethod === 'FIFO', fn($q) => $q->orderBy('created_at'))
                    ->when($costingMethod === 'LIFO', fn($q) => $q->orderBy('created_at', 'desc'))
                    ->get();

                $itemCost = 0;
                $remaining = $qtyNeeded;

                foreach ($batches as $batch) {
                    if ($remaining <= 0) break;
                    $take = min($batch->quantity, $remaining);
                    $batch->decrement('quantity', $take);
                    $batch->quantity -= $take; // for calculation
                    $itemCost += $take * $batch->unit_cost;
                    $remaining -= $take;
                }

                $item->update(['unit_cost' => $itemCost / $item->quantity]);
                $totalAmount += $item->quantity * $item->unit_price;
                $totalCost += $itemCost;
                $product->decrement('current_stock', $item->quantity);
            }

            $sale->update([
                'total_amount' => $totalAmount,
                'total_cost' => $totalCost,
            ]);
        });
    }
}
