<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Label;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Honey',
            'Olive Oil',
            'Traditional Food',
            'Dried Fruits',
            'Natural Cosmetics',
            'Handmade Crafts',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['name' => $name],
                ['name' => $name]
            );
        }

        $labels = [
            'Organic',
            'Handmade',
            'Traditional',
            'Women Led',
            'Local Product',
            'Gift Idea',
            'Natural',
        ];

        foreach ($labels as $name) {
            Label::updateOrCreate(
                ['name' => $name],
                ['name' => $name]
            );
        }
    }
}

