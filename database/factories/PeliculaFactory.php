<?php

namespace Database\Factories;

use App\Models\Pelicula;
use Illuminate\Database\Eloquent\Factories\Factory;


class PeliculaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'titulo' => fake()->sentence(3),
        'director' => fake()->name(),
        'anio' => fake()->numberBetween(1980, 2026),
        'genero' => fake()->randomElement([
            'Accion',
            'Comedia',
            'Terror',
            'Ciencia Ficcion',
            'Drama'
        ]),
        'precio' => fake()->randomFloat(2, 50, 300),
    ];
}
}
