<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Mail\LeadOfferMail;
use App\Models\Lead;
use App\Models\LeadOutreachLog;
use App\Models\Plan;
use App\Services\SuperAdminAuditService;
use App\Services\TenantProvisioningService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuperAdminLeadController extends Controller
{
    public function __construct(
        protected SuperAdminAuditService $audit,
        protected TenantProvisioningService $provisioning
    ) {}

    public function index(Request $request)
    {
        $today = Carbon::today();

        $stats = [
            'total' => Lead::count(),
            'new' => Lead::where('status', 'new')->count(),
            'in_progress' => Lead::whereIn('status', ['contacted', 'interested', 'negotiation'])->count(),
            'converted' => Lead::where('status', 'converted')->count(),
            'follow_up_due' => Lead::whereNotIn('status', ['converted', 'lost'])
                ->whereNotNull('next_follow_up_at')
                ->whereDate('next_follow_up_at', '<=', $today)
                ->count(),
        ];

        $leads = $this->buildQuery($request)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $plans = Plan::where('is_active', true)->orderBy('price')->get();
        $statuses = Lead::STATUSES;
        $sources = Lead::SOURCES;

        return view('saas.superadmin.leads.index', compact('leads', 'plans', 'stats', 'statuses', 'sources'));
    }

    public function export(Request $request): StreamedResponse
    {
        $leads = $this->buildQuery($request)->latest()->get();

        $this->audit->log(
            'lead.exported',
            "Export CSV daftar calon customer ({$leads->count()} baris).",
            null,
            null,
            ['count' => $leads->count(), 'filters' => $request->only(['search', 'status', 'source', 'follow_up_due'])]
        );

        $filename = 'kucira-leads-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($leads) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Nama Laundry',
                'Nama Kontak',
                'Email',
                'WhatsApp / HP',
                'Kota',
                'Sumber',
                'Status',
                'Paket Rekomendasi',
                'Terakhir Dihubungi',
                'Jadwal Follow-Up',
                'Jumlah Penawaran',
                'Catatan',
            ]);

            foreach ($leads as $lead) {
                fputcsv($handle, [
                    $lead->id,
                    $lead->laundry_name,
                    $lead->contact_name,
                    $lead->email ?? '',
                    $lead->phone ?? '',
                    $lead->city ?? '',
                    $lead->sourceLabel(),
                    $lead->statusLabel(),
                    $lead->recommendedPlan?->name ?? '',
                    $lead->last_contacted_at?->format('Y-m-d H:i:s') ?? '',
                    $lead->next_follow_up_at?->format('Y-m-d') ?? '',
                    $lead->outreach_logs_count,
                    $lead->notes ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateLead($request);
        $validated['created_by'] = Auth::id();

        $lead = Lead::create($validated);

        $this->audit->log(
            'lead.created',
            "Menambahkan calon customer baru: {$lead->laundry_name} ({$lead->contact_name}).",
            $lead,
            null,
            ['source' => $lead->source, 'status' => $lead->status]
        );

        return redirect()
            ->route('superadmin.leads.show', $lead->id)
            ->with('success', "Calon customer {$lead->laundry_name} berhasil ditambahkan.");
    }

    public function show(Lead $lead)
    {
        $lead->load([
            'recommendedPlan',
            'convertedTenant',
            'outreachLogs' => fn ($q) => $q->with(['sender', 'plan'])->latest('created_at'),
        ]);

        $plans = Plan::orderBy('price')->get();
        $statuses = Lead::STATUSES;
        $sources = Lead::SOURCES;

        $defaultSubject = $lead->buildDefaultOfferSubject($lead->recommendedPlan);
        $defaultMessage = $lead->buildDefaultOfferMessage($lead->recommendedPlan);

        return view('saas.superadmin.leads.show', compact(
            'lead',
            'plans',
            'statuses',
            'sources',
            'defaultSubject',
            'defaultMessage'
        ));
    }

    public function update(Request $request, Lead $lead)
    {
        $validated = $this->validateLead($request);
        $lead->fill($validated);
        $dirtyFields = array_keys($lead->getDirty());
        $lead->save();

        $this->audit->log(
            'lead.updated',
            "Memperbarui data calon customer {$lead->laundry_name}.",
            $lead,
            null,
            ['changed_fields' => $dirtyFields, 'status' => $lead->status]
        );

        return back()->with('success', "Data calon customer {$lead->laundry_name} berhasil diperbarui.");
    }

    public function destroy(Lead $lead)
    {
        $name = $lead->laundry_name;
        $lead->delete();

        $this->audit->log(
            'lead.deleted',
            "Menghapus calon customer: {$name}."
        );

        return redirect()
            ->route('superadmin.leads.index')
            ->with('success', "Calon customer {$name} berhasil dihapus.");
    }

    /**
     * Kirim pesan penawaran ke calon customer melalui Email SMTP.
     */
    public function sendEmail(Request $request, Lead $lead)
    {
        if (empty($lead->email)) {
            return back()->with('error', 'Email calon customer belum diisi. Lengkapi alamat email terlebih dahulu.');
        }

        $validated = $request->validate([
            'subject' => 'required|string|max:180',
            'message' => 'required|string|max:5000',
            'plan_id' => 'nullable|exists:plans,id',
            'include_trial_cta' => 'nullable|boolean',
        ]);

        $plan = $request->filled('plan_id')
            ? Plan::find($validated['plan_id'])
            : $lead->recommendedPlan;

        $includeTrialCta = $request->boolean('include_trial_cta');

        try {
            Mail::to($lead->email)->send(new LeadOfferMail(
                $lead,
                $validated['subject'],
                $validated['message'],
                $plan,
                $includeTrialCta
            ));

            LeadOutreachLog::create([
                'lead_id' => $lead->id,
                'sent_by' => Auth::id(),
                'channel' => 'email',
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'plan_id' => $plan?->id,
                'recipient' => $lead->email,
                'status' => 'sent',
                'created_at' => Carbon::now(),
            ]);

            $updates = ['last_contacted_at' => Carbon::now()];
            if ($lead->status === 'new') {
                $updates['status'] = 'contacted';
            }
            $lead->update($updates);

            $this->audit->log(
                'lead.email_sent',
                "Mengirim email penawaran ke {$lead->laundry_name} ({$lead->email}).",
                $lead,
                null,
                ['subject' => $validated['subject'], 'plan' => $plan?->slug]
            );

            return back()->with('success', "Email penawaran berhasil dikirim ke {$lead->email}.");
        } catch (\Throwable $e) {
            Log::error('Failed to send lead offer email', [
                'lead_id' => $lead->id,
                'email' => $lead->email,
                'error' => $e->getMessage(),
            ]);

            LeadOutreachLog::create([
                'lead_id' => $lead->id,
                'sent_by' => Auth::id(),
                'channel' => 'email',
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'plan_id' => $plan?->id,
                'recipient' => $lead->email,
                'status' => 'failed',
                'created_at' => Carbon::now(),
            ]);

            return back()->with('error', 'Gagal mengirim email penawaran. Periksa konfigurasi SMTP dan coba lagi.');
        }
    }

    /**
     * Catat pesan penawaran WhatsApp dan hasilkan tautan wa.me (Tanpa API).
     */
    public function sendWhatsapp(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:3000',
            'plan_id' => 'nullable|exists:plans,id',
        ]);

        $phone = $lead->whatsappPhone();
        if (!$phone) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor WhatsApp calon customer belum diisi.',
                ], 422);
            }

            return back()->with('error', 'Nomor WhatsApp calon customer belum diisi. Lengkapi nomor terlebih dahulu.');
        }

        $planId = $request->filled('plan_id') ? (int) $validated['plan_id'] : $lead->recommended_plan_id;
        $waUrl = $lead->buildWhatsAppUrl($validated['message']);

        $log = LeadOutreachLog::create([
            'lead_id' => $lead->id,
            'sent_by' => Auth::id(),
            'channel' => 'whatsapp',
            'subject' => null,
            'message' => $validated['message'],
            'plan_id' => $planId,
            'recipient' => $phone,
            'status' => 'opened_wa',
            'created_at' => Carbon::now(),
        ]);

        $updates = ['last_contacted_at' => Carbon::now()];
        if ($lead->status === 'new') {
            $updates['status'] = 'contacted';
        }
        $lead->update($updates);

        $this->audit->log(
            'lead.whatsapp_opened',
            "Menyiapkan pesan penawaran WhatsApp untuk {$lead->laundry_name} ({$phone}).",
            $lead,
            null,
            ['log_id' => $log->id, 'recipient' => $phone]
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'wa_url' => $waUrl,
                'lead_status' => $lead->status,
                'lead_status_label' => $lead->statusLabel(),
                'lead_status_badge' => $lead->statusBadge(),
            ]);
        }

        return back()
            ->with('success', 'Pesan WhatsApp berhasil dicatat dan siap dikirim. Klik tombol Buka WhatsApp jika tab baru tidak terbuka otomatis.')
            ->with('wa_open_url', $waUrl);
    }

    /**
     * Konversi calon customer menjadi Tenant aktif di Kucira.
     */
    public function convertToTenant(Request $request, Lead $lead)
    {
        if ($lead->converted_tenant_id) {
            return redirect()
                ->route('superadmin.tenants.show', $lead->converted_tenant_id)
                ->with('info', 'Calon customer ini sudah dikonversi menjadi tenant.');
        }

        $validated = $request->validate([
            'email' => 'required|email|unique:users,email|unique:tenants,email|max:150',
            'phone' => 'required|string|max:25',
            'password' => 'required|string|min:6',
            'plan_id' => 'nullable|exists:plans,id',
            'days' => 'required|integer|min:1|max:3650',
            'mark_email_verified' => 'nullable|boolean',
            'record_invoice' => 'nullable|boolean',
            'invoice_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            'payment_notes' => 'nullable|string|max:255',
        ]);

        $plan = !empty($validated['plan_id'])
            ? Plan::find($validated['plan_id'])
            : ($lead->recommendedPlan ?? Plan::where('slug', 'trial')->first());

        $result = DB::transaction(function () use ($request, $validated, $lead, $plan) {
            $provisioned = $this->provisioning->provision([
                'laundry_name' => $lead->laundry_name,
                'owner_name' => $lead->contact_name,
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'address' => $lead->city ? 'Kota ' . $lead->city : null,
                'plan' => $plan,
                'days' => (int) $validated['days'],
                'mark_email_verified' => $request->boolean('mark_email_verified'),
                'record_invoice' => $request->boolean('record_invoice'),
                'invoice_amount' => $validated['invoice_amount'] ?? null,
                'payment_method' => $request->input('payment_method') ?: 'manual_transfer',
                'payment_notes' => $validated['payment_notes'] ?? null,
                'admin_notes' => $lead->notes ? "Dikonversi dari Lead (#{$lead->id}).\n" . $lead->notes : "Dikonversi dari Lead (#{$lead->id}).",
            ]);

            $lead->update([
                'status' => 'converted',
                'converted_tenant_id' => $provisioned['tenant']->id,
                'email' => $validated['email'],
                'phone' => $validated['phone'],
            ]);

            return $provisioned;
        });

        $tenant = $result['tenant'];

        $this->audit->log(
            'lead.converted',
            "Mengonversi calon customer {$lead->laundry_name} menjadi tenant aktif.",
            $lead,
            $tenant->id,
            ['lead_id' => $lead->id, 'plan' => $plan?->slug, 'days' => (int) $validated['days']]
        );

        return redirect()
            ->route('superadmin.tenants.show', $tenant->id)
            ->with('success', "Calon customer {$lead->laundry_name} berhasil dikonversi menjadi tenant!");
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateLead(Request $request): array
    {
        return $request->validate([
            'laundry_name' => 'required|string|max:120',
            'contact_name' => 'required|string|max:120',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:30',
            'city' => 'nullable|string|max:100',
            'source' => 'required|in:' . implode(',', array_keys(Lead::SOURCES)),
            'status' => 'required|in:' . implode(',', array_keys(Lead::STATUSES)),
            'recommended_plan_id' => 'nullable|exists:plans,id',
            'next_follow_up_at' => 'nullable|date',
            'notes' => 'nullable|string|max:2000',
        ]);
    }

    protected function buildQuery(Request $request): Builder
    {
        $query = Lead::with(['recommendedPlan', 'convertedTenant'])
            ->withCount('outreachLogs');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('laundry_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->boolean('follow_up_due')) {
            $query->whereNotIn('status', ['converted', 'lost'])
                ->whereNotNull('next_follow_up_at')
                ->whereDate('next_follow_up_at', '<=', Carbon::today());
        }

        return $query;
    }
}
