<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Medicine extends Model
{
    protected $guarded = [];

    protected $casts = [
        'mrp'            => 'decimal:2',
        'selling_price'  => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'is_active'      => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(MedicineBatch::class)->orderBy('expiry_date');
    }

    public function activeBatches(): HasMany
    {
        return $this->hasMany(MedicineBatch::class)
            ->where('is_active', true)
            ->where('qty_available', '>', 0)
            ->orderBy('expiry_date');
    }

    public function qrCodes(): HasMany
    {
        return $this->hasMany(MedicineQrCode::class);
    }

    public function latestQrCode(): HasOne
    {
        return $this->hasOne(MedicineQrCode::class)->latestOfMany();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest();
    }

    public function stockStatus(): string
    {
        if ($this->stock_qty <= 0) {
            return 'out_of_stock';
        }
        if ($this->stock_qty <= $this->reorder_level) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function stockStatusLabel(): string
    {
        return match ($this->stockStatus()) {
            'out_of_stock' => 'Out of Stock',
            'low_stock'    => 'Low Stock',
            default        => 'In Stock',
        };
    }

    public function nearestBatch(): ?MedicineBatch
    {
        return $this->batches()->where('qty_available', '>', 0)->orderBy('expiry_date')->first()
            ?? $this->batches()->latest('id')->first();
    }
}
