<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'sale_number',
        'customer_name',
        'total_amount',
        'total_cost',
        'notes',
        'sold_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'sold_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public static function generateSaleNumber(): string
    {
        $count = static::count() + 1;
        return 'SAL-' . date('Ymd') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}
