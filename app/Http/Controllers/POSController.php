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
        $customers = Customer::all();
        $promo_required_points = Setting::where('key', 'promo_required_points')->first()->value ?? 5;
        $promo_service_id = Setting::where('key', 'promo_service_id')->first()->value ?? null;
        $promo_service = $promo_service_id ? Service::find($promo_service_id) : null;

        return view('pos.index', compact('services', 'customers', 'promo_required_points', 'promo_service'));
    }

    public function getCustomerData($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Pelanggan tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'points' => $customer->points]);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|integer',
            'items.*.qty' => 'required|numeric|gt:0|max:10000',
            'items.*.is_promo' => 'nullable',
            'paid_amount' => 'required|numeric|min:0',
            'use_promo' => 'nullable',
        ]);

        $tenant = \App\Tenant\TenantContext::get();
        if ($tenant && !$tenant->canCreateTransaction()) {
            return response()->json([
                'success' => false,
                'message' => 'Batas transaksi bulanan paket Anda telah tercapai. Silakan upgrade paket langganan Anda untuk melanjutkan.',
            ], 403);
        }

        DB::beginTransaction();
        try {
            $customer = Customer::lockForUpdate()->findOrFail($validated['customer_id']);

            $serviceIds = collect($validated['items'])->pluck('service_id')->unique()->values();
            $services = Service::with('inventories')
                ->whereIn('id', $serviceIds)
                ->get()
                ->keyBy('id');

            $wantsPromo = filter_var($request->input('use_promo', false), FILTER_VALIDATE_BOOLEAN);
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

            // Logika Poin
            if ($promoClaimed) {
                $customer->decrement('points', $requiredPoints);
            } else {
                // Tiap transaksi normal (bukan klaim promo) dapat +1 poin
                $customer->increment('points');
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
                'whatsapp_url' => route('transactions.whatsapp', $transaction->id),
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
