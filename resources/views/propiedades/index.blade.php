<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inmobiliaria - UPT Aragua</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h1 class="h4 mb-0">Lista de Propiedades - Enunciado 9</h1>
                <div>
                    <a href="{{ route('zonas.create') }}" class="btn btn-outline-light btn-sm">Nueva Zona</a>
                    <a href="{{ route('propiedades.create') }}" class="btn btn-light btn-sm">Nueva Propiedad</a>
                </div>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover table-striped border align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Dirección</th>
                                <th>Precio Alquiler</th>
                                <th>Habitaciones</th>
                                <th>Zona (Padre)</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($propiedades as $p)
                                <tr>
                                    <td>{{ $p->direccion }}</td>
                                    <td><span class="fw-bold">{{ number_format($p->precio_alquiler, 2) }} $</span></td>
                                    <td>{{ $p->habitaciones }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $p->zona->nombre ?? 'Sin Zona' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('propiedades.edit', $p->id) }}"
                                                class="btn btn-sm btn-warning shadow-sm">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </a>

                                            <form action="{{ route('propiedades.destroy', $p->id) }}" method="POST"
                                                onsubmit="return confirm('¿Está seguro de eliminar esta propiedad?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger shadow-sm">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No hay propiedades registradas aún.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-muted text-center small">
                UPT Aragua "Federico Brito Figueroa" - Paradigmas de Programación - Informática II Sección 1<br>
                <strong>CRUD Completo - Eloquent ORM</strong>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>