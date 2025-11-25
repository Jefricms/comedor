<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="css/styles-login.css">
    <link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&family=Nunito:wght@400;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="card" role="main" aria-label="Pantalla de inicio de sesión">
        <div class="top">
            <div class="avatar-wrap">
                <img src="https://images.unsplash.com/photo-1524758631624-e2822e304c36?q=80&w=800&auto=format&fit=crop"
                    alt="imagen ejemplo">
            </div>
            <h1 class="title">ALIDATA</h1>
        </div>

        <div class="form-area">
            <form id="login-form" autocomplete="on">
                <div style="position:relative">
                    <input id="usuario" class="input-pill" placeholder="Usuario" required>
                    <span class="icon-right" aria-hidden="true">
                        <!-- usuario icon -->
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                </div>

                <div style="position:relative">
                    <input id="clave" type="password" class="input-pill" placeholder="Contraseña" required>
                    <span class="icon-right" aria-hidden="true">
                        <!-- candado icon -->
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                </div>

                <button type="submit" class="btn">Iniciar sesión</button>

                <div class="links">
                    <a href="#">¿Olvidaste tu contraseña?</a>
                    <a href="#" id="register-link">Registrar</a>
                </div>

                <div class="socials" aria-hidden="true">
                    <!-- iconos sociales de ejemplo -->
                    <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Facebook_Logo_%282019%29.png"
                        alt="facebook">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Instagram_logo_2016.svg"
                        alt="instagram" style="background:white;padding:4px;">
                </div>

                <div style="text-align:center; margin-top:15px; color:#666; font-size:12px">
                    Usuario: admin | Clave: 1234
                </div>
            </form>
        </div>
    </div>

    <script src="js/script-login.js"></script>
</body>

</html>