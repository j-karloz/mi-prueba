@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-box"></i> Detalles del Producto
                    </h4>
                </div>

                <div class="card-body">
                    <div class="row">
                        @if($producto->imagen)
                            <div class="col-md-4 text-center">
                                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" 
                                     class="img-fluid rounded shadow-sm">
                            </div>
                            <div class="col-md-8">
                        @else
                            <div class="col-md-12">
                        @endif
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Código:</th>
                                        <td><strong>{{ $producto->codigo }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nombre:</th>
                                        <td>{{ $producto->nombre }}</td>
                                    </tr>
                                    <tr>
                                        <th>Descripción:</th>
                                        <td>{{ $producto->descripcion ?: 'Sin descripción' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Categoría:</th>
                                        <td>{{ $producto->categoria ?: 'Sin categoría' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Precio:</th>
                                        <td class="text-success font-weight-bold">${{ number_format($producto->precio, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Stock:</th>
                                        <td>
                                            @if($producto->stock <= 5 && $producto->stock > 0)
                                                <span class="badge badge-warning badge-lg">{{ $producto->stock }} unidades</span>
                                            @elseif($producto->stock == 0)
                                                <span class="badge badge-danger badge-lg">Agotado</span>
                                            @else
                                                <span class="badge badge-success badge-lg">{{ $producto->stock }} unidades</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Estado:</th>
                                        <td>
                                            @if($producto->activo)
                                                <span class="badge badge-success">Activo</span>
                                            @else
                                                <span class="badge badge-danger">Inactivo</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Fecha de creación:</th>
                                        <td>{{ $producto->created_at->format('d/m/Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Última actualización:</th>
                                        <td>{{ $producto->updated_at->format('d/m/Y H:i:s') }}</td>
                                    </tr>
                                </table>
                            </div>
                    </div>

                    <div class="form-group mt-3">
                        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Producto
                        </a>
                        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection