<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Propiedad - UPT Aragua</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Registrar Nueva Propiedad (Tabla Hija)</h4>
                </div>
                <div class="card-body">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('propiedades.store') }}" method="POST">
                        @csrf <div class="mb-3">
                            <label class="form-label">Dirección:</label>
                            <input type="text" name="direccion" 
                                   class="form-control @error('direccion') is-invalid @enderror" 
                                   value="{{ old('direccion') }}"> @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Precio Alquiler ($):</label>
                                <input type="number" step="0.01" name="precio_alquiler" 
                                       class="form-control @error('precio_alquiler') is-invalid @enderror" 
                                       value="{{ old('precio_alquiler') }}">
                                @error('precio_alquiler')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nro. de Habitaciones:</label>
                                <input type="number" name="habitaciones" 
                                       class="form-control @error('habitaciones') is-invalid @enderror" 
                                       value="{{ old('habitaciones') }}">
                                @error('habitaciones')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Zona (Padre):</label>
                            <div class="input-group">
                                <select name="zona_id" class="form-select @error('zona_id') is-invalid @enderror">
                                    <option value="">Seleccione una zona...</option>
                                    @foreach($zonas as $zona)
                                        <option value="{{ $zona->id }}" {{ old('zona_id') == $zona->id ? 'selected' : '' }}>
                                            {{ $zona->nombre }}
                                        </option> 
                                    @endforeach
                                </select>
                                <a href="{{ route('zonas.create') }}" class="btn btn-outline-secondary">+ Nueva</a>
                            </div>
                            @error('zona_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Guardar Propiedad</button>
                            <a href="{{ route('propiedades.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>