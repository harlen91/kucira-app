<?php

namespace Tests\Feature;

use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingSeoAndUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_includes_seo_meta_open_graph_and_json_ld(): void
    {
        Plan::create([
            'name' => 'Basic UMKM',
            'slug' => 'basic',
            'price' => 49000,
            'max_transactions_monthly' => 500,
            'max_users' => 3,
            'features' => ['1 Outlet', 'Cetak Struk Thermal 58mm/80mm'],
            'is_active' => true,
        ]);

        $response = $this->get(route('landing'));

        $response->assertStatus(200)
            ->assertSee('Kucira')
            ->assertSee('Coba Gratis 14 Hari')
            ->assertSee('<meta name="description"', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('SoftwareApplication', false)
            ->assertSee('FAQPage', false)
            ->assertSee('Organization', false)
            ->assertSee('favicon.svg', false)
            ->assertSee('Basic UMKM');
    }

    public function test_landing_page_has_no_fabricated_metrics_or_em_dashes_or_old_optima_branding(): void
    {
        $response = $this->get(route('landing'));
        $html = $response->getContent();

        $response->assertStatus(200);
        $this->assertStringNotContainsString('1.000+', $html);
        $this->assertStringNotContainsString('99.9%', $html);
        $this->assertStringNotContainsString('4.9/5.0', $html);
        $this->assertStringNotContainsString('unsplash.com', $html);
        $this->assertStringNotContainsString('app-icon.jpg', $html);
        $this->assertStringNotContainsString('Optima', $html);
        $this->assertStringNotContainsString('—', $html);
    }

    public function test_sitemap_xml_returns_valid_xml_with_public_routes(): void
    {
        $response = $this->get(route('sitemap'));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);

        $locs = [];
        foreach ($xml->url as $url) {
            $locs[] = (string) $url->loc;
        }

        $this->assertContains(url('/'), $locs);
        $this->assertContains(route('register.show'), $locs);
        $this->assertContains(route('status-checker.index'), $locs);
    }

    public function test_landing_page_displays_default_subscription_plans_even_before_seeding(): void
    {
        $response = $this->get(route('landing'));

        $response->assertStatus(200)
            ->assertSee('Starter (Free Trial 14 Hari)')
            ->assertSee('Basic UMKM')
            ->assertSee('Pro Business')
            ->assertSee('Enterprise Multi-Cabang')
            ->assertSee('Rp 49.000')
            ->assertSee('Rp 99.000')
            ->assertSee('Rp 199.000')
            ->assertSee('500 / bulan')
            ->assertSee('Unlimited')
            ->assertSee('Midtrans');
    }

    public function test_public_auth_and_tenant_pages_load_kucira_theme(): void
    {
        $this->get(route('login'))->assertStatus(200)->assertSee('kucira-theme.css', false);
        $this->get(route('register.show'))->assertStatus(200)->assertSee('kucira-theme.css', false);
        $this->get(route('status-checker.index'))->assertStatus(200)->assertSee('kucira-theme.css', false);
        $this->get(route('password.request'))->assertStatus(200)->assertSee('kucira-theme.css', false);
    }

    public function test_all_web_routes_are_cacheable_without_closures(): void
    {
        foreach (app('router')->getRoutes() as $route) {
            if (!in_array('web', $route->middleware(), true)) {
                continue;
            }

            $this->assertFalse(
                $route->getAction('uses') instanceof \Closure,
                "Route [{$route->uri()}] menggunakan Closure sehingga php artisan route:cache akan gagal."
            );
        }
    }
}
