<?php

namespace App\Services;

use App\Models\AdminAuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SuperAdminAuditService
{
    /**
     * Catat aktivitas sensitif Super Admin ke tabel admin_audit_logs.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function log(
        string $action,
        string $description,
        ?Model $target = null,
        ?int $tenantId = null,
        array $metadata = [],
        ?int $adminId = null
    ): AdminAuditLog {
        $request = app()->bound('request') ? request() : null;

        return AdminAuditLog::create([
            'admin_id' => $adminId ?? Auth::id(),
            'action' => $action,
            'target_type' => $target ? class_basename($target) : null,
            'target_id' => $target?->getKey(),
            'tenant_id' => $tenantId,
            'description' => Str::limit($description, 255, ''),
            'metadata' => empty($metadata) ? null : $metadata,
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? Str::limit((string) $request->userAgent(), 255, '') : null,
            'created_at' => now(),
        ]);
    }
}
