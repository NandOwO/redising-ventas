<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /views/login.php");
    exit();
}

if (empty($_SESSION['token_csrf'])) {
    $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
}

// Cargar opciones de menú para determinar la página de inicio
require_once "models/OpcionModel.php";
$opcionModel = new OpcionModel();
$idPerfil = $_SESSION['id_perfil'] ?? 0;
$opciones_menu = [];
if ($idPerfil > 0) {
    $opciones_menu = $opcionModel->obtenerOpcionesPorPerfil($idPerfil);
}


if (isset($_GET['action'])) {

    $page = $_GET['page'] ?? '';

    switch ($page) {

        case 'clientes':
            include "views/clientes.php";
            exit;

        case 'productos':
            include "views/productos.php";
            exit;

        case 'usuarios':
            include "views/usuarios.php";
            exit;

        case 'categorias':
            include "views/categorias.php";
            exit;

        case 'ventas':
            include "views/ventas.php";
            exit;

        case 'perfiles':
            include "views/perfiles.php";
            exit;
        
        case 'proveedores':
            include "views/proveedores.php";
            exit;

        case 'inventario':
            include "views/inventario.php";
            exit;

        case 'reportes':
            include "views/reportes.php";
            exit;
    }
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Sistema Ventas - JBM</title>

    <link rel="stylesheet" href="assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/adminlte/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
    <style>
        /* Animación suave para cambio de vistas AJAX */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-view {
            animation: fadeSlideUp 0.4s ease-out forwards;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
        }
    </script>

    <div class="wrapper">

        <?php include 'views/partials/navbar.php'; ?>

        <?php include 'views/partials/sidebar.php'; ?>
        <div class="content-wrapper">

            <section class="content" id="divPrincipal">
                <?php 
                    $pageDefault = 'dashboard';
                    $encontrado = false;
                    foreach($opciones_menu as $op) {
                        if(trim($op['ruta']) === 'dashboard') {
                            $encontrado = true;
                            break;
                        }
                    }
                    if(!$encontrado && !empty($opciones_menu)) {
                        $pageDefault = trim($opciones_menu[0]['ruta']);
                    }
                    include "views/$pageDefault.php"; 
                ?>
            </section>

        </div>

        <?php include 'views/partials/footer.php'; ?>

    </div>

    <script src="assets/adminlte/plugins/jquery/jquery.min.js"></script>
    <script src="assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/adminlte/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    

    <script>
    const TOKEN_CSRF = "<?= htmlspecialchars($_SESSION['token_csrf'], ENT_QUOTES, 'UTF-8') ?>";

    $.ajaxSetup({
        headers: {
            "X-CSRF-Token": TOKEN_CSRF,
            "X-Requested-With": "XMLHttpRequest"
        }
    });

    (function() {
        const fetchOriginal = window.fetch;
        window.fetch = function(recurso, configuracion = {}) {
            const metodo = ((configuracion.method || "GET") + "").toUpperCase();
            configuracion.headers = configuracion.headers || {};

            if (metodo !== "GET" && metodo !== "HEAD") {
                if (configuracion.headers instanceof Headers) {
                    configuracion.headers.set("X-CSRF-Token", TOKEN_CSRF);
                    configuracion.headers.set("X-Requested-With", "XMLHttpRequest");
                } else {
                    configuracion.headers["X-CSRF-Token"] = TOKEN_CSRF;
                    configuracion.headers["X-Requested-With"] = "XMLHttpRequest";
                }
            }

            return fetchOriginal(recurso, configuracion);
        };
    })();

    function AbrirPagina(vista) {

        $.ajax({
            url: "views/" + vista + ".php?_=" + new Date().getTime(),
            method: "GET",
            success: function(respuesta) {
                const contenedor = $("#divPrincipal");
                
                // Reiniciar animación
                contenedor.removeClass("fade-in-view");
                void contenedor[0].offsetWidth; // Forzar reflow

                // Limpiar modales huérfanos en body (y backdrops) antes de inyectar nueva vista
                $("body > .modal, body > .modal-backdrop").remove();
                $("body").removeClass("modal-open");
                $("body").css("padding-right", "");

                contenedor.html(respuesta);
                contenedor.addClass("fade-in-view");
                
                // Remover clase tras la animación para no romper position:fixed de los modales
                setTimeout(() => {
                    contenedor.removeClass("fade-in-view");
                }, 400);

                
                $("script[data-module]").remove();

                let modulo = null;

                if (vista === "clientes") modulo = "clientes.js";
                if (vista === "productos") modulo = "productos.js";
                if (vista === "perfiles") modulo = "perfiles.js";
                if (vista === "usuarios") modulo = "usuarios.js";
                if (vista === "categorias") modulo = "categorias.js";
                if (vista === "ventas") modulo = "ventas.js";
                if (vista === "proveedores") modulo = "proveedores.js";
                if (vista === "inventario") modulo = "inventario.js";
                if (vista === "reportes") modulo = "reportes.js";
                

                
                if (modulo) {
                    let s = document.createElement("script");
                    s.src = "assets/js/" + modulo + "?v=" + new Date().getTime();
                    s.setAttribute("data-module", modulo);
                    document.body.appendChild(s);
                }

                
                history.replaceState(null, "", "admin.php");
            },
            error: function() {
                $("#divPrincipal").html(
                    "<p class='text-danger p-3'>Error al cargar la vista " + vista + "</p>"
                );
            }
        });
    }

    // --- Sistema de Inactividad (10 minutos) ---
    (function() {
        let warningTime = 6 * 60 * 1000; // 6 minutos: muestra alerta
        let logoutTime = 10 * 60 * 1000; // 10 minutos: cierra sesión
        let warningTimer;
        let logoutTimer;
        let isWarningOpen = false;

        function resetTimer() {
            if (isWarningOpen) return; // Evitar que el mouse reinicie los timers por debajo mientras la alerta está visible
            
            clearTimeout(warningTimer);
            clearTimeout(logoutTimer);
            
            warningTimer = setTimeout(showWarning, warningTime);
            logoutTimer = setTimeout(logout, logoutTime);
        }

        function showWarning() {
            isWarningOpen = true;
            Swal.fire({
                title: 'Inactividad detectada',
                text: 'Tu sesión se cerrará en 4 minutos si no confirmas tu presencia.',
                icon: 'warning',
                timer: 4 * 60 * 1000,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonText: 'Mantener sesión activa',
                allowOutsideClick: false
            }).then((result) => {
                isWarningOpen = false;
                if (result.isConfirmed) {
                    resetTimer();
                }
            });
        }

        function logout() {
            window.location.href = '/controllers/LogoutController.php?timeout=1';
        }

        // Detectar actividad
        window.onload = resetTimer;
        document.onmousemove = resetTimer;
        document.onkeypress = resetTimer;
        document.onclick = resetTimer;
        document.onscroll = resetTimer;
    })();
    </script>

</body>

</html>
