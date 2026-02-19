<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'description',
        'category',
        'unit',
        'sale_price',
        'current_stock',
        'low_stock_alert',
        'costing_method',
    ];

    protected $casts = [
        'sale_price' => 'decimal:2',
    ];

    public function stockBatches(): HasMany
    {
        return $this->hasMany(StockBatch::class)->orderBy('created_at');
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->current_stock <= $this->low_stock_alert;
    }

    public function isOutOfStock(): bool
    {
        return $this->current_stock <= 0;
    }
}
