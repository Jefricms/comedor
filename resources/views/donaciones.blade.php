<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donaciones</title>
    <link rel="stylesheet" href="css/beneficiario.css">
</head>
<body class="donaciones">
<div class="container">

    <header class="navbar">
        <div class="logo">
            <span class="title">Ali Data</span>
        </div>

        <nav class="menu">
            <a href="/inicio">Inicio</a>
            <a href="{{ route('beneficiarios.index') }}">Beneficiarios</a>
            <a href="{{ route('donaciones.index') }}" class="active">Donaciones</a>
            <a href="/reportes">Reportes</a>
            <a href="/registrarse">Registro</a>
            <a href="/logout">Cerrar sesión</a>
        </nav>
    </header>

    <main class="main-content">
        <section class="panel-left">
            <h1 class="big-title">DONACIONES</h1>

            {{-- Mensaje de éxito --}}
            @if (session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errores --}}
            @if ($errors->any())
                <div class="alert error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORMULARIO NUEVA DONACIÓN --}}
            <section class="card form-card">
                <h2>Registrar donación</h2>

                <form action="{{ route('donaciones.store') }}" method="POST" class="form-donacion">
                    @csrf

                    <div class="form-row">
                        <label>Nombre del donante</label>
                        <input type="text" name="nombre_donante" required>
                    </div>

                    <div class="form-row">
                        <label>Monto (S/)</label>
                        <input type="number" step="0.01" name="monto" required>
                    </div>

                    <div class="form-row">
                        <label>Tipo de donación</label>
                        <input type="text" name="tipo_donacion" placeholder="Alimentos, dinero, insumos, etc." required>
                    </div>

                    <div class="form-row">
                        <label>Fecha</label>
                        <input type="date" name="fecha" required>
                    </div>

                    <div class="form-row">
                        <label>Observaciones</label>
                        <textarea name="observaciones" rows="3"></textarea>
                    </div>

                    <div class="form-row">
                        <button type="submit" class="btn-primary">
                            + Registrar donación
                        </button>
                    </div>
                </form>
            </section>

            {{-- TABLA DONACIONES --}}
            <section class="card table-card">
                <h2>Historial de donaciones</h2>
                <p class="subtitle">Mantén un registro claro y ordenado de todas las donaciones recibidas.</p>

                <div class="table-wrapper">
                    <table>
                        <thead>
                        <tr>
                            <th>Donante</th>
                            <th>Monto (S/)</th>
                            <th>Tipo</th>
                            <th>Fecha</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($donaciones as $d)
                            <tr>
                                <td>{{ $d->nombre_donante }}</td>
                                <td>{{ number_format($d->monto, 2) }}</td>
                                <td>{{ $d->tipo_donacion }}</td>
                                <td>{{ \Carbon\Carbon::parse($d->fecha)->format('d/m/Y') }}</td>
                                <td>{{ $d->observaciones }}</td>
                                <td class="acciones">
                                    <a href="{{ route('donaciones.edit', $d->id) }}" class="btn-small btn-edit">
                                        Editar
                                    </a>

                                    <form action="{{ route('donaciones.destroy', $d->id) }}"
                                          method="POST" class="inline-form"
                                          onsubmit="return confirm('¿Eliminar esta donación?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-small btn-delete">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Aún no se han registrado donaciones.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </section>
    </main>
</div>
</body>
</html>