@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-center">
        <div class="card" style="width: 500px; height: auto;">
            <div class="card-header">
                <h3>Editar Perfil</h3>
            </div>
            <div class="card-body">
                <!-- Formulario para actualizar nombre y email -->
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')
                    
                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               name="name" value="{{ old('name', Auth::user()->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        </div>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email', Auth::user()->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn login_btn float-right">
                            Actualizar Perfil
                        </button>
                    </div>
                </form>

                <hr class="bg-light">

                <!-- Formulario para cambiar contraseña -->
                <h5 class="text-white mt-4">Cambiar Contraseña</h5>
                
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')
                    
                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                        </div>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                               name="current_password" placeholder="Contraseña actual">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                        </div>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               name="password" placeholder="Nueva contraseña">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                        </div>
                        <input type="password" class="form-control" 
                               name="password_confirmation" placeholder="Confirmar nueva contraseña">
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn login_btn float-right">
                            Cambiar Contraseña
                        </button>
                    </div>
                </form>

                <hr class="bg-light">

                <!-- Formulario para eliminar cuenta -->
                <h5 class="text-white mt-4 text-danger">Eliminar Cuenta</h5>
                
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    
                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-exclamation-triangle"></i></span>
                        </div>
                        <input type="password" class="form-control" 
                               name="password" placeholder="Ingresa tu contraseña para confirmar">
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-danger float-right" 
                                onclick="return confirm('¿Estás seguro de eliminar tu cuenta? Esta acción no se puede deshacer.')">
                            Eliminar Cuenta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
