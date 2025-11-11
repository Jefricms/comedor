<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Registrarse - ALIDATA</title>
    <link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles-registrarse.css">
</head>
<body>
    <div class="page-wrap">
        <header class="page-title">BIENVENIDO A&nbsp;&nbsp;ALIDATA</header>

        <main class="card">
            <div class="form-area">
                <form id="register-form" enctype="multipart/form-data" autocomplete="on">
                    <label class="field-label">Nombre</label>
                    <input name="nombre" type="text" class="input-pill" placeholder="Nombre completo" required>

                    <label class="field-label">Correo Electronico</label>
                    <input name="email" type="email" class="input-pill" placeholder="Correo electrónico" required>

                    <label class="field-label">Contraseña</label>
                    <input name="password" type="password" class="input-pill" placeholder="Contraseña" required>

                    <label class="field-label">Codigo de autorizacion</label>
                    <input name="codigo" type="text" class="input-pill" placeholder="Codigo de autorizacion" required>

                    <button type="submit" class="btn">Registrarse</button>
                </form>
            </div>
        </main>

        <!-- preview circular image en la esquina inferior izquierda; click para cambiar -->
        <input id="photo-input" type="file" accept="image/*" style="display:none">
        <img id="photo-preview" class="photo-preview" alt="preview foto">

    </div>

    <script src="js/script-registrarse.js"></script>
</body>
</html>
