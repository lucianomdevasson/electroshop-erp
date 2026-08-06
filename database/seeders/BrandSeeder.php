<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Schneider Electric',
                'website' => 'https://www.se.com',
                'sort_order' => 1,
            ],
            [
                'name' => 'Prysmian',
                'website' => 'https://www.prysmian.com',
                'sort_order' => 2,
            ],
            [
                'name' => 'Sica',
                'website' => 'https://www.sicaelec.com',
                'sort_order' => 3,
            ],
            [
                'name' => 'Kalop',
                'website' => null,
                'sort_order' => 4,
            ],
            [
                'name' => 'Cambre',
                'website' => 'https://www.cambre.com.ar',
                'sort_order' => 5,
            ],
            [
                'name' => 'Genrod',
                'website' => 'https://www.genrod.com.ar',
                'sort_order' => 6,
            ],
            [
                'name' => 'Philips',
                'website' => 'https://www.lighting.philips.com',
                'sort_order' => 7,
            ],
            [
                'name' => 'Osram',
                'website' => 'https://www.osram.com',
                'sort_order' => 8,
            ],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['slug' => Str::slug($brand['name'])],
                [
                    'name' => $brand['name'],
                    'website' => $brand['website'],
                    'active' => true,
                    'sort_order' => $brand['sort_order'],
                ]
            );
        }
    }
}