<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelicula;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pelicula::factory(10)->create();
    }
}