<?php
session_start();

// Si ya inició sesión, lo enviaremos a su panel.
if (isset($_SESSION['usuario_id'])) {
    if ($_SESSION['rol'] === 'administrador') {
        header('Location: backend/admin/dashboard.php');
        exit;
    }

    if ($_SESSION['rol'] === 'repartidor') {
        header('Location: backend/repartidor/dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ruta Inteligente | Acceso</title>

    <link rel="stylesheet" href="frontend/css/style.css">
</head>

<body class="login-page">

    <main class="login-container">

        <section class="login-brand">
            <div class="brand-logo">RI</div>

            <h1>RUTA <span>INTELIGENTE</span></h1>

            <p class="brand-description">
                Plataforma inteligente de logística y distribución.
            </p>

            <div class="brand-decoration">
                <div class="decoration-circle circle-one"></div>
                <div class="decoration-circle circle-two"></div>
                <div class="decoration-line"></div>
                <span class="decoration-point point-a">A</span>
                <span class="decoration-point point-b">B</span>
                <span class="decoration-point point-c">C</span>
            </div>

            <div class="brand-footer">
                COBERTURA LOGÍSTICA NACIONAL
            </div>
        </section>

        <section class="login-form-section">

            <div class="login-heading">
                <span class="eyebrow">ACCESO AL SISTEMA</span>

                <h2>Bienvenido</h2>

                <p>
                    Ingresa tus credenciales para continuar.
                </p>
            </div>

            <form action="backend/api/login.php" method="POST">

                <div class="form-group">
                    <label for="usuario">Usuario o correo electrónico</label>

                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Ingresa tu usuario"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Iniciar sesión <span>→</span>
                </button>

            </form>

            <div class="login-security">
                <span class="security-dot"></span>
                Acceso exclusivo para personal autorizado
            </div>

            <p class="login-copy">
                © 2026 Ruta Inteligente. Todos los derechos reservados.
            </p>

        </section>

    </main>

</body>
</html>