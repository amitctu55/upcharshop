<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantThemeConfig extends Model
{
    protected $guarded = [];

    public const THEMES = [
        'retail-chemist-pro' => [
            'name' => 'Retail Chemist Pro',
            'badge' => 'Best Seller',
            'description' => 'Clean clinical layout with high-clarity stock cards, instant Rx/OTC filters, and trust badges.',
            'primary_color' => '#0d9488',
            'secondary_color' => '#0f172a',
            'bg_color' => '#f8fafc',
            'surface_color' => '#ffffff',
            'font_family' => 'Plus Jakarta Sans',
            'header_style' => 'classic',
        ],
        'emergency-24x7' => [
            'name' => '24x7 Emergency Pharmacy',
            'badge' => 'High Contrast',
            'description' => 'Urgent-care ready storefront with bold emergency callouts, night-desk status, and fast search.',
            'primary_color' => '#dc2626',
            'secondary_color' => '#1e293b',
            'bg_color' => '#fef2f2',
            'surface_color' => '#ffffff',
            'font_family' => 'Bricolage Grotesque',
            'header_style' => 'compact',
        ],
        'ayurvedic-wellness' => [
            'name' => 'Ayurvedic & Wellness',
            'badge' => 'Botanical',
            'description' => 'Warm earth-and-emerald aesthetic tailored for herbal, ayurvedic, and holistic wellness stores.',
            'primary_color' => '#15803d',
            'secondary_color' => '#3f2e21',
            'bg_color' => '#faf8f5',
            'surface_color' => '#ffffff',
            'font_family' => 'Merriweather',
            'header_style' => 'centered',
        ],
        'clinic-dispensary' => [
            'name' => 'Clinic Dispensary',
            'badge' => 'Modern Rx',
            'description' => 'Precision hospital-attached dispensary layout with doctor-desk integration and batch transparency.',
            'primary_color' => '#4f46e5',
            'secondary_color' => '#0f172a',
            'bg_color' => '#f1f5f9',
            'surface_color' => '#ffffff',
            'font_family' => 'Inter',
            'header_style' => 'classic',
        ],
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
