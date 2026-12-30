<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\SuperAdminAuditService;
use Illuminate\Http\Request;

class SuperAdminPlanController extends Controller
{
    public function __construct(
        protected SuperAdminAuditService $audit
    ) {}

    public function index()
    {
        $plans = Plan::withCount([
            'subscriptions as active_tenants_count' => function ($q) {
                $q->whereIn('status', ['active', 'trial']);
            },
        ])->orderBy('price')->get();

        return view('saas.superadmin.plans.index', compact('plans'));
    }

    public function create()
    {
        $plan = new Plan([
            'interval' => 'monthly',
            'max_outlets' => 1,
            'max_users' => 3,
            'max_transactions_monthly' => 500,
            'is_active' => true,
        ]);

        return view('saas.superadmin.plans.form', compact('plan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|alpha_dash|max:60|unique:plans,slug',
            'price' => 'required|numeric|min:0',
            'interval' => 'required|in:monthly,yearly',
            'max_outlets' => 'required|integer|min:0',
            'max_users' => 'required|integer|min:0',
            'max_transactions_monthly' => 'required|integer|min:0',
            'features_text' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $plan = Plan::create([
            'name' => $validated['name'],
            'slug' => strtolower($validated['slug']),
            'price' => $validated['price'],
            'interval' => $validated['interval'],
            'max_outlets' => (int) $validated['max_outlets'],
            'max_users' => (int) $validated['max_users'],
            'max_transactions_monthly' => (int) $validated['max_transactions_monthly'],
            'features' => $this->parseFeatures($validated['features_text'] ?? ''),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->audit->log(
            'plan.created',
            "Membuat paket langganan baru: {$plan->name} (Rp " . number_format($plan->price, 0, ',', '.') . ').',
            $plan,
            null,
            ['slug' => $plan->slug, 'price' => (float) $plan->price]
        );

        return redirect()->route('superadmin.plans.index')
            ->with('success', "Paket {$plan->name} berhasil ditambahkan.");
    }

    public function edit(Plan $plan)
    {
        return view('saas.superadmin.plans.form', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $isTrial = $plan->slug === 'trial';

        $rules = [
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'interval' => 'required|in:monthly,yearly',
            'max_outlets' => 'required|integer|min:0',
            'max_users' => 'required|integer|min:0',
            'max_transactions_monthly' => 'required|integer|min:0',
            'features_text' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];

        if (!$isTrial) {
            $rules['slug'] = 'required|alpha_dash|max:60|unique:plans,slug,' . $plan->id;
        }

        $validated = $request->validate($rules);

        $before = [
            'price' => (float) $plan->price,
            'max_outlets' => $plan->max_outlets,
            'max_users' => $plan->max_users,
            'max_transactions_monthly' => $plan->max_transactions_monthly,
            'is_active' => $plan->is_active,
        ];

        $plan->update([
            'name' => $validated['name'],
            'slug' => $isTrial ? 'trial' : strtolower($validated['slug']),
            'price' => $validated['price'],
            'interval' => $validated['interval'],
            'max_outlets' => (int) $validated['max_outlets'],
            'max_users' => (int) $validated['max_users'],
            'max_transactions_monthly' => (int) $validated['max_transactions_monthly'],
            'features' => $this->parseFeatures($validated['features_text'] ?? ''),
            'is_active' => $isTrial ? true : $request->boolean('is_active'),
        ]);

        $this->audit->log(
            'plan.updated',
            "Memperbarui paket langganan: {$plan->name}.",
            $plan,
            null,
            [
                'before' => $before,
                'after' => [
                    'price' => (float) $plan->price,
                    'max_outlets' => $plan->max_outlets,
                    'max_users' => $plan->max_users,
                    'max_transactions_monthly' => $plan->max_transactions_monthly,
                    'is_active' => $plan->is_active,
                ],
            ]
        );

        return redirect()->route('superadmin.plans.index')
            ->with('success', "Paket {$plan->name} berhasil diperbarui.");
    }

    public function toggleActive(Plan $plan)
    {
        if ($plan->slug === 'trial') {
            return back()->with('error', 'Paket Starter Trial tidak dapat dinonaktifkan.');
        }

        $plan->update(['is_active' => !$plan->is_active]);

        $this->audit->log(
            'plan.toggled',
            ($plan->is_active ? 'Mengaktifkan' : 'Menonaktifkan') . " paket {$plan->name}.",
            $plan,
            null,
            ['is_active' => $plan->is_active]
        );

        $stateLabel = $plan->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Paket {$plan->name} berhasil {$stateLabel}.");
    }

    /**
     * @return array<int, string>
     */
    protected function parseFeatures(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));
    }
}
