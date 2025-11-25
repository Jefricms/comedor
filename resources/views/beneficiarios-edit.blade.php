<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar beneficiario</title>

    {{-- mismo css que la pantalla principal --}}
    <link rel="stylesheet" href="{{ asset('css/beneficiario.css') }}">
</head>
<body class="beneficiarios edit-page">

<div class="container">

    {{-- NAVBAR --}}
    <header class="navbar">
        <div class="logo">
            <span class="title">Ali Data</span>
        </div>

        <nav class="menu">
            <a href="/inicio">Inicio</a>
            <a href="{{ route('beneficiarios.index') }}" class="active">Beneficiarios</a>
            <a href="/donaciones">Donaciones</a>
            <a href="/reportes">Reportes</a>
            <a href="/registro">Registro</a>
            <a href="/logout">Cerrar sesión</a>
            
        </nav>
    </header>

    {{-- CONTENIDO --}}
    <main class="main-content">
        {{-- LADO IZQUIERDO: FORM --}}
        <section class="panel-left">
            <h1 class="big-title">Editar beneficiario</h1>
            <p class="subtitle">
                Actualiza los datos del beneficiario del comedor público.
            </p>

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Mensaje de éxito (opcional) --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card edit-card">
                <form action="{{ route('beneficiarios.update', $beneficiario->id) }}" method="POST" class="form-grid">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <label class="form-label">Nombre completo</label>
                        <input class="form-input" type="text" name="nombre_completo"
                               value="{{ old('nombre_completo', $beneficiario->nombre_completo) }}" required>
                    </div>

                    <div class="form-row">
                        <label class="form-label">DNI</label>
                        <input class="form-input" type="text" name="dni"
                               value="{{ old('dni', $beneficiario->dni) }}" required>
                    </div>

                    <div class="form-row">
                        <label class="form-label">Edad</label>
                        <input class="form-input" type="number" name="edad"
                               value="{{ old('edad', $beneficiario->edad) }}">
                    </div>

                    <div class="form-row">
                        <label class="form-label">Dirección</label>
                        <input class="form-input" type="text" name="direccion"
                               value="{{ old('direccion', $beneficiario->direccion) }}">
                    </div>

                    <div class="form-row">
                        <label class="form-label">Tipo de apoyo</label>
                        <input class="form-input" type="text" name="tipo_apoyo"
                               placeholder="Comedor, medio pago, etc."
                               value="{{ old('tipo_apoyo', $beneficiario->tipo_apoyo) }}">
                    </div>

                    <div class="form-row">
                        <label class="form-label">Observaciones</label>
                        <textarea class="form-input" name="observaciones" rows="3">{{ old('observaciones', $beneficiario->observaciones) }}</textarea>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('beneficiarios.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>