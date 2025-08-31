<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // safer than truncate() for SQLite
        Product::query()->delete();

        $items = [
            ['Coffee Beans', 'Fresh Arabica blend.', 1199, 'https://picsum.photos/seed/coffee/600/400'],
            ['Ceramic Mug',  'Matte black, 350ml.',  899, 'https://picsum.photos/seed/mug/600/400'],
            ['French Press', 'Glass 600ml.',        2499, 'https://picsum.photos/seed/press/600/400'],
        ];

        foreach ($items as [$name,$desc,$cents,$img]) {
            Product::create([
                'name'        => $name,
                'description' => $desc,
                'price_cents' => $cents,
                'image_url'   => $img,
            ]);
        }
    }
}
