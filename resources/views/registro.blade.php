<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registro de Usuario</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: url('https://i.gifer.com/7VE.gif') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
            backdrop-filter: brightness(0.85);
        }

        .contenedor {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.8s ease-in-out;
            border-top: 6px solid #5D3A1A;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #385723;
        }

        label {
            margin-top: 12px;
            font-weight: bold;
            color: #5D3A1A;
            display: block;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #2b6f3e;
            box-shadow: 0 0 5px rgba(43, 111, 62, 0.6);
        }

        button {
            width: 100%;
            background: #2b6f3e;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            margin-top: 20px;
            transition: 0.3s;
        }

        button:hover {
            background: #1f522e;
            transform: scale(1.03);
        }

        .mensaje-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.9em;
            animation: slideDown 0.5s ease;
        }

        .mensaje-exito {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.9em;
            animation: slideDown 0.5s ease;
        }

        p {
            margin-top: 10px;
            text-align: center;
        }

        a {
            color: #2b6f3e;
            font-weight: bold;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>BIENVENIDO A ALIDATA</h2>

        <!-- Mensajes de Laravel -->
        @if ($errors->any())
            <div class="mensaje-error">
                Por favor corrige los siguientes errores:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mensaje-exito">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('registro.store') }}">
            @csrf

            <label>Nombre</label>
            <input type="text" name="nombre_completo" placeholder="Nombre completo" value="{{ old('nombre_completo') }}" required>

            <label>Correo Electrónico</label>
            <input type="email" name="email" placeholder="Correo electrónico" value="{{ old('email') }}" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Contraseña" required>

            <label>Código de autorización</label>
            <input type="text" name="codigo_autorizacion" placeholder="Ingrese el código: 778456" maxlength="6" pattern="778456" title="El código debe ser exactamente 778456" required>

            <button type="submit">Registrarse</button></button>
        </form>

        <p><a href="/login">Ya tengo una cuenta</a></p>
    </div>
</body>
</html>