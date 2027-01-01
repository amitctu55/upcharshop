<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tenant extends Model
{
    protected $guarded = [];

    protected $casts = [
        'working_hours' => 'array',
        'features'      => 'array',
        'seo'           => 'array',
        'is_demo'       => 'boolean',
    ];

    public function themeConfig(): HasOne
    {
        return $this->hasOne(TenantThemeConfig::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function medicines(): HasMany
    {
        return $this->hasMany(Medicine::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(MedicineBatch::class);
    }

    public function qrCodes(): HasMany
    {
        return $this->hasMany(MedicineQrCode::class);
    }

    public function qrScanLogs(): HasMany
    {
        return $this->hasMany(QrScanLog::class);
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(PharmacyInquiry::class);
    }

    public function cmsPages(): HasMany
    {
        return $this->hasMany(CmsPage::class);
    }

    public function siteSettings(): HasMany
    {
        return $this->hasMany(SiteSetting::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function setting(string $key, mixed $default = null, string $group = 'general'): mixed
    {
        $row = $this->siteSettings()
            ->where('group', $group)
            ->where('key', $key)
            ->first();

        return $row?->value ?? $default;
    }

    public function setSetting(string $key, mixed $value, string $group = 'general'): void
    {
        $this->siteSettings()->updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => is_array($value) ? json_encode($value) : (string) $value]
        );
    }

    public function hasFeature(string $feature, bool $default = true): bool
    {
        return (bool) ($this->features[$feature] ?? $default);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
