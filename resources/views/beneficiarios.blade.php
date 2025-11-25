<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beneficiarios</title>

    <link rel="stylesheet" href="css/beneficiario.css">
</head>

<body>

<header class="topbar">
    <div class="logo">Ali Data</div>

    <nav class="menu">
        <a href="/">Inicio</a>
        <a class="active" href="/beneficiarios">Beneficiarios</a>
        <a href="/donaciones">Donaciones</a>
        <a href="/reportes">Reportes</a>
        <a href="/registro">Registro</a>
        <a href="/logout">Cerrar sesión</a>
    </nav>
</header>

<div class="layout">

    {{-- PANEL IZQUIERDO --}}
    <section class="panel-left">

        <h1 class="title">Beneficiarios</h1>

        {{-- BUSCADOR --}}
        <div class="search-box">
            <input type="text" placeholder="Buscar beneficiario por nombre o DNI...">
        </div>

        {{-- FORMULARIO --}}
        <div class="card form-card">

            <h2>Agregar beneficiario</h2>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="success-box">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('beneficiarios.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nombre completo</label>
                        <input type="text" name="nombre_completo" required>
                    </div>

                    <div class="form-group">
                        <label>DNI</label>
                        <input type="text" name="dni" required>
                    </div>

                    <div class="form-group">
                        <label>Edad</label>
                        <input type="number" name="edad">
                    </div>

                    <div class="form-group">
                        <label>Dirección</label>
                        <input type="text" name="direccion">
                    </div>

                    <div class="form-group">
                        <label>Tipo de apoyo</label>
                        <input type="text" name="tipo_apoyo" placeholder="Comedor, medio pago…">
                    </div>

                    <div class="form-group form-full">
                        <label>Observaciones</label>
                        <input type="text" name="observaciones">
                    </div>
                </div>

                <button class="btn-main" type="submit">+ Agregar beneficiario</button>
            </form>
        </div>

        {{-- TABLA --}}
        <div class="card table-card">
            <h2>Listado de beneficiarios</h2>
            <p class="subtext">Mantén la información actualizada del comedor.</p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>DNI</th>
                            <th>Edad</th>
                            <th>Apoyo</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
@forelse ($beneficiarios as $b)
    <tr>
        <td>{{ $b->nombre_completo }}</td>
        <td>{{ $b->dni }}</td>
        <td>{{ $b->edad }}</td>
        <td>{{ $b->tipo_apoyo }}</td>
        <td>{{ $b->observaciones }}</td>

        <td class="acciones">
            {{-- Botón EDITAR (luego armamos bien el editar en el controlador) --}}
            <a href="{{ route('beneficiarios.edit', $b->id) }}" class="btn-accion btn-editar">
                Editar
            </a>

            {{-- Botón ELIMINAR --}}
            <form action="{{ route('beneficiarios.destroy', $b->id) }}"
                  method="POST"
                  style="display:inline-block"
                  onsubmit="return confirm('¿Seguro que deseas eliminar este beneficiario?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-accion btn-eliminar">
                    Eliminar
                </button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" style="text-align:center; padding:20px;">
            Aún no hay beneficiarios registrados.
        </td>
    </tr>
@endforelse
</tbody>
                </table>
            </div>

        </div>
    </section>

    {{-- PANEL DERECHO --}}
    <section class="panel-right">
        <div class="hero">
            <img src="/img/beneficiarios-bg.jpg" alt="Imagen" class="hero-img">
            <div class="hero-overlay">
                <h2>Gestión y transparencia</h2>
                <p>Controla la asistencia, el tipo de apoyo y la información detallada del beneficiario del comedor.</p>
            </div>
        </div>
    </section>

</div>

</body>
</html>