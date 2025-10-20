<?php

namespace App\Services;

use App\Models\Producto;

class InventarioService
{
    public function actualizarStock(Producto $producto, int $cantidad, string $operacion = 'sumar')
    {
        if ($operacion === 'restar') {
            $producto->stock = max(0, $producto->stock - $cantidad);
        } else {
            $producto->stock += $cantidad;
        }
        $producto->save();
    }

    public function subirImagen($file)
    {
        if (!$file) return null;
        $nombre = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $nombre);
        return 'uploads/' . $nombre;
    }
}
