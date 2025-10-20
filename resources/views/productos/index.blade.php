@extends('layout')

@section('content')
<div class="container mt-5">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">Inventario Interno</h1>
        <a href="{{ route('productos.create') }}" class="btn btn-success btn-lg">
            <i class="bi bi-plus-circle"></i> Nuevo Producto
        </a>
    </div>

    <!-- Mensaje de éxito -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <!-- Inventario tipo cards -->
    <div class="row g-4">
        @forelse($productos as $producto)
        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white text-center">
                    <strong>{{ $producto->nombre }}</strong>
                </div>
                <div class="card-body text-center">
                    @if($producto->imagen)
                        <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" class="img-fluid rounded mb-2" style="height:120px; object-fit:cover;">
                    @else
                        <div class="text-muted mb-2">Sin imagen</div>
                    @endif
                    <p class="mb-1"><strong>Categoría:</strong> {{ $producto->categoria->nombre }}</p>
                    <p class="mb-1"><strong>Proveedor:</strong> {{ $producto->proveedor->nombre ?? '-' }}</p>
                    <p class="text-success fw-bold mb-1">${{ number_format($producto->precio, 2) }}</p>
                    <p>
                        @if($producto->stock > 0)
                            <span class="badge bg-primary">Stock: {{ $producto->stock }}</span>
                        @else
                            <span class="badge bg-danger">Agotado</span>
                        @endif
                    </p>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning btn-sm me-1">
                        <i class="bi bi-pencil-square"></i> Editar
                    </a>
                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar producto?')">
                            <i class="bi bi-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">
            <p>No hay productos registrados.</p>
        </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $productos->links() }}
    </div>

</div>
@endsection
