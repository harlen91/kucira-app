<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Tenant\TenantContext;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrintReceiptTest extends TestCase
{
    use RefreshDatabase;

    protected $tenant;
    protected $user;
    protected $customer;
    protected $service;
    protected $transaction;

    protected function setUp(): void
    {
        parent::setUp();

        $plan = Plan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'price' => 99000,
        ]);

        $this->tenant = Tenant::create([
            'name' => 'Laundry Tes Print',
            'slug' => 'laundry-tes-print',
            'status' => 'active',
        ]);

        $this->tenant->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => 'active',
            'expires_at' => Carbon::now()->addMonth(),
        ]);

        $this->user = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Admin Print',
            'email' => 'adminprint@laundry.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        TenantContext::set($this->tenant);

        $this->customer = Customer::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 45'
        ]);

        $this->service = Service::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Cuci Komplit Kiloan',
            'unit' => 'kg',
            'price' => 8000
        ]);

        $this->transaction = Transaction::create([
            'tenant_id' => $this->tenant->id,
            'invoice_no' => 'INV-TEST-001',
            'customer_id' => $this->customer->id,
            'user_id' => $this->user->id,
            'total_price' => 24000,
            'paid_amount' => 30000,
            'change_amount' => 6000,
            'down_payment' => 0,
            'status' => 'Selesai',
            'payment_status' => 'Lunas',
            'shelf_location' => 'Rak B-3'
        ]);

        TransactionDetail::create([
            'transaction_id' => $this->transaction->id,
            'service_id' => $this->service->id,
            'qty' => 3,
            'price' => 8000,
            'subtotal' => 24000
        ]);

        TenantContext::clear();
    }

    public function test_can_render_58mm_receipt()
    {
        $response = $this->actingAs($this->user)
            ->get(route('transactions.print', [$this->transaction->id, 'format' => '58mm']));

        $response->assertStatus(200);
        $response->assertSee('INV-TEST-001');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Rak B-3');
        $response->assertSee('58mm');
    }

    public function test_can_render_80mm_receipt()
    {
        $response = $this->actingAs($this->user)
            ->get(route('transactions.print', [$this->transaction->id, 'format' => '80mm']));

        $response->assertStatus(200);
        $response->assertSee('INV-TEST-001');
        $response->assertSee('80mm');
        $response->assertSee('Cuci Komplit Kiloan');
    }

    public function test_can_render_label_tag()
    {
        $response = $this->actingAs($this->user)
            ->get(route('transactions.print-label', $this->transaction->id));

        $response->assertStatus(200);
        $response->assertSee('INV-TEST-001');
        $response->assertSee('Label Tag Cucian');
    }

    public function test_can_render_a4_invoice()
    {
        $response = $this->actingAs($this->user)
            ->get(route('transactions.print-a4', $this->transaction->id));

        $response->assertStatus(200);
        $response->assertSee('FAKTUR LAUNDRY');
        $response->assertSee('INV-TEST-001');
    }

    public function test_whatsapp_redirect()
    {
        $response = $this->actingAs($this->user)
            ->get(route('transactions.whatsapp', $this->transaction->id));

        $response->assertStatus(302);
        $this->assertStringContainsString('wa.me/6281234567890', $response->headers->get('Location'));
    }

    public function test_settings_update_printer_preferences()
    {
        $payload = [
            'store_name' => 'SUPER CLEAN LAUNDRY',
            'store_tagline' => 'Wangi Seharian',
            'store_phone' => '0899999999',
            'store_address' => 'Jl. Diponegoro 10',
            'default_paper_size' => '80mm',
            'receipt_footer_thanks' => 'Sampai jumpa kembali!',
            'show_cashier_name' => '1',
            'show_shelf_location' => '1',
            'promo_required_points' => '10',
            'promo_service_id' => $this->service->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('settings.update'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('settings', [
            'tenant_id' => $this->tenant->id,
            'key' => 'store_name',
            'value' => 'SUPER CLEAN LAUNDRY'
        ]);
        $this->assertDatabaseHas('settings', [
            'tenant_id' => $this->tenant->id,
            'key' => 'default_paper_size',
            'value' => '80mm'
        ]);
    }
}
