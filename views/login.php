<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$flash_error   = $_SESSION['flash_error']   ?? null;
$flash_success = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
$remember_user = $_COOKIE['remember_user'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Beauty Pacific - Sistema Interno</title>
    <!-- FontAwesome para íconos -->
    <link rel="stylesheet" href="/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <!-- SweetAlert2 para alertas -->
    <link rel="stylesheet" href="/assets/adminlte/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        /* CSS para el diseño Glassmorphism corporativo */
        html {
            height: 100%;
        }
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: url('/assets/imagenes/imagenLogin.png') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            transition: background 0.3s ease;
        }

        .glass-container {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            /* Efecto Cristal más fuerte */
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            text-align: center;
            box-sizing: border-box;
            z-index: 1;
        }

        .login-logo {
            margin-bottom: 30px;
        }
        
        .login-logo h1 {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .login-logo span {
            display: block;
            font-size: 14px;
            font-weight: 400;
            color: #555;
            margin-top: 5px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
            text-align: left;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-control {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.6);
            font-size: 15px;
            color: #333;
            outline: none;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .input-control:focus {
            background: rgba(255, 255, 255, 0.9);
            border-color: #a1c4fd;
            box-shadow: 0 0 0 4px rgba(161, 196, 253, 0.3);
        }

        .input-icon {
            position: absolute;
            top: 42px;
            left: 16px;
            color: #718096;
            font-size: 16px;
        }

        .toggle-password {
            position: absolute;
            top: 42px;
            right: 16px;
            color: #718096;
            font-size: 16px;
            cursor: pointer;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #2d3748;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s, transform 0.1s;
            box-shadow: 0 4px 10px rgba(44, 62, 80, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-login:hover {
            background: #1a252f;
        }
        
        .btn-login:active {
            transform: scale(0.98);
        }

        .btn-login i {
            margin-right: 8px;
        }
        
        .loading-spinner {
            display: none;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        /* Ocultar el botón submit y mostrar loading */
        .is-loading .btn-text { display: none; }
        .is-loading .loading-spinner { display: inline-block; }

        /* --- Dark Mode --- */
        body.dark-mode {
            background: linear-gradient(rgba(16, 16, 24, 0.7), rgba(16, 16, 24, 0.7)), url('/assets/imagenes/imagenLogin.png') no-repeat center center fixed !important;
            background-size: cover !important;
        }
        
        body.dark-mode .glass-container {
            background: rgba(16, 16, 24, 0.4);
            border-color: rgba(255, 255, 255, 0.1);
            color: #e0e0e0;
        }
        body.dark-mode .login-logo h1 { color: #f5f5f5; }
        body.dark-mode .login-logo span { color: #aaa; }
        body.dark-mode .input-group label { color: #ccc; }
        body.dark-mode .input-control {
            background: rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
            color: #fff;
        }
        body.dark-mode .input-control:focus {
            background: rgba(0, 0, 0, 0.5);
            border-color: #e94560;
            box-shadow: 0 0 0 4px rgba(233, 69, 96, 0.3);
        }
        body.dark-mode .btn-login { background: #e94560; }
        body.dark-mode .btn-login:hover { background: #d63d56; }
        body.dark-mode .input-icon, body.dark-mode .toggle-password { color: #aaa; }
        body.dark-mode .checkbox-label { color: #ccc !important; }
        
        .top-controls {
            position: absolute;
            top: 40px;
            right: 40px;
            display: flex;
            gap: 15px;
            align-items: center;
            z-index: 10;
        }
        .reloj-login {
            background: rgba(255,255,255,0.4);
            backdrop-filter: blur(10px);
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 600;
            color: #2c3e50;
            border: 1px solid rgba(255,255,255,0.4);
        }
        .theme-toggle-btn {
            background: rgba(255,255,255,0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            color: #2c3e50;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        body.dark-mode .reloj-login, body.dark-mode .theme-toggle-btn {
            background: rgba(0, 0, 0, 0.3);
            color: #e0e0e0;
            border-color: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

    <!-- Controles superiores -->
    <div class="top-controls">
        <div id="relojLogin" class="reloj-login">--/--/---- --:--:--</div>
        <button id="themeToggle" class="theme-toggle-btn" title="Cambiar tema">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <div class="glass-container">
        <div class="login-logo">
            <h1>Beauty Pacific</h1>
            <span>Sistema Interno de Ventas</span>
        </div>

        <form action="../controllers/LoginController.php" method="POST" id="loginForm">
            <div class="input-group">
                <label>Usuario</label>
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="usuario" class="input-control" placeholder="Ingrese su usuario" value="<?= htmlspecialchars($remember_user, ENT_QUOTES, 'UTF-8') ?>" required <?= empty($remember_user) ? 'autofocus' : '' ?>>
            </div>
            
            <div class="input-group">
                <label>Contraseña</label>
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="clave" id="passwordField" class="input-control" placeholder="Ingrese su contraseña" required <?= !empty($remember_user) ? 'autofocus' : '' ?>>
                <i class="fas fa-eye toggle-password" id="togglePasswordBtn" title="Mostrar/Ocultar contraseña"></i>
            </div>

            <div style="text-align: left; margin-bottom: 25px;">
                <label class="checkbox-label" style="display: flex; align-items: center; cursor: pointer; color: #4a5568; font-size: 14px; font-weight: 600;">
                    <input type="checkbox" name="recordarme" style="margin-right: 8px; width: 16px; height: 16px;" <?= !empty($remember_user) ? 'checked' : '' ?>>
                    Recordar mi usuario
                </label>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <i class="fas fa-sign-in-alt btn-text"></i>
                <span class="btn-text">Ingresar al Sistema</span>
                <i class="fas fa-spinner loading-spinner"></i>
            </button>
        </form>
    </div>

    <!-- Scripts requeridos (jQuery, SweetAlert2) -->
    <script src="/assets/adminlte/plugins/jquery/jquery.min.js"></script>
    <script src="/assets/adminlte/plugins/sweetalert2/sweetalert2.min.js"></script>

    <script>
        // Toggle de la contraseña
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const passwordField = document.getElementById('passwordField');

        togglePasswordBtn.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Efecto Loading en el botón
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        
        loginForm.addEventListener('submit', function() {
            loginBtn.classList.add('is-loading');
            loginBtn.style.pointerEvents = 'none';
        });

        // Reloj
        function actualizarReloj() {
            const ahora = new Date();
            const fecha = ahora.toLocaleDateString('es-PE', { year: 'numeric', month: '2-digit', day: '2-digit' });
            const hora = ahora.toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('relojLogin').textContent = `${fecha} ${hora}`;
        }
        setInterval(actualizarReloj, 1000);
        actualizarReloj();

        // Modo Oscuro persistente
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle.querySelector('i');
        
        function setTheme(isDark) {
            if (isDark) {
                document.body.classList.add('dark-mode');
                themeIcon.classList.replace('fa-moon', 'fa-sun');
                localStorage.setItem('theme', 'dark');
            } else {
                document.body.classList.remove('dark-mode');
                themeIcon.classList.replace('fa-sun', 'fa-moon');
                localStorage.setItem('theme', 'light');
            }
        }

        if (localStorage.getItem('theme') === 'dark') {
            setTheme(true);
        }

        themeToggle.addEventListener('click', () => {
            setTheme(!document.body.classList.contains('dark-mode'));
        });
    </script>

    <?php if (isset($_GET['error']) && $_GET['error'] == 1 && empty($flash_error)): ?>
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Ocurrió un problema al procesar su solicitud.',
        confirmButtonText: 'Entendido',
        confirmButtonColor: '#2c3e50',
        allowOutsideClick: true
    });
    </script>
    <?php endif; ?>

    <?php if ($flash_error): ?>
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Aviso',
        text: '<?= htmlspecialchars($flash_error, ENT_QUOTES, "UTF-8") ?>',
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#2c3e50',
        allowOutsideClick: true
    });
    </script>
    <?php endif; ?>

    <?php if ($flash_success): ?>
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Sesión cerrada',
        text: '<?= htmlspecialchars($flash_success, ENT_QUOTES, "UTF-8") ?>',
        confirmButtonText: 'OK',
        confirmButtonColor: '#2c3e50',
        allowOutsideClick: true
    });
    </script>
    <?php endif; ?>
</body>
</html>