<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::insert([
            ['nombre' => 'Laptops', 'descripcion' => 'Equipos portátiles'],
            ['nombre' => 'Monitores', 'descripcion' => 'Pantallas de escritorio'],
            ['nombre' => 'Impresoras', 'descripcion' => 'Equipos de impresión'],
        ]);
    }
}
