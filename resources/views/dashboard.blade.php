@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Dashboard</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <h5>¡Bienvenido, {{ Auth::user()->name }}!</h5>
                        <p>Has iniciado sesión correctamente en el sistema.</p>
                        <p><strong>Tu correo electrónico registrado es:</strong> {{ Auth::user()->email }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>Información de usuario</h5>
                                    <hr>
                                    <p><strong>Nombre:</strong> {{ Auth::user()->name }}</p>
                                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                                    <p><strong>Miembro desde:</strong> {{ Auth::user()->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>Acciones</h5>
                                    <hr>
                                    <a href="{{ route('profile.edit') }}" class="btn btn-light btn-block mb-2">Editar Perfil</a>
                                    <a href="{{ route('productos.index') }}" class="btn btn-light btn-block mb-2">Ver Productos</a>
                                    <a href="{{ route('clientes.index') }}" class="btn btn-light btn-block">Ver Clientes</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection