<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../models/OpcionModel.php';

$idPerfil = $_SESSION['id_perfil'] ?? 0; 
$opciones_menu = [];

if ($idPerfil > 0) {
    $opcionModel = new OpcionModel();
    $opciones_menu = $opcionModel->obtenerOpcionesPorPerfil($idPerfil); 
}
?>



<aside id="sidebar" class="main-sidebar sidebar-light-danger elevation-4">

    <div>
        <a href="javascript:void(0)" onclick="AbrirPagina('dashboard')" class="brand-link text-center">

            <span class="brand-text text-center font-weight-dark">
                <strong>Sistema Ventas</strong>

            </span>

        </a>


    </div>


    <div class="sidebar">


        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                <?php foreach ($opciones_menu as $opcion): ?>
                <?php
                        $page = trim($opcion['ruta']);  
                        $icono = htmlspecialchars($opcion['icono']);
                        $nombre = htmlspecialchars($opcion['nombre']);
                    ?>

                <li class="nav-item">
                    <a id="menu-dashboard" href="javascript:void(0)"
                        onclick="AbrirPagina('<?= $page ?>'); marcarActivo(this);" class="nav-link">
                        <i class="nav-icon <?= $icono ?>"></i>
                        <p><?= $nombre ?></p>
                    </a>
                </li>

                <?php endforeach; ?>

                <?php if ($idPerfil == 1): // Solo para Administrador ?>
                <li class="nav-item mt-3 pt-3" style="border-top: 1px solid rgba(0,0,0,0.05);">
                    <a href="javascript:void(0)"
                        onclick="AbrirPagina('eliminados'); marcarActivo(this);" class="nav-link text-danger font-weight-bold">
                        <i class="nav-icon fas fa-trash-restore"></i>
                        <p>Papelera (Soft Delete)</p>
                    </a>
                </li>
                <?php endif; ?>

            </ul>
        </nav>


    </div>


</aside>



<script>
function marcarActivo(link) {

    document.querySelectorAll('#sidebar .nav-link').forEach(a => {
        a.classList.remove('active');
    });

    link.classList.add('active');
}

document.addEventListener("DOMContentLoaded", function() {
    // Buscar el primer enlace de menú disponible para marcarlo como activo inicialmente
    const firstLink = document.querySelector("#sidebar .nav-link:not(.text-danger)");
    if (firstLink) firstLink.classList.add("active");
});
</script>

