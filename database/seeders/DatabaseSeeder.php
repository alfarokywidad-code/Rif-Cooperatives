<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CatalogSeeder::class,
            ShippingZoneSeeder::class,
            UserSeeder::class,
            CooperativeSeeder::class,
            PromoCodeSeeder::class,
        ]);
    }
}

