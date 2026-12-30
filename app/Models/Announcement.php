<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Announcement extends Model
{
    protected $fillable = [
        'created_by',
        'title',
        'message',
        'type',
        'target_audience',
        'target_plan_id',
        'is_active',
        'is_dismissible',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_dismissible' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function targetPlan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'target_plan_id');
    }

    public function dismissedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'announcement_dismissals')
            ->withPivot('dismissed_at');
    }

    public function scopeActiveForTenant(Builder $query, Tenant $tenant, User $user): Builder
    {
        $now = Carbon::now();
        $planId = $tenant->getCurrentPlan()?->id;

        return $query->where('is_active', true)
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->where(function (Builder $q) use ($tenant, $planId) {
                $q->where('target_audience', 'all')
                    ->orWhere('target_audience', $tenant->status);

                if ($planId) {
                    $q->orWhere(function (Builder $planQuery) use ($planId) {
                        $planQuery->where('target_audience', 'plan')
                            ->where('target_plan_id', $planId);
                    });
                }
            })
            ->whereDoesntHave('dismissedByUsers', function (Builder $q) use ($user) {
                $q->where('users.id', $user->id);
            })
            ->latest();
    }
}
