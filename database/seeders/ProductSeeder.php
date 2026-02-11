<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use App\Models\ProductsModel;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // --- BOISSONS (Drinks) ---
            [
                'name' => 'Coca-Cola Classique',
                'category' => 'drinks',
                'price' => 1.50,
                'stock' => 24,
                'image_url' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Eau Minérale Evian',
                'category' => 'drinks',
                'price' => 1.00,
                'stock' => 50,
                'image_url' => 'https://images.unsplash.com/photo-1560023907-5f339617ea30?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Jus d\'Orange Pressé',
                'category' => 'drinks',
                'price' => 3.50,
                'stock' => 15,
                'image_url' => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Café Latte Macchiato',
                'category' => 'drinks',
                'price' => 2.80,
                'stock' => 20,
                'image_url' => 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?q=80&w=600&auto=format&fit=crop'
            ],

            // --- SNACKS ---
            [
                'name' => 'Chips Lay\'s Salées',
                'category' => 'snacks',
                'price' => 1.20,
                'stock' => 30,
                'image_url' => 'https://images.unsplash.com/photo-1566478431375-7ef94c6f3792?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Cookies Pépites Chocolat',
                'category' => 'snacks',
                'price' => 2.50,
                'stock' => 12,
                'image_url' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Mélange de Noix Bio',
                'category' => 'snacks',
                'price' => 3.00,
                'stock' => 10,
                'image_url' => 'https://images.unsplash.com/photo-1514944288352-fffbb99f01df?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Barre Proteinée Vanille',
                'category' => 'snacks',
                'price' => 1.80,
                'stock' => 45,
                'image_url' => 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?q=80&w=600&auto=format&fit=crop'
            ],

            // --- REPAS (Food) ---
            [
                'name' => 'Cheeseburger Gourmet',
                'category' => 'food',
                'price' => 9.50,
                'stock' => 8,
                'image_url' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Pizza Margherita Italienne',
                'category' => 'food',
                'price' => 12.00,
                'stock' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1574071318508-1cdbad80ad50?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Salade César Poulet',
                'category' => 'food',
                'price' => 8.50,
                'stock' => 10,
                'image_url' => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Sandwich Club Complet',
                'category' => 'food',
                'price' => 6.50,
                'stock' => 0, // Un produit en rupture pour tester l'affichage
                'image_url' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?q=80&w=600&auto=format&fit=crop'
            ],

            // --- AUTRES (Other) ---
            [
                'name' => 'Sac Cabas Réutilisable',
                'category' => 'other',
                'price' => 2.00,
                'stock' => 100,
                'image_url' => 'https://images.unsplash.com/photo-1544816153-12ad5d714481?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Gobelet Isotherme',
                'category' => 'other',
                'price' => 15.00,
                'stock' => 7,
                'image_url' => 'https://images.unsplash.com/photo-1517256011271-840858169600?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'name' => 'Serviettes en Papier (x50)',
                'category' => 'other',
                'price' => 1.50,
                'stock' => 40,
                'image_url' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=600&auto=format&fit=crop'
            ],
        ];

        foreach ($products as $productData) {
            // Utilisation de ProductsModel au lieu de Product
            ProductsModel::create($productData);
        }
    }
}
