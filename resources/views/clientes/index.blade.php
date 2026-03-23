@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-users"></i> Lista de Clientes
                        </h4>
                        <a href="{{ route('clientes.create') }}" class="btn btn-light">
                            <i class="fas fa-plus"></i> Nuevo Cliente
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    <!-- FORMULARIO DE BÚSQUEDA SIMPLE -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5><i class="fas fa-search"></i> Buscar Clientes</h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('clientes.index') }}">
                                <div class="row">
                                    <div class="col-md-10">
                                        <input type="text" 
                                               class="form-control" 
                                               name="buscar" 
                                               value="{{ request('buscar') }}"
                                               placeholder="Buscar por NOMBRE, EMAIL o EDAD...">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-search"></i> Buscar
                                        </button>
                                    </div>
                                </div>
                                @if(request('buscar'))
                                    <div class="mt-2">
                                        <a href="{{ route('clientes.index') }}" class="text-muted">
                                            <i class="fas fa-times"></i> Limpiar búsqueda
                                        </a>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>

                    <!-- RESULTADOS -->
                    <div class="mb-3">
                        <strong>Total:</strong> {{ $clientes->total() }} clientes encontrados
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                                32
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Edad</th>
                                    <th>Teléfono</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clientes as $cliente)
                                    <tr>
                                        <td>{{ $cliente->id }}</td>
                                        <td>{{ $cliente->nombre }}</td>
                                        <td>{{ $cliente->email }}</td>
                                        <td>{{ $cliente->edad }} años</td>
                                        <td>{{ $cliente->telefono ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este cliente?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <div class="alert alert-info mb-0">
                                                <i class="fas fa-info-circle"></i> No hay clientes registrados.
                                                <a href="{{ route('clientes.create') }}" class="alert-link">Crear el primer cliente</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINACIÓN -->
                    <div class="d-flex justify-content-center">
                        {{ $clientes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection