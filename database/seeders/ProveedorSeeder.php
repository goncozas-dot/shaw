<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proveedor;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        Proveedor::insert([
            ['nombre' => 'TechWorld', 'email' => 'contacto@techworld.com', 'telefono' => '999888777', 'direccion' => 'Av. Tecnológica 123'],
            ['nombre' => 'CompuStore', 'email' => 'ventas@compustore.com', 'telefono' => '988777666', 'direccion' => 'Calle Central 45'],
        ]);
    }
}
