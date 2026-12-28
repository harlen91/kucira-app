<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class POSController extends Controller
{
    public function index()
    {
        $services = Service::all();
        $recentCustomers = Customer::whereNotNull('phone')
            ->where('phone', '!=', '')
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'phone', 'address', 'points']);
        $promo_required_points = (int) (Setting::where('key', 'promo_required_points')->value('value') ?? 5);
        $promo_service_id = Setting::where('key', 'promo_service_id')->value('value');
        $promo_service = $promo_service_id ? Service::find($promo_service_id) : null;

        return view('pos.index', compact('services', 'recentCustomers', 'promo_required_points', 'promo_service'));
    }

    public function searchCustomers(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $requiredPoints = (int) (Setting::where('key', 'promo_required_points')->value('value') ?? 5);

        $query = Customer::whereNotNull('phone')
            ->where('phone', '!=', '');

        if ($q !== '') {
            $digits = preg_replace('/\D+/', '', $q);
            $altDigits = null;
            if ($digits !== '') {
                if (str_starts_with($digits, '62')) {
                    $altDigits = '0' . substr($digits, 2);
                } elseif (str_starts_with($digits, '0')) {
                    $altDigits = '62' . substr($digits, 1);
                }
            }

            $normalizedExpr = "REPLACE(REPLACE(REPLACE(REPLACE(phone, '-', ''), ' ', ''), '+', ''), '.', '')";

            $query->where(function ($builder) use ($q, $digits, $altDigits, $normalizedExpr) {
                $builder->where('name', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");

                if ($digits !== '') {
                    $builder->orWhereRaw("{$normalizedExpr} LIKE ?", ["%{$digits}%"]);
                }

                if ($altDigits !== null && $altDigits !== '') {
                    $builder->orWhereRaw("{$normalizedExpr} LIKE ?", ["%{$altDigits}%"]);
                }
            });
        }

        $customers = $query->latest('updated_at')
            ->take(10)
            ->get(['id', 'name', 'phone', 'address', 'points'])
            ->map(function (Customer $customer) use ($requiredPoints) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                    'points' => (int) $customer->points,
                    'can_claim_promo' => (int) $customer->points >= $requiredPoints,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'customers' => $customers,
        ]);
    }

    public function quickStoreCustomer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string|max:500',
        ]);

        $normalized = Customer::normalizePhone($validated['phone']);
        if ($normalized === '') {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP / WhatsApp tidak valid.',
            ], 422);
        }

        $variants = [$normalized];
        if (str_starts_with($normalized, '0')) {
            $variants[] = '62' . substr($normalized, 1);
        }

        $normalizedExpr = "REPLACE(REPLACE(REPLACE(REPLACE(phone, '-', ''), ' ', ''), '+', ''), '.', '')";
        $placeholders = implode(',', array_fill(0, count($variants), '?'));

        $existing = Customer::whereNotNull('phone')
            ->where('phone', '!=', '')
            ->whereRaw("{$normalizedExpr} IN ({$placeholders})", $variants)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'duplicate' => true,
                'message' => 'Nomor HP sudah terdaftar atas nama ' . $existing->name . '.',
                'existing_customer' => [
                    'id' => $existing->id,
                    'name' => $existing->name,
                    'phone' => $existing->phone,
                    'address' => $existing->address,
                    'points' => (int) $existing->points,
                ],
            ], 409);
        }

        $customer = Customer::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan baru berhasil ditambahkan.',
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'address' => $customer->address,
                'points' => 0,
            ],
        ], 201);
    }

    public function getCustomerData($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Pelanggan tidak ditemukan'], 404);
        }
        return response()->json([
            'success' => true,
            'points' => (int) $customer->points,
            'is_walk_in' => $customer->isWalkIn(),
        ]);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'is_walk_in' => 'nullable',
            'customer_id' => 'required_without:is_walk_in|nullable|integer',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|integer',
            'items.*.qty' => 'required|numeric|gt:0|max:10000',
            'items.*.is_promo' => 'nullable',
            'paid_amount' => 'required|numeric|min:0',
            'use_promo' => 'nullable',
        ]);

        $isWalkIn = filter_var($request->input('is_walk_in', false), FILTER_VALIDATE_BOOLEAN);
        if (!$isWalkIn && empty($validated['customer_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan pilih pelanggan atau gunakan mode Pelanggan Umum.',
            ], 422);
        }

        $tenant = \App\Tenant\TenantContext::get();
        if ($tenant && !$tenant->canCreateTransaction()) {
            return response()->json([
                'success' => false,
                'message' => 'Batas transaksi bulanan paket Anda telah tercapai. Silakan upgrade paket langganan Anda untuk melanjutkan.',
            ], 403);
        }

        DB::beginTransaction();
        try {
            if ($isWalkIn) {
                $walkIn = Customer::getOrCreateWalkIn();
                $customer = Customer::lockForUpdate()->findOrFail($walkIn->id);
            } else {
                $customer = Customer::lockForUpdate()->findOrFail($validated['customer_id']);
            }

            $customerIsWalkIn = $customer->isWalkIn();

            $serviceIds = collect($validated['items'])->pluck('service_id')->unique()->values();
            $services = Service::with('inventories')
                ->whereIn('id', $serviceIds)
                ->get()
                ->keyBy('id');

            $wantsPromo = !$customerIsWalkIn && filter_var($request->input('use_promo', false), FILTER_VALIDATE_BOOLEAN);
            $requiredPoints = (int) (Setting::where('key', 'promo_required_points')->value('value') ?? 5);
            $promoServiceId = (int) (Setting::where('key', 'promo_service_id')->value('value') ?? 0);
            $promoClaimed = false;

            $lineItems = [];
            $total_price = 0;

            foreach ($validated['items'] as $item) {
                $service = $services->get((int) $item['service_id']);
                if (!$service) {
                    throw (new ModelNotFoundException())->setModel(Service::class, [(int) $item['service_id']]);
                }

                $qty = (float) $item['qty'];
                $isPromoItem = filter_var($item['is_promo'] ?? false, FILTER_VALIDATE_BOOLEAN);

                if (
                    $wantsPromo
                    && !$promoClaimed
                    && $isPromoItem
                    && $promoServiceId > 0
                    && $service->id === $promoServiceId
                    && $customer->points >= $requiredPoints
                ) {
                    $qty = 1;
                    $unitPrice = 0;
                    $promoClaimed = true;
                } else {
                    // Selalu gunakan harga resmi dari database, bukan dari input klien
                    $unitPrice = (float) $service->price;
                }

                $subtotal = $unitPrice * $qty;
                $total_price += $subtotal;

                $lineItems[] = [
                    'service' => $service,
                    'qty' => $qty,
                    'price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $paidAmount = (float) $validated['paid_amount'];
            $invoice_no = 'INV-' . date('YmdHis') . '-' . rand(100, 999);

            $payment_status = 'Lunas';
            $down_payment = 0;
            $change_amount = $paidAmount - $total_price;

            if ($paidAmount < $total_price) {
                $payment_status = ($paidAmount > 0) ? 'DP (Sebagian)' : 'Belum Lunas';
                $down_payment = $paidAmount;
                $change_amount = 0;
            }

            $transaction = Transaction::create([
                'invoice_no' => $invoice_no,
                'customer_id' => $customer->id,
                'user_id' => Auth::id(),
                'total_price' => $total_price,
                'paid_amount' => $paidAmount,
                'down_payment' => $down_payment,
                'change_amount' => $change_amount,
                'status' => 'Antrean',
                'payment_status' => $payment_status,
            ]);

            foreach ($lineItems as $line) {
                $service = $line['service'];

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'service_id' => $service->id,
                    'qty' => $line['qty'],
                    'price' => $line['price'],
                    'subtotal' => $line['subtotal'],
                ]);

                // OTOMASI PENGURANGAN STOK
                foreach ($service->inventories as $inventory) {
                    $totalUsage = $inventory->pivot->usage_qty * $line['qty'];
                    $inventory->decrement('stock', $totalUsage);
                }
            }

            // Logika Poin (Pelanggan Umum tidak mendapat / menukar poin)
            if (!$customerIsWalkIn) {
                if ($promoClaimed) {
                    $customer->decrement('points', $requiredPoints);
                } else {
                    // Tiap transaksi normal (bukan klaim promo) dapat +1 poin
                    $customer->increment('points');
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses!',
                'transaction_id' => $transaction->id,
                'invoice_no' => $transaction->invoice_no,
                'print_url' => route('transactions.print', [$transaction->id, 'autoprint' => '1']),
                'print_58mm_url' => route('transactions.print', [$transaction->id, 'format' => '58mm', 'autoprint' => '1']),
                'print_80mm_url' => route('transactions.print', [$transaction->id, 'format' => '80mm', 'autoprint' => '1']),
                'label_url' => route('transactions.print-label', $transaction->id),
                'whatsapp_url' => !empty($customer->phone) ? route('transactions.whatsapp', $transaction->id) : null,
                'redirect_url' => route('transactions.show', $transaction->id)
            ]);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan atau layanan tidak ditemukan.'
            ], 422);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('POS checkout failed', [
                'tenant_id' => $tenant?->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses transaksi.'
            ], 500);
        }
    }
}
