<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema Inmobiliario - UPT Aragua</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { padding-top: 100px; background-color: #f4f7f6; }
        .main-container { max-width: 600px; }
    </style>
</head>
<body>

<div class="container main-container">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white text-center py-3">
            <h4 class="mb-0">Gestión de Propiedades</h4>
        </div>
        <div class="card-body p-4 text-center">
            <p class="text-muted">Bienvenido al sistema de administración de inmuebles.</p>
            
            <hr>

            <div class="d-grid gap-3 mt-4">
                <a href="{{ route('propiedades.index') }}" class="btn btn-primary btn-lg">
                    Entrar al Listado
                </a>

                <a href="{{ route('propiedades.create') }}" class="btn btn-outline-success">
                    Registrar Nueva Propiedad
                </a>
            </div>

            @if (Route::has('login'))
                <div class="mt-4 pt-3 border-top">
                    @auth
                        <span class="badge bg-info text-dark">Sesión iniciada</span>
                    @else
                        <a href="{{ route('login') }}" class="text-decoration-none text-muted small">Login Administrador</a>
                    @endauth
                </div>
            @endif
        </div>
        <div class="card-footer text-center text-secondary small py-3">
            UPT Aragua - Paradigmas de Programación - Enunciado 9
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>