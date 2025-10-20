@extends('layout')

@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Proveedores</h1>
    <a href="{{ route('proveedores.create') }}" class="btn btn-primary mb-3">+ Nuevo Proveedor</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach($proveedores as $proveedor)
            <tr>
                <td>{{ $proveedor->nombre }}</td>
                <td>{{ $proveedor->telefono ?? '-' }}</td>
                <td>{{ $proveedor->email ?? '-' }}</td>
                <td>{{ $proveedor->direccion ?? '-' }}</td>
                <td>
                    <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar proveedor?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $proveedores->links() }}
</div>
@endsection
