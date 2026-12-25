<?php

namespace Database\Seeders;

use App\Models\Basket;
use App\Models\Category;
use App\Models\Cooperative;
use App\Models\Label;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class CooperativeSeeder extends Seeder
{
    public function run(): void
    {
        $cooperatives = [
            [
                'email' => 'rifhoney@rifmarket.test',
                'user_name' => 'Rif Honey Cooperative',
                'phone' => '0600000011',
                'name' => 'Rif Honey Cooperative',
                'cover_photo' => 'images/cooperatives/rif-cooperative-1.jpg',
                'village' => 'Imzouren',
                'story' => 'A local cooperative producing natural honey from the mountains of the Rif.',
                'founded_year' => 2018,
                'members_count' => 12,
                'women_led' => true,
                'is_featured' => true,
                'products' => [
                    [
                        'name' => 'Wild Mountain Honey',
                        'category' => 'Honey',
                        'description' => 'Pure natural honey collected from wild mountain flowers in the Rif.',
                        'price' => 120,
                        'stock' => 30,
                        'labels' => ['Natural', 'Local Product'],
                    ],
                    [
                        'name' => 'Orange Blossom Honey',
                        'category' => 'Honey',
                        'description' => 'A delicate honey with a floral aroma and smooth texture.',
                        'price' => 95,
                        'stock' => 25,
                        'labels' => ['Traditional', 'Local Product'],
                    ],
                    [
                        'name' => 'Traditional Honey Jar',
                        'category' => 'Honey',
                        'description' => 'Traditional honey prepared and packaged by cooperative members.',
                        'price' => 80,
                        'stock' => 20,
                        'labels' => ['Handmade', 'Women Led'],
                    ],
                ],
                'basket' => [
                    'name' => 'Rif Honey Gift Box',
                    'description' => 'A selection of traditional honey from the Rif.',
                    'price' => 220,
                    'products' => [
                        'Wild Mountain Honey' => 1,
                        'Orange Blossom Honey' => 1,
                    ],
                ],
            ],

            [
                'email' => 'rifolive@rifmarket.test',
                'user_name' => 'Rif Olive Cooperative',
                'phone' => '0600000012',
                'name' => 'Rif Olive Cooperative',
                'cover_photo' => 'images/cooperatives/rif-cooperative-2.jpg',
                'village' => 'Beni Bouayach',
                'story' => 'A family-run cooperative preserving traditional olive cultivation and oil production.',
                'founded_year' => 2015,
                'members_count' => 18,
                'women_led' => false,
                'is_featured' => true,
                'products' => [
                    [
                        'name' => 'Extra Virgin Olive Oil',
                        'category' => 'Olive Oil',
                        'description' => 'Cold-pressed extra virgin olive oil from local Rif olive trees.',
                        'price' => 140,
                        'stock' => 35,
                        'labels' => ['Natural', 'Traditional'],
                    ],
                    [
                        'name' => 'Traditional Olive Soap',
                        'category' => 'Natural Cosmetics',
                        'description' => 'Handmade soap prepared with traditional olive oil.',
                        'price' => 35,
                        'stock' => 50,
                        'labels' => ['Handmade', 'Natural'],
                    ],
                    [
                        'name' => 'Rif Olive Oil Small Bottle',
                        'category' => 'Olive Oil',
                        'description' => 'A small bottle of authentic olive oil, perfect for gifting.',
                        'price' => 75,
                        'stock' => 40,
                        'labels' => ['Gift Idea', 'Local Product'],
                    ],
                ],
                'basket' => [
                    'name' => 'Olive Heritage Gift Box',
                    'description' => 'A gift box featuring local olive oil and handmade olive soap.',
                    'price' => 190,
                    'products' => [
                        'Extra Virgin Olive Oil' => 1,
                        'Traditional Olive Soap' => 2,
                    ],
                ],
            ],

            [
                'email' => 'riftraditions@rifmarket.test',
                'user_name' => 'Rif Traditions Cooperative',
                'phone' => '0600000013',
                'name' => 'Rif Traditions Cooperative',
                'cover_photo' => 'images/cooperatives/rif-cooperative-3.jpg',
                'village' => 'Ajdir',
                'story' => 'A cooperative celebrating Rif culinary traditions and handmade local products.',
                'founded_year' => 2020,
                'members_count' => 15,
                'women_led' => true,
                'is_featured' => true,
                'products' => [
                    [
                        'name' => 'Traditional Rif Couscous',
                        'category' => 'Traditional Food',
                        'description' => 'Traditional handmade couscous prepared using local methods.',
                        'price' => 55,
                        'stock' => 40,
                        'labels' => ['Handmade', 'Traditional'],
                    ],
                    [
                        'name' => 'Dried Figs',
                        'category' => 'Dried Fruits',
                        'description' => 'Naturally dried figs carefully selected from local farms.',
                        'price' => 65,
                        'stock' => 35,
                        'labels' => ['Natural', 'Local Product'],
                    ],
                    [
                        'name' => 'Handmade Rif Basket',
                        'category' => 'Handmade Crafts',
                        'description' => 'A handmade decorative basket inspired by Rif traditions.',
                        'price' => 110,
                        'stock' => 15,
                        'labels' => ['Handmade', 'Women Led'],
                    ],
                ],
                'basket' => [
                    'name' => 'Taste of the Rif Gift Box',
                    'description' => 'A traditional gift selection featuring couscous and dried figs.',
                    'price' => 135,
                    'products' => [
                        'Traditional Rif Couscous' => 1,
                        'Dried Figs' => 1,
                    ],
                ],
            ],
        ];

        foreach ($cooperatives as $data) {

            /*
             * Create the cooperative user account.
             */
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['user_name'],
                    'phone' => $data['phone'],
                    'password' => 'Password123!',
                    'role' => 'cooperative',
                    'is_approved' => true,
                ]
            );

            /*
             * Create or update the cooperative profile.
             */
            $cooperative = Cooperative::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $data['name'],
                    'cover_photo' => $data['cover_photo'],
                    'village' => $data['village'],
                    'story' => $data['story'],
                    'founded_year' => $data['founded_year'],
                    'members_count' => $data['members_count'],
                    'women_led' => $data['women_led'],
                    'is_featured' => $data['is_featured'],
                ]
            );

            $createdProducts = [];

            /*
             * Create or update products.
             */
            foreach ($data['products'] as $productData) {

                $category = Category::where(
                    'name',
                    $productData['category']
                )->firstOrFail();

                $product = Product::updateOrCreate(
                    [
                        'cooperative_id' => $cooperative->id,
                        'name' => $productData['name'],
                    ],
                    [
                        'category_id' => $category->id,
                        'description' => $productData['description'],
                        'price' => $productData['price'],
                        'stock' => $productData['stock'],
                        'is_active' => true,
                    ]
                );

                $labelIds = Label::whereIn(
                    'name',
                    $productData['labels']
                )->pluck('id');

                $product->labels()->sync($labelIds);

                $createdProducts[$product->name] = $product;
            }

            /*
             * Create or update the gift basket.
             */
            $basketData = $data['basket'];

            $basket = Basket::updateOrCreate(
                [
                    'cooperative_id' => $cooperative->id,
                    'name' => $basketData['name'],
                ],
                [
                    'description' => $basketData['description'],
                    'price' => $basketData['price'],
                    'is_active' => true,
                ]
            );

            /*
             * Attach basket products and quantities.
             */
            $basketProducts = [];

            foreach ($basketData['products'] as $productName => $quantity) {

                $product = $createdProducts[$productName];

                $basketProducts[$product->id] = [
                    'quantity' => $quantity,
                ];
            }

            $basket->products()->sync($basketProducts);
        }
    }
}
