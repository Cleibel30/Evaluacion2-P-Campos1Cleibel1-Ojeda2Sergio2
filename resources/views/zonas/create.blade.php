<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Zona - UPT Aragua</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fa; }
        .main-container { max-width: 600px; margin-top: 50px; }
    </style>
</head>
<body>

<div class="container main-container">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">Enunciado 9: Registro de Zona</h2>
        <p class="text-muted">Complete el nombre de la zona para poder asignar propiedades posteriormente.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('zonas.store') }}" method="POST">
                @csrf 

                <div class="mb-4">
                    <label for="nombre" class="form-label fw-semibold">Nombre de la Zona:</label>
                    <input type="text" 
                           name="nombre" 
                           id="nombre" 
                           class="form-control @error('nombre') is-invalid @enderror" 
                           value="{{ old('nombre') }}" 
                           placeholder="Ej. El Limón, Cagua...">
                    
                    @error('nombre')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Guardar Zona
                    </button>
                    <a href="{{ route('propiedades.create') }}" class="btn btn-outline-secondary btn-sm">
                        Ir a Registro de Propiedades
                    </a>
                </div>
            </form>
        </div>
    </div>

    <footer class="mt-5 text-center">
        <hr>
        <small class="text-muted">
            UPTP "Federico Brito Figueroa" - Paradigmas de Programación <br>
            <strong>Fase III - Laravel 12</strong>
        </small>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>