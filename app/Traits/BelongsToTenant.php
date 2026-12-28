<?php

namespace App\Traits;

use App\Models\Tenant;
use App\Tenant\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    /**
     * Boot the trait to apply global tenant scope and auto-assign tenant_id.
     */
    protected static function bootBelongsToTenant(): void
    {
        // Global Scope: Menyaring data hanya milik tenant yang aktif
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (TenantContext::has()) {
                $builder->where($builder->getModel()->getTable() . '.tenant_id', TenantContext::getId());
            }
        });

        // Paksa tenant_id selalu mengikuti tenant aktif saat create/update
        static::creating(function (Model $model) {
            if (TenantContext::has()) {
                $model->tenant_id = TenantContext::getId();
            }
        });

        static::updating(function (Model $model) {
            if (TenantContext::has()) {
                $model->tenant_id = TenantContext::getId();
            }
        });
    }

    /**
     * Relasi ke model Tenant.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
