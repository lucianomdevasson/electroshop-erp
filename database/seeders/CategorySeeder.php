<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cables',
                'description' => 'Cables y conductores eléctricos para instalaciones residenciales, comerciales e industriales.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Protecciones eléctricas',
                'description' => 'Llaves térmicas, disyuntores, protectores de tensión y accesorios.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Iluminación',
                'description' => 'Lámparas, luminarias, reflectores y soluciones de iluminación LED.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Canalización',
                'description' => 'Caños, cajas, bandejas portacables, canaletas y accesorios.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Tomas y teclas',
                'description' => 'Tomacorrientes, interruptores, bastidores, tapas y módulos.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Tableros eléctricos',
                'description' => 'Gabinetes, tableros, rieles DIN y accesorios de montaje.',
                'sort_order' => 6,
            ],
            [
                'name' => 'Herramientas',
                'description' => 'Herramientas manuales, instrumentos de medición y elementos para instaladores.',
                'sort_order' => 7,
            ],
            [
                'name' => 'Automatización',
                'description' => 'Contactores, relés, temporizadores, sensores y componentes de control.',
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'active' => true,
                    'sort_order' => $category['sort_order'],
                ]
            );
        }
    }
}