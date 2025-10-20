<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Laptop Dell XPS 13',
                'descripcion' => 'Ultrabook con pantalla Full HD',
                'precio' => 4800.50,
                'stock' => 10,
                'categoria_id' => 1,
                'proveedor_id' => 1,
            ],
            [
                'nombre' => 'Mouse Logitech MX Master 3',
                'descripcion' => 'Mouse inalámbrico ergonómico',
                'precio' => 420.00,
                'stock' => 25,
                'categoria_id' => 2,
                'proveedor_id' => 2,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
