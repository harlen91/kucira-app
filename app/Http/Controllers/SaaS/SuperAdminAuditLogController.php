<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class SuperAdminAuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AdminAuditLog::with(['admin', 'tenant']);

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('admin_id')) {
            $query->where('admin_id', (int) $request->admin_id);
        }

        if ($request->filled('tenant_id')) {
            $query->where('tenant_id', (int) $request->tenant_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->latest('created_at')->paginate(25)->withQueryString();
        $actions = AdminAuditLog::distinct()->orderBy('action')->pluck('action');
        $admins = User::where('role', 'superadmin')->orderBy('name')->get(['id', 'name', 'email']);
        $tenants = Tenant::orderBy('name')->get(['id', 'name']);

        return view('saas.superadmin.audit-logs', compact('logs', 'actions', 'admins', 'tenants'));
    }
}
