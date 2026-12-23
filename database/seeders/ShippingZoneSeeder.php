<?php

namespace Database\Seeders;

use App\Models\ShippingZone;
use Illuminate\Database\Seeder;

class ShippingZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            [
                'name' => 'Al Hoceima',
                'delivery_fee' => 20,
            ],
            [
                'name' => 'Northern Morocco',
                'delivery_fee' => 35,
            ],
            [
                'name' => 'Rest of Morocco',
                'delivery_fee' => 45,
            ],
            [
                'name' => 'International Shipping',
                'delivery_fee' => 150,
            ],
        ];

        foreach ($zones as $zone) {
            ShippingZone::updateOrCreate(
                ['name' => $zone['name']],
                [
                    'delivery_fee' => $zone['delivery_fee'],
                    'is_active' => true,
                ]
            );
        }
    }
}

