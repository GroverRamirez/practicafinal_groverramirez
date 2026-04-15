<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        return [
            'nombre'      => fake()->randomElement(['Laptops', 'Periféricos', 'Redes', 'Almacenamiento',
                                                     'Monitores', 'Teclados', 'Ratones', 'Impresoras'])
                             . ' ' . fake()->unique()->numerify('###'),
            'descripcion' => fake()->sentence(12),
            'estado'      => fake()->randomElement(['activo', 'inactivo']),
        ];
    }
}
