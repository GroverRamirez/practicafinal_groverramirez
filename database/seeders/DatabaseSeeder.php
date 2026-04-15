<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario de demostración
        User::updateOrCreate(
            ['email' => 'admin@demo.com'],
            ['name' => 'Admin Demo', 'password' => bcrypt('12345678')]
        );

        // Datos de ejemplo estructurados
        $dataset = [
            [
                'nombre'      => 'Laptops',
                'descripcion' => 'Equipos portátiles para trabajo y estudio.',
                'estado'      => 'activo',
                'productos'   => [
                    ['nombre' => 'Lenovo ThinkPad E14',    'precio' => 1080.00, 'stock' => 8,
                     'descripcion' => 'Procesador Intel Core i5, 8GB RAM, 256GB SSD.'],
                    ['nombre' => 'HP Pavilion 15',         'precio' =>  850.00, 'stock' => 12,
                     'descripcion' => 'AMD Ryzen 5, 8GB RAM, 512GB SSD.'],
                    ['nombre' => 'Dell Inspiron 15 3000',  'precio' =>  720.00, 'stock' => 5,
                     'descripcion' => 'Intel Core i3, 4GB RAM, 256GB HDD.'],
                ],
            ],
            [
                'nombre'      => 'Periféricos',
                'descripcion' => 'Teclados, ratones, auriculares y más.',
                'estado'      => 'activo',
                'productos'   => [
                    ['nombre' => 'Teclado Mecánico Redragon K552', 'precio' =>  95.00, 'stock' => 20,
                     'descripcion' => 'Switch azul, retroiluminación roja.'],
                    ['nombre' => 'Ratón Logitech MX Master 3',     'precio' => 120.00, 'stock' => 15,
                     'descripcion' => 'Inalámbrico, 4000 DPI, ergonómico.'],
                    ['nombre' => 'Auriculares HyperX Cloud II',    'precio' => 110.00, 'stock' => 3,
                     'descripcion' => 'Sonido 7.1 virtual, micrófono desmontable.'],
                ],
            ],
            [
                'nombre'      => 'Monitores',
                'descripcion' => 'Pantallas para trabajo y gaming.',
                'estado'      => 'activo',
                'productos'   => [
                    ['nombre' => 'Monitor LG 24MK430H',       'precio' => 320.00, 'stock' => 7,
                     'descripcion' => '24 pulgadas, Full HD, IPS.'],
                    ['nombre' => 'Samsung Odyssey G5 27"',    'precio' => 580.00, 'stock' => 4,
                     'descripcion' => '27 pulgadas, QHD, 144Hz, curvo.'],
                ],
            ],
            [
                'nombre'      => 'Almacenamiento',
                'descripcion' => 'Discos duros, SSD y memorias USB.',
                'estado'      => 'activo',
                'productos'   => [
                    ['nombre' => 'SSD Samsung 870 EVO 500GB', 'precio' => 85.00, 'stock' => 30,
                     'descripcion' => 'SATA, 560 MB/s lectura.'],
                    ['nombre' => 'HDD Seagate 1TB 7200RPM',   'precio' => 55.00, 'stock' => 25,
                     'descripcion' => 'Disco duro interno 3.5".'],
                    ['nombre' => 'USB Kingston 64GB',          'precio' => 18.00, 'stock' => 0,
                     'descripcion' => 'USB 3.2 Gen 1, 120 MB/s.'],
                ],
            ],
            [
                'nombre'      => 'Redes',
                'descripcion' => 'Routers, switches y accesorios de red.',
                'estado'      => 'inactivo',
                'productos'   => [
                    ['nombre' => 'Router TP-Link Archer AX23', 'precio' => 130.00, 'stock' => 6,
                     'descripcion' => 'Wi-Fi 6, AX1800, dual band.'],
                ],
            ],
        ];

        foreach ($dataset as $item) {
            $productos = $item['productos'];
            unset($item['productos']);

            $cat = Categoria::updateOrCreate(['nombre' => $item['nombre']], $item);

            foreach ($productos as $p) {
                Producto::updateOrCreate(
                    ['nombre' => $p['nombre']],
                    [...$p, 'categoria_id' => $cat->id]
                );
            }
        }
    }
}
