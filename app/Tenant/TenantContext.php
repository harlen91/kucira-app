<?php

namespace App\Tenant;

use App\Models\Tenant;

class TenantContext
{
    /**
     * Menyimpan instance tenant yang aktif pada siklus request saat ini.
     */
    protected static ?Tenant $currentTenant = null;

    /**
     * Set tenant aktif.
     */
    public static function set(?Tenant $tenant): void
    {
        static::$currentTenant = $tenant;
    }

    /**
     * Dapatkan tenant aktif.
     */
    public static function get(): ?Tenant
    {
        return static::$currentTenant;
    }

    /**
     * Dapatkan ID tenant aktif.
     */
    public static function getId(): ?int
    {
        return static::$currentTenant?->id;
    }

    /**
     * Cek apakah ada tenant aktif.
     */
    public static function has(): bool
    {
        return static::$currentTenant !== null;
    }

    /**
     * Reset tenant aktif.
     */
    public static function clear(): void
    {
        static::$currentTenant = null;
    }
}
