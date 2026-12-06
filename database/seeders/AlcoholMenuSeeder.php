<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class AlcoholMenuSeeder extends Seeder
{
    /**
     * Seed 10 additional alcohol products for HY Karaoke Lounge.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Captain Morgan Gold Rum 750ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 350000,
                'selling_price' => 550000,
                'stock' => 15,
                'min_stock' => 5,
                'alcohol_content' => '35% ABV',
                'image' => null,
                'description' => 'Spiced gold rum dengan aroma vanila, karamel, dan rempah hangat; nikmat disajikan dingin atau dengan cola.',
                'is_active' => true,
            ],
            [
                'name' => 'Jim Beam White Kentucky Bourbon Whiskey 750ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 420000,
                'selling_price' => 680000,
                'stock' => 15,
                'min_stock' => 5,
                'alcohol_content' => '40% ABV',
                'image' => null,
                'description' => 'Kentucky straight bourbon klasik beraroma oak panggang dan vanila lembut dengan finish yang halus.',
                'is_active' => true,
            ],
            [
                'name' => 'Label 5 Classic Black Blended Whisky 700ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 300000,
                'selling_price' => 480000,
                'stock' => 15,
                'min_stock' => 5,
                'alcohol_content' => '40% ABV',
                'image' => null,
                'description' => 'Blended Scotch whisky yang seimbang dengan sentuhan malt lembut, buah segar, dan asap ringan.',
                'is_active' => true,
            ],
            [
                'name' => 'Jameson Irish Whiskey 700ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 470000,
                'selling_price' => 750000,
                'stock' => 15,
                'min_stock' => 5,
                'alcohol_content' => '40% ABV',
                'image' => null,
                'description' => 'Irish whiskey triple-distilled dengan karakter halus, sentuhan kayu manis, vanila, dan sherry.',
                'is_active' => true,
            ],
            [
                'name' => 'Martell VSOP 1 Liter',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 1200000,
                'selling_price' => 1850000,
                'stock' => 10,
                'min_stock' => 3,
                'alcohol_content' => '40% ABV',
                'image' => null,
                'description' => 'Cognac VSOP premium berkarakter kaya buah kuning matang, kayu oak halus, dan aroma elegan.',
                'is_active' => true,
            ],
            [
                'name' => 'Jose Cuervo Especial Silver Tequila 750ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 390000,
                'selling_price' => 620000,
                'stock' => 15,
                'min_stock' => 5,
                'alcohol_content' => '38% ABV',
                'image' => null,
                'description' => 'Tequila silver jernih berbahan agave biru dengan rasa segar, ideal untuk shot dengan garam dan jeruk nipis.',
                'is_active' => true,
            ],
            [
                'name' => 'Anggur Merah Orang Tua 620ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 80000,
                'selling_price' => 135000,
                'stock' => 25,
                'min_stock' => 5,
                'alcohol_content' => '14.7% ABV',
                'image' => null,
                'description' => 'Anggur merah legendaris bercita rasa manis khas rempah Nusantara, pas dinikmati dingin bersama teman.',
                'is_active' => true,
            ],
            [
                'name' => 'Anggur Merah Gold Orang Tua 620ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 95000,
                'selling_price' => 165000,
                'stock' => 25,
                'min_stock' => 5,
                'alcohol_content' => '19.7% ABV',
                'image' => null,
                'description' => 'Varian Gold dengan kadar alkohol lebih tinggi dan karakter rasa buah serta rempah yang lebih pekat.',
                'is_active' => true,
            ],
            [
                'name' => 'Kawa Kawa Anggur Buah Blackcurrant 600ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 75000,
                'selling_price' => 130000,
                'stock' => 25,
                'min_stock' => 5,
                'alcohol_content' => '19.8% ABV',
                'image' => null,
                'description' => 'Minuman anggur buah rasa blackcurrant yang manis dan segar dengan aroma berry yang kuat.',
                'is_active' => true,
            ],
            [
                'name' => 'Kawa Kawa Anggur Hijau 600ml',
                'category' => 'alcohol',
                'unit' => 'bottle',
                'purchase_price' => 75000,
                'selling_price' => 130000,
                'stock' => 25,
                'min_stock' => 5,
                'alcohol_content' => '19.8% ABV',
                'image' => null,
                'description' => 'Minuman anggur hijau bercita rasa segar dan ringan, cocok dinikmati dengan es batu di room karaoke.',
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
