<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    protected $fillable = [
        'purchase_number',
        'supplier_name',
        'total_amount',
        'notes',
        'purchased_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'purchased_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public static function generatePurchaseNumber(): string
    {
        $count = static::count() + 1;
        return 'PUR-' . date('Ymd') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}
