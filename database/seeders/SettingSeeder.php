<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $service = Service::where('name', 'Cuci Komplit')->first();
        $serviceId = $service ? $service->id : 1;

        Setting::updateOrCreate(['key' => 'promo_required_points'], ['value' => '5']);
        Setting::updateOrCreate(['key' => 'promo_service_id'], ['value' => $serviceId]);
    }
}
