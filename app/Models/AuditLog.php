<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'meta' => 'array',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        string $action,
        ?int $tenantId = null,
        ?Model $auditable = null,
        array $meta = []
    ): self {
        return self::create([
            'tenant_id'      => $tenantId,
            'user_id'        => auth()->id(),
            'action'         => $action,
            'auditable_type' => $auditable ? $auditable->getMorphClass() : null,
            'auditable_id'   => $auditable?->getKey(),
            'meta'           => $meta,
            'ip_address'     => request()?->ip(),
        ]);
    }
}
