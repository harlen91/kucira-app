<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'address',
        'logo',
        'status',
        'trial_ends_at',
        'admin_notes',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)
            ->whereIn('status', ['trial', 'active'])
            ->latestOfMany();
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(SaasInvoice::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AdminAuditLog::class);
    }

    /**
     * Cek apakah langganan / masa trial tenant masih aktif.
     */
    public function isSubscriptionActive(): bool
    {
        if ($this->status === 'suspended') {
            return false;
        }

        // Cek masa trial
        if ($this->status === 'trial') {
            return $this->trial_ends_at && $this->trial_ends_at->isFuture();
        }

        // Cek langganan aktif
        $activeSub = $this->activeSubscription;
        if ($activeSub && $activeSub->status === 'active') {
            return $activeSub->expires_at === null || $activeSub->expires_at->isFuture();
        }

        return false;
    }

    /**
     * Dapatkan sisa hari masa aktif.
     */
    public function getRemainingDays(): int
    {
        if ($this->status === 'trial' && $this->trial_ends_at) {
            return max(0, (int)Carbon::now()->diffInDays($this->trial_ends_at, false));
        }

        $activeSub = $this->activeSubscription;
        if ($activeSub && $activeSub->expires_at) {
            return max(0, (int)Carbon::now()->diffInDays($activeSub->expires_at, false));
        }

        return 0;
    }

    /**
     * Dapatkan paket yang sedang aktif.
     */
    public function getCurrentPlan(): ?Plan
    {
        return $this->activeSubscription?->plan ?? Plan::where('slug', 'trial')->first();
    }

    /**
     * Cek apakah tenant masih boleh menambah transaksi bulan ini.
     */
    public function canCreateTransaction(): bool
    {
        $plan = $this->getCurrentPlan();
        if (!$plan || $plan->max_transactions_monthly === 0) {
            return true; // Unlimited
        }

        $monthlyCount = $this->transactions()
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        return $monthlyCount < $plan->max_transactions_monthly;
    }

    /**
     * Cek apakah tenant masih boleh menambah user staf/kasir.
     */
    public function canCreateUser(): bool
    {
        $plan = $this->getCurrentPlan();
        if (!$plan || $plan->max_users === 0) {
            return true; // Unlimited
        }

        return $this->users()->count() < $plan->max_users;
    }

    /**
     * Tentukan status operasional aktual tenant (dipakai saat unsuspend).
     */
    public function resolveOperationalStatus(): string
    {
        $hasActivePaid = $this->subscriptions()
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Carbon::now());
            })
            ->exists();

        if ($hasActivePaid) {
            return 'active';
        }

        if ($this->trial_ends_at && $this->trial_ends_at->isFuture()) {
            return 'trial';
        }

        return 'expired';
    }

    /**
     * Normalisasi nomor WhatsApp ke format internasional (62...).
     */
    public function whatsappPhone(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }
}
