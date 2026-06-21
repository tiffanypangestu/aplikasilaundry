<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'service_name' => 'Cuci Lipat Reguler',
                'description' => 'Cuci bersih dan lipat rapi. Estimasi 2-3 hari.',
                'price' => 7000.00,
                'estimated_days' => 3,
                'is_active' => true,
            ],
            [
                'service_name' => 'Cuci Setrika Reguler',
                'description' => 'Cuci bersih dan setrika licin. Estimasi 2-3 hari.',
                'price' => 9000.00,
                'estimated_days' => 3,
                'is_active' => true,
            ],
            [
                'service_name' => 'Cuci Setrika Express',
                'description' => 'Cuci bersih dan setrika licin. Selesai dalam 1 hari.',
                'price' => 15000.00,
                'estimated_days' => 1,
                'is_active' => true,
            ],
            [
                'service_name' => 'Setrika Saja',
                'description' => 'Hanya setrika. Estimasi 1-2 hari.',
                'price' => 5000.00,
                'estimated_days' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
