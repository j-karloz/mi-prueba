@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <h4 class="mb-0">
                        <i class="fas fa-edit"></i> Editar Producto: {{ $producto->nombre }}
                    </h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="codigo">
                                        <i class="fas fa-barcode"></i> Código *
                                    </label>
                                    <input type="text" class="form-control @error('codigo') is-invalid @enderror" 
                                           id="codigo" name="codigo" value="{{ old('codigo', $producto->codigo) }}" required>
                                    @error('codigo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">
                                        <i class="fas fa-tag"></i> Nombre *
                                    </label>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="descripcion">
                                <i class="fas fa-align-left"></i> Descripción
                            </label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="precio">
                                        <i class="fas fa-dollar-sign"></i> Precio *
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('precio') is-invalid @enderror" 
                                           id="precio" name="precio" value="{{ old('precio', $producto->precio) }}" required>
                                    @error('precio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="stock">
                                        <i class="fas fa-boxes"></i> Stock *
                                    </label>
                                    <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                           id="stock" name="stock" value="{{ old('stock', $producto->stock) }}" required>
                                    @error('stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="categoria">
                                        <i class="fas fa-folder"></i> Categoría
                                    </label>
                                    <select class="form-control @error('categoria') is-invalid @enderror" id="categoria" name="categoria">
                                        <option value="">Seleccionar categoría</option>
                                        <option value="Electrónica" {{ old('categoria', $producto->categoria) == 'Electrónica' ? 'selected' : '' }}>Electrónica</option>
                                        <option value="Ropa" {{ old('categoria', $producto->categoria) == 'Ropa' ? 'selected' : '' }}>Ropa</option>
                                        <option value="Hogar" {{ old('categoria', $producto->categoria) == 'Hogar' ? 'selected' : '' }}>Hogar</option>
                                        <option value="Deportes" {{ old('categoria', $producto->categoria) == 'Deportes' ? 'selected' : '' }}>Deportes</option>
                                        <option value="Libros" {{ old('categoria', $producto->categoria) == 'Libros' ? 'selected' : '' }}>Libros</option>
                                    </select>
                                    @error('categoria')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="imagen">
                                <i class="fas fa-image"></i> Imagen del Producto
                            </label>
                            @if($producto->imagen)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" 
                                         style="max-width: 100px; max-height: 100px;" class="img-thumbnail">
                                    <br>
                                    <small class="text-muted">Imagen actual</small>
                                </div>
                            @endif
                            <input type="file" class="form-control-file @error('imagen') is-invalid @enderror" 
                                   id="imagen" name="imagen" accept="image/*">
                            <small class="form-text text-muted">Dejar en blanco para mantener la imagen actual. Formatos: JPG, PNG, GIF. Máx. 2MB</small>
                            @error('imagen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="activo" name="activo" value="1" 
                                       {{ old('activo', $producto->activo) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="activo">Producto activo</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Actualizar Producto
                            </button>
                            <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection