<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Editar Propiedad</title>
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card-body">
                    <form action="{{ route('propiedades.update', $propiedad->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Dirección Exacta</label>
                            <input type="text" name="direccion" class="form-control"
                                value="{{ $propiedad->direccion }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio de Alquiler ($)</label>
                            <input type="number" name="precio_alquiler" class="form-control"
                                value="{{ $propiedad->precio_alquiler }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cantidad de Habitaciones</label>
                            <input type="number" name="habitaciones" class="form-control"
                                value="{{ $propiedad->habitaciones }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Zona Asignada</label>
                            <select name="zona_id" class="form-select">
                                @foreach($zonas as $zona)
                                    <option value="{{ $zona->id }}" {{ $zona->id == $propiedad->zona_id ? 'selected' : '' }}>
                                        {{ $zona->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Actualizar Cambios</button>
                        <a href="{{ route('propiedades.index') }}" class="btn btn-link w-100 mt-2">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>