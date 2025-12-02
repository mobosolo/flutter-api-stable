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


        // URL de base de votre API, utilisée pour les images
        $baseUrl = 'http://10.135.107.121:8000/';

        // Création de 8 types de café différents
        $products = [
            // 1. Arabica
            [
                'name' => 'Grains Arabica Classique',
                'description' => 'Doux, aromatique. Notes de caramel et d\'agrumes.',
                'price' => 15.99,
                'image_url' => $baseUrl . 'chocolate.jpg',
            ],
            // 2. Robusta
            [
                'name' => 'Mélange Robusta Intense',
                'description' => 'Corsé, puissant. Crème épaisse. Teneur élevée en caféine.',
                'price' => 12.50,
                'image_url' => $baseUrl . 'chocolatemilk.jpg',
            ],
            // 3. Éthiopien Yirgacheffe (Single Origin)
            [
                'name' => 'Éthiopie Yirgacheffe (Moka)',
                'description' => 'Fruité, floral. Saveurs de jasmin et de bergamote. Rare.',
                'price' => 18.99,
                'image_url' => $baseUrl . 'decadent.jpg',
            ],
            // 4. Colombien Supremo
            [
                'name' => 'Colombie Supremo',
                'description' => 'Équilibré, corps moyen. Acidité vive, finale noisettée.',
                'price' => 14.50,
                'image_url' => $baseUrl . 'expresso.jpg',
            ],
            // 5. Décaféiné
            [
                'name' => 'Décaféiné Suisse',
                'description' => 'Goût riche, sans caféine. Processus à l\'eau naturelle.',
                'price' => 16.90,
                'image_url' => $baseUrl . 'lata.jpg',
            ],
            // 6. Torréfaction Claire (Light Roast)
            [
                'name' => 'Torréfaction Claire (Aube)',
                'description' => 'Léger, acide. Préserve les saveurs originales du grain.',
                'price' => 13.00,
                'image_url' => $baseUrl . 'milkshakes.jpg',
            ],
            // 7. Torréfaction Fonçée (Dark Roast)
            [
                'name' => 'Torréfaction Foncée (Nuit)',
                'description' => 'Amertume prononcée. Notes de chocolat noir et fumées.',
                'price' => 14.00,
                'image_url' => $baseUrl . 'mocha.png',
            ],
            // 8. Kopi Luwak (Exemple Premium)
            [
                'name' => 'Kopi Luwak (Premium)',
                'description' => 'Café premium, complexe. Extrêmement lisse et très rare.',
                'price' => 59.99, // Prix élevé pour illustrer le premium
                'image_url' => $baseUrl . 'salted.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}