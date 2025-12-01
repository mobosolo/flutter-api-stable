<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création de 5 produits de démonstration
        $products = [
            [
                'name' => 'T-Shirt Coton Bio',
                'description' => 'Un t-shirt classique en coton 100% biologique, doux et durable.',
                'price' => 29.99,
                'image_url' => 'https://placehold.co/300x300/4c7c8c/ffffff?text=T-SHIRT',
            ],
            [
                'name' => 'Casque Sans Fil Pro',
                'description' => 'Un son haute fidélité avec réduction de bruit active. Idéal pour le voyage.',
                'price' => 199.50,
                'image_url' => 'https://placehold.co/300x300/c75b5b/ffffff?text=CASQUE',
            ],
            [
                'name' => 'Clavier Mécanique RGB',
                'description' => 'Clavier mécanique compact avec interrupteurs ultra-rapides et éclairage RGB personnalisable.',
                'price' => 125.00,
                'image_url' => 'https://placehold.co/300x300/a3cc69/000000?text=CLAVIER',
            ],
            [
                'name' => 'Montre Connectée Sport',
                'description' => 'Suivi d\'activité, GPS intégré et autonomie de 7 jours. Compatible iOS et Android.',
                'price' => 89.90,
                'image_url' => 'https://placehold.co/300x300/34495e/ffffff?text=MONTRE',
            ],
            [
                'name' => 'Lampe de Bureau LED',
                'description' => 'Lampe à intensité réglable avec port de charge USB. Design moderne et élégant.',
                'price' => 45.99,
                'image_url' => 'https://placehold.co/300x300/f39c12/ffffff?text=LAMPE',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}