<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public const CATEGORIES = [
        'storefront'   => 'Storefront',
        'racks'        => 'Racks & Inventory',
        'cold_chain'   => 'Cold Chain',
        'team'         => 'Pharmacist Team',
        'health_camps' => 'Health Camps',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
