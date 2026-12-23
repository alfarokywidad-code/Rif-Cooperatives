<?php

namespace Database\Seeders;

use App\Models\PromoCode;
use Illuminate\Database\Seeder;

class PromoCodeSeeder extends Seeder
{
    public function run(): void
    {
        $promoCodes = [
            [
                'code' => 'RIF10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_total' => 100,
                'usage_limit' => 100,
            ],
            [
                'code' => 'WELCOME20',
                'discount_type' => 'fixed',
                'discount_value' => 20,
                'min_total' => 150,
                'usage_limit' => 50,
            ],
        ];

        foreach ($promoCodes as $data) {

            PromoCode::updateOrCreate(
                ['code' => $data['code']],
                [
                    'discount_type' => $data['discount_type'],
                    'discount_value' => $data['discount_value'],
                    'min_total' => $data['min_total'],
                    'expires_at' => now()->addYear(),
                    'usage_limit' => $data['usage_limit'],
                    'used_count' => 0,
                    'is_active' => true,
                ]
            );
        }
    }
}

