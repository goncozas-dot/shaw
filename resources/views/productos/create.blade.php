@extends('layout')

@section('content')
<div class="container mt-5">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">Agregar Nuevo Producto</h1>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-lg">
            <i class="bi bi-arrow-left-circle"></i> Volver
        </a>
    </div>

    <!-- Mensaje de errores -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <!-- Formulario dentro de card -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control form-control-lg" placeholder="Nombre del producto" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3" placeholder="Descripción del producto">{{ old('descripcion') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Precio (USD)</label>
                        <input type="number" name="precio" value="{{ old('precio') }}" step="0.01" min="0" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stock</label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" class="form-control" placeholder="Cantidad disponible" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Categoría</label>
                        <select name="categoria_id" class="form-select" required>
                            <option value="">Seleccione una categoría</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Proveedor</label>
                        <select name="proveedor_id" class="form-select">
                            <option value="">Seleccione un proveedor</option>
                            @foreach ($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}" {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                                    {{ $proveedor->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Imagen del Producto</label>
                    <input type="file" name="imagen" class="form-control">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg fw-semibold">
                        <i class="bi bi-save2"></i> Guardar Producto
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
