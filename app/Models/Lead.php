<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new' => ['label' => 'Prospek Baru', 'badge' => 'primary'],
        'contacted' => ['label' => 'Sudah Dihubungi', 'badge' => 'info'],
        'interested' => ['label' => 'Tertarik', 'badge' => 'warning'],
        'negotiation' => ['label' => 'Negosiasi', 'badge' => 'secondary'],
        'converted' => ['label' => 'Terkonversi', 'badge' => 'success'],
        'lost' => ['label' => 'Tidak Lanjut', 'badge' => 'danger'],
    ];

    public const SOURCES = [
        'manual' => 'Input Manual',
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'whatsapp' => 'WhatsApp Masuk',
        'google_maps' => 'Google Maps',
        'referral' => 'Referral',
        'website' => 'Website / Landing Page',
        'other' => 'Lainnya',
    ];

    protected $fillable = [
        'created_by',
        'laundry_name',
        'contact_name',
        'email',
        'phone',
        'city',
        'source',
        'status',
        'recommended_plan_id',
        'converted_tenant_id',
        'last_contacted_at',
        'next_follow_up_at',
        'notes',
    ];

    protected $casts = [
        'last_contacted_at' => 'datetime',
        'next_follow_up_at' => 'date',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recommendedPlan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'recommended_plan_id');
    }

    public function convertedTenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'converted_tenant_id');
    }

    public function outreachLogs(): HasMany
    {
        return $this->hasMany(LeadOutreachLog::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status]['label'] ?? ucfirst($this->status);
    }

    public function statusBadge(): string
    {
        return self::STATUSES[$this->status]['badge'] ?? 'secondary';
    }

    public function sourceLabel(): string
    {
        return self::SOURCES[$this->source] ?? ucfirst($this->source);
    }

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

    public function buildWhatsAppUrl(string $message): ?string
    {
        $phone = $this->whatsappPhone();
        if (!$phone) {
            return null;
        }

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
    }

    public function buildDefaultOfferSubject(?Plan $plan = null): string
    {
        $subject = "Penawaran Aplikasi Kasir Laundry Kucira untuk {$this->laundry_name}";
        if ($plan && $plan->slug !== 'trial') {
            $subject .= " ({$plan->name})";
        }

        return $subject;
    }

    public function buildDefaultOfferMessage(?Plan $plan = null): string
    {
        $planLine = '';
        if ($plan && $plan->slug !== 'trial') {
            $price = 'Rp ' . number_format((float) $plan->price, 0, ',', '.');
            $interval = $plan->interval === 'yearly' ? 'tahun' : 'bulan';
            $planLine = "\nPaket yang kami rekomendasikan: {$plan->name} ({$price}/{$interval}).\n";
        }

        return "Halo Kak {$this->contact_name},\n\n"
            . "Perkenalkan, kami dari tim Kucira, aplikasi kasir dan manajemen outlet laundry berbasis cloud yang membantu {$this->laundry_name} mencatat order kiloan/satuan, cetak struk thermal 58mm/80mm, kirim nota ke WhatsApp pelanggan, serta memantau laporan laba rugi dan shift kasir dengan rapi.\n"
            . $planLine
            . "\nAnda bisa langsung mencoba gratis selama 14 hari tanpa biaya di awal melalui tautan berikut:\n"
            . route('register.show') . "\n\n"
            . "Informasi lengkap juga tersedia di:\n"
            . url('/') . "\n\n"
            . "Jika ada pertanyaan atau ingin dibantu setup awal, silakan balas pesan ini. Terima kasih!\n"
            . "Salam hangat,\nTim Kucira";
    }
}
