<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory, BelongsToTenant;

    public const WALK_IN_NAME = 'Pelanggan Umum';

    protected $fillable = [
        'tenant_id',
        'name',
        'phone',
        'address',
        'points',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function isWalkIn(): bool
    {
        return $this->name === self::WALK_IN_NAME && ($this->phone === null || $this->phone === '');
    }

    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        return $digits;
    }

    public static function getOrCreateWalkIn(): self
    {
        return static::firstOrCreate(
            ['name' => self::WALK_IN_NAME, 'phone' => null],
            ['address' => '-', 'points' => 0]
        );
    }
}
