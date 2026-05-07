<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../controllers/ClienteController.php';
require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../controllers/ProductoController.php';
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../controllers/CategoriaController.php';
require_once __DIR__ . '/../models/CategoriaModel.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';

$usuarioModel = new UsuarioModel();
$controller   = new UsuarioController();
$clienteModel = new ClienteModel();
$clienteCtrl  = new ClienteController();
$productoModel= new ProductoModel();
$productoCtrl = new ProductoController();
$categoriaModel = new CategoriaModel();
$categoriaCtrl = new CategoriaController();
$tokenCsrf    = asegurarTokenCsrf();

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'restaurar_usuario') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->restaurarUsuario($_POST['id_usuario'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'eliminar_definitivo_usuario') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->eliminarUsuarioDefinitivo($_POST['id_usuario'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'restaurar_cliente') {
        exigirSesionJson();
        exigirPostConCsrf();
        $clienteCtrl->restaurarCliente($_POST['id_cliente'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'eliminar_definitivo_cliente') {
        exigirSesionJson();
        exigirPostConCsrf();
        $clienteCtrl->eliminarClienteDefinitivo($_POST['id_cliente'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'restaurar_producto') {
        exigirSesionJson();
        exigirPostConCsrf();
        $productoCtrl->restaurarProducto($_POST['id_producto'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'eliminar_definitivo_producto') {
        exigirSesionJson();
        exigirPostConCsrf();
        $productoCtrl->eliminarProductoDefinitivo($_POST['id_producto'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'restaurar_categoria') {
        exigirSesionJson();
        exigirPostConCsrf();
        $categoriaCtrl->restaurarCategoria($_POST['id_categoria'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'eliminar_definitivo_categoria') {
        exigirSesionJson();
        exigirPostConCsrf();
        $categoriaCtrl->eliminarCategoriaDefinitiva($_POST['id_categoria'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'restaurar_perfil') {
        exigirSesionJson();
        exigirPostConCsrf();
        require_once __DIR__ . '/../controllers/PerfilController.php';
        $pCtrl = new PerfilController();
        $pCtrl->restaurar($_POST['id_perfil'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'eliminar_definitivo_perfil') {
        exigirSesionJson();
        exigirPostConCsrf();
        require_once __DIR__ . '/../controllers/PerfilController.php';
        $pCtrl = new PerfilController();
        $pCtrl->eliminarDefinitivo($_POST['id_perfil'] ?? 0);
        exit;
    }
}

$usuariosEliminados = $usuarioModel->obtenerEliminados();
$clientesEliminados = $clienteModel->obtenerEliminados();
$productosEliminados= $productoModel->obtenerEliminados();
$categoriasEliminadas = $categoriaModel->obtenerEliminados();
require_once __DIR__ . '/../models/PerfilModel.php';
$perfilModel = new PerfilModel();
$perfilesEliminados = $perfilModel->obtenerEliminados();
?>

<div class="content p-4 fade-in-section">
    <div class="container-fluid p-0">
        <div class="row mb-3">
            <div class="col-sm-6">
                <h4 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-trash-restore text-danger mr-2"></i>Registros Eliminados
                </h4>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Papelera de reciclaje – Soft Delete</p>
            </div>
        </div>

        <div class="alert alert-info shadow-sm" style="border-radius: 10px; border: none; border-left: 4px solid #17a2b8;">
            <i class="fas fa-info-circle mr-2"></i>
            Los registros eliminados se conservan aquí antes de su eliminación permanente.
            Puedes restaurarlos en cualquier momento o purgarlos del sistema definitivamente.
        </div>

        <div class="card soft-card mt-4">
            <div class="card-header bg-white p-0 border-bottom-0">
                <ul class="nav nav-tabs px-3 pt-3" role="tablist" style="border-bottom: 2px solid #f1f5f9;">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold" data-toggle="pill" href="#tab-usuarios" style="color: #4a5568; border: none; border-bottom: 3px solid transparent;">
                            <i class="fas fa-users mr-1"></i> Usuarios
                            <span class="badge badge-secondary ml-1"><?= count($usuariosEliminados) ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#tab-clientes" style="color: #4a5568; border: none; border-bottom: 3px solid transparent;">
                            <i class="fas fa-user-tie mr-1"></i> Clientes
                            <span class="badge badge-secondary ml-1"><?= count($clientesEliminados) ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#tab-productos" style="color: #4a5568; border: none; border-bottom: 3px solid transparent;">
                            <i class="fas fa-box-open mr-1"></i> Productos
                            <span class="badge badge-secondary ml-1"><?= count($productosEliminados) ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#tab-categorias" style="color: #4a5568; border: none; border-bottom: 3px solid transparent;">
                            <i class="fas fa-tags mr-1"></i> Categorías
                            <span class="badge badge-secondary ml-1"><?= count($categoriasEliminadas) ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#tab-perfiles" style="color: #4a5568; border: none; border-bottom: 3px solid transparent;">
                            <i class="fas fa-user-shield mr-1"></i> Roles
                            <span class="badge badge-secondary ml-1" id="badge-perfiles-eliminados">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#tab-otros" style="color: #4a5568; border: none; border-bottom: 3px solid transparent;">
                            <i class="fas fa-layer-group mr-1"></i> Otros Módulos
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="card-body">
                <div class="tab-content">
                    
                    <!-- TAB USUARIOS ELIMINADOS -->
                    <div class="tab-pane active" id="tab-usuarios">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless text-center" id="tabla-eliminados-usuarios" style="border-radius:8px;overflow:hidden;">
                                <thead class="bg-light text-muted text-uppercase" style="font-size:0.85rem;">
                                    <tr>
                                        <th class="py-3 text-left pl-3">Nombre Completo</th>
                                        <th class="py-3">Email</th>
                                        <th class="py-3">Rol / Cargo</th>
                                        <th class="py-3">Estado original</th>
                                        <th class="py-3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    <?php if (!empty($usuariosEliminados)): ?>
                                        <?php foreach ($usuariosEliminados as $u): ?>
                                            <tr style="border-bottom:1px solid #f1f5f9;">
                                                <td class="align-middle text-left pl-3">
                                                    <div class="d-flex align-items-center">
                                                        <div style="width:38px;height:38px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:700;margin-right:10px;flex-shrink:0;">
                                                            <?= strtoupper(substr($u['nombre'], 0, 1)) ?>
                                                        </div>
                                                        <div>
                                                            <div class="font-weight-bold text-dark" style="line-height:1.3; text-decoration: line-through; opacity: 0.7;">
                                                                <?= htmlspecialchars($u['nombre']) ?> <?= htmlspecialchars($u['apellidos'] ?? '') ?>
                                                            </div>
                                                            <small class="text-muted"><i class="fas fa-id-card mr-1"></i><?= htmlspecialchars($u['dni'] ?? 'S/N') ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle text-secondary"><?= htmlspecialchars($u['correo'] ?? '—') ?></td>
                                                <td class="align-middle">
                                                    <span class="badge badge-warning text-dark px-2 py-1" style="border-radius:6px;">
                                                        <?= htmlspecialchars($u['nombre_perfil'] ?? 'N/A') ?>
                                                    </span>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="badge badge-danger px-2 py-1" style="border-radius:6px;">
                                                        <i class="fas fa-trash-alt mr-1"></i> Eliminado
                                                    </span>
                                                </td>
                                                <td class="align-middle">
                                                    <button class="btn btn-sm btn-success shadow-sm mx-1 btn-restaurar-usr" style="border-radius:6px;" data-id="<?= $u['id_usuario'] ?>" data-nombre="<?= htmlspecialchars($u['nombre'],ENT_QUOTES) ?>">
                                                        <i class="fas fa-trash-restore mr-1"></i> Restaurar
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger shadow-sm mx-1 btn-eliminar-def-usr" style="border-radius:6px;" data-id="<?= $u['id_usuario'] ?>" data-nombre="<?= htmlspecialchars($u['nombre'],ENT_QUOTES) ?>">
                                                        <i class="fas fa-times"></i> Purgar
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-clipboard-check mb-2" style="font-size:2rem; color:#cbd5e1; display:block;"></i>No hay usuarios eliminados en la papelera.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB CLIENTES ELIMINADOS -->
                    <div class="tab-pane fade" id="tab-clientes">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless text-center" style="border-radius:8px;overflow:hidden;">
                                <thead class="bg-light text-muted text-uppercase" style="font-size:0.85rem;">
                                    <tr>
                                        <th class="py-3 text-left pl-3">Nombre / Razón Social</th>
                                        <th class="py-3">Contacto</th>
                                        <th class="py-3">Estado original</th>
                                        <th class="py-3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    <?php if (!empty($clientesEliminados)): ?>
                                        <?php foreach ($clientesEliminados as $c): ?>
                                            <tr style="border-bottom:1px solid #f1f5f9;">
                                                <td class="align-middle text-left pl-3">
                                                    <div class="d-flex align-items-center">
                                                        <div style="width:38px;height:38px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:700;margin-right:10px;flex-shrink:0;">
                                                            <i class="fas fa-user-tie"></i>
                                                        </div>
                                                        <div>
                                                            <div class="font-weight-bold text-dark" style="line-height:1.3; text-decoration: line-through; opacity: 0.7;">
                                                                <?= htmlspecialchars($c['nombre']) ?>
                                                            </div>
                                                            <small class="text-muted"><i class="fas fa-id-card mr-1"></i><?= htmlspecialchars($c['documento'] ?? 'S/N') ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle text-secondary">
                                                    <div><i class="fas fa-envelope mr-1 text-muted"></i><?= htmlspecialchars($c['correo'] ?: '—') ?></div>
                                                    <div><i class="fas fa-phone mr-1 text-muted"></i><?= htmlspecialchars($c['telefono'] ?: '—') ?></div>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="badge badge-danger px-2 py-1" style="border-radius:6px;">
                                                        <i class="fas fa-trash-alt mr-1"></i> Eliminado
                                                    </span>
                                                </td>
                                                <td class="align-middle">
                                                    <button class="btn btn-sm btn-success shadow-sm mx-1 btn-restaurar-cliente" style="border-radius:6px;" data-id="<?= $c['id'] ?>" data-nombre="<?= htmlspecialchars($c['nombre'],ENT_QUOTES) ?>">
                                                        <i class="fas fa-trash-restore mr-1"></i> Restaurar
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger shadow-sm mx-1 btn-eliminar-def-cliente" style="border-radius:6px;" data-id="<?= $c['id'] ?>" data-nombre="<?= htmlspecialchars($c['nombre'],ENT_QUOTES) ?>">
                                                        <i class="fas fa-times"></i> Purgar
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center py-5 text-muted"><i class="fas fa-clipboard-check mb-2" style="font-size:2rem; color:#cbd5e1; display:block;"></i>No hay clientes eliminados en la papelera.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB PRODUCTOS ELIMINADOS -->
                    <div class="tab-pane fade" id="tab-productos">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless text-center" id="tabla-eliminados-productos" style="border-radius:8px;overflow:hidden;">
                                <thead class="bg-light text-muted text-uppercase" style="font-size:0.85rem;">
                                    <tr>
                                        <th class="py-3 text-left pl-3">Producto</th>
                                        <th class="py-3">Categoría</th>
                                        <th class="py-3">Precio</th>
                                        <th class="py-3 text-right pr-3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($productosEliminados)): ?>
                                        <?php foreach($productosEliminados as $p): ?>
                                        <tr style="border-bottom: 1px solid #f8f9fa;">
                                            <td class="align-middle text-left pl-3 font-weight-bold text-dark">
                                                <div class="d-flex align-items-center">
                                                    <div style="width: 40px; height: 40px; border-radius: 8px; overflow: hidden; background: #f8f9fa; margin-right: 12px;">
                                                        <?php $imgSrc = !empty($p['imagen_url']) ? htmlspecialchars($p['imagen_url']) : 'assets/img/default_perfume.png'; ?>
                                                        <img src="<?= $imgSrc ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='assets/img/default_perfume.png'">
                                                    </div>
                                                    <div>
                                                        <?= htmlspecialchars($p['nombre']) ?>
                                                        <small class="d-block text-muted text-truncate" style="max-width:150px;"><?= htmlspecialchars($p['descripcion']) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge badge-light text-secondary px-2 py-1" style="border-radius:6px;border:1px solid #e2e8f0;">
                                                    <?= htmlspecialchars($p['categoria_nombre']) ?>
                                                </span>
                                            </td>
                                            <td class="align-middle font-weight-bold">S/ <?= number_format($p['precio'], 2) ?></td>
                                            <td class="align-middle text-right pr-3">
                                                <button class="btn btn-sm btn-success btn-restaurar-producto shadow-sm mr-1" data-id="<?= $p['id'] ?>" title="Restaurar" data-nombre="<?= htmlspecialchars($p['nombre'],ENT_QUOTES) ?>">
                                                    <i class="fas fa-trash-restore"></i> Restaurar
                                                </button>
                                                <button class="btn btn-sm btn-danger btn-eliminar-def-producto shadow-sm" data-id="<?= $p['id'] ?>" title="Eliminar Definitivamente" data-nombre="<?= htmlspecialchars($p['nombre'],ENT_QUOTES) ?>">
                                                    <i class="fas fa-times"></i> Purgar
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">No hay productos en la papelera.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB CATEGORIAS ELIMINADAS -->
                    <div class="tab-pane fade" id="tab-categorias">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless text-center" id="tabla-eliminados-categorias" style="border-radius:8px;overflow:hidden;">
                                <thead class="bg-light text-muted text-uppercase" style="font-size:0.85rem;">
                                    <tr>
                                        <th class="py-3 text-left pl-3">Nombre</th>
                                        <th class="py-3">Descripción</th>
                                        <th class="py-3 text-right pr-3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($categoriasEliminadas)): ?>
                                        <?php foreach($categoriasEliminadas as $c): ?>
                                        <tr style="border-bottom: 1px solid #f8f9fa;">
                                            <td class="align-middle text-left pl-3 font-weight-bold text-dark">
                                                <i class="fas fa-tag text-muted mr-2"></i><?= htmlspecialchars($c['nombre']) ?>
                                            </td>
                                            <td class="align-middle">
                                                <?= htmlspecialchars($c['descripcion']) ?>
                                            </td>
                                            <td class="align-middle text-right pr-3">
                                                <button class="btn btn-sm btn-success btn-restaurar-categoria shadow-sm mr-1" data-id="<?= $c['id'] ?>" title="Restaurar" data-nombre="<?= htmlspecialchars($c['nombre'],ENT_QUOTES) ?>">
                                                    <i class="fas fa-trash-restore"></i> Restaurar
                                                </button>
                                                <button class="btn btn-sm btn-danger btn-eliminar-def-categoria shadow-sm" data-id="<?= $c['id'] ?>" title="Eliminar Definitivamente" data-nombre="<?= htmlspecialchars($c['nombre'],ENT_QUOTES) ?>">
                                                    <i class="fas fa-times"></i> Purgar
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-5 text-muted">No hay categorías en la papelera.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB PERFILES ELIMINADOS -->
                    <div class="tab-pane fade" id="tab-perfiles">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless text-center" style="border-radius:8px;overflow:hidden;">
                                <thead class="bg-light text-muted text-uppercase" style="font-size:0.85rem;">
                                    <tr>
                                        <th class="py-3 text-left pl-3">Nombre del Rol</th>
                                        <th class="py-3">Descripción</th>
                                        <th class="py-3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($perfilesEliminados)): ?>
                                        <?php foreach($perfilesEliminados as $per): ?>
                                        <tr style="border-bottom: 1px solid #f8f9fa;">
                                            <td class="align-middle text-left pl-3 font-weight-bold text-dark">
                                                <?= htmlspecialchars($per['nombre_perfil']) ?>
                                            </td>
                                            <td class="align-middle text-muted">
                                                <?= htmlspecialchars($per['descripcion'] ?: 'Sin descripción') ?>
                                            </td>
                                            <td class="align-middle">
                                                <button class="btn btn-sm btn-success btn-restaurar-perfil shadow-sm mr-1" data-id="<?= $per['id_perfil'] ?>" data-nombre="<?= htmlspecialchars($per['nombre_perfil'], ENT_QUOTES) ?>">
                                                    <i class="fas fa-trash-restore mr-1"></i> Restaurar
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger shadow-sm btn-eliminar-def-perfil" data-id="<?= $per['id_perfil'] ?>" data-nombre="<?= htmlspecialchars($per['nombre_perfil'], ENT_QUOTES) ?>">
                                                    <i class="fas fa-times"></i> Purgar
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="3" class="text-center py-5 text-muted">No hay roles en la papelera.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB OTROS MÓDULOS -->
                    <div class="tab-pane fade" id="tab-otros">
                        <div class="text-center py-5">
                            <i class="fas fa-tools mb-3" style="font-size: 3rem; color: #cbd5e1;"></i>
                            <h5 class="text-muted">Próximamente</h5>
                            <p class="text-muted mb-0">La papelera para facturas estará disponible en futuras actualizaciones.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        
        <form id="form-eliminados-csrf" style="display:none;">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">
        </form>

    </div>
</div>

<style>
/* Estilo dinámico para los tabs activos */
.nav-tabs .nav-link.active {
    border-bottom: 3px solid #4f46e5 !important;
    color: #4f46e5 !important;
    background-color: transparent !important;
}
</style>

<script>
if (!window.eliminadosJsLoaded) {
    window.eliminadosJsLoaded = true;

    // Restaurar usuario
    $(document).off("click", ".btn-restaurar-usr").on("click", ".btn-restaurar-usr", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '¿Restaurar registro?',
            html: `<strong>${nombre}</strong> volverá a estar disponible y activo en el sistema.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash-restore"></i> Sí, restaurar',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=restaurar_usuario", { id_usuario: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "success", title: "¡Restaurado exitosamente!", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados"); // Recargar vista
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo restaurar." });
                    }
                });
            }
        });
    });

    // Purgar usuario (Eliminar definitivamente)
    $(document).off("click", ".btn-eliminar-def-usr").on("click", ".btn-eliminar-def-usr", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '⚠️ Eliminar definitivamente',
            html: `<strong>${nombre}</strong><br><span class="text-danger mt-2 d-block">Esta acción es IRREVERSIBLE. Se borrarán todos los datos asociados.</span>`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Eliminar para siempre',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=eliminar_definitivo_usuario", { id_usuario: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "info", title: "Registro eliminado definitivamente.", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados"); // Recargar vista
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo eliminar." });
                    }
                });
            }
        });
    });

    // Restaurar cliente
    $(document).off("click", ".btn-restaurar-cliente").on("click", ".btn-restaurar-cliente", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '¿Restaurar cliente?',
            html: `<strong>${nombre}</strong> volverá a estar disponible y activo en el sistema.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash-restore"></i> Sí, restaurar',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=restaurar_cliente", { id_cliente: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "success", title: "¡Restaurado exitosamente!", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados"); // Recargar vista
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo restaurar." });
                    }
                });
            }
        });
    });

    // Purgar cliente
    $(document).off("click", ".btn-eliminar-def-cliente").on("click", ".btn-eliminar-def-cliente", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '⚠️ Eliminar definitivamente',
            html: `<strong>${nombre}</strong><br><span class="text-danger mt-2 d-block">Esta acción es IRREVERSIBLE. Se borrarán todos los datos asociados.</span>`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Eliminar para siempre',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=eliminar_definitivo_cliente", { id_cliente: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "info", title: "Cliente eliminado definitivamente.", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados"); // Recargar vista
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo eliminar." });
                    }
                });
            }
        });
    });

    // ==========================================
    // LÓGICA PRODUCTOS
    // ==========================================
    $(document).off("click", ".btn-restaurar-producto").on("click", ".btn-restaurar-producto", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '¿Restaurar producto?',
            html: `¿Volver a habilitar <strong>${nombre}</strong> en el catálogo?`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#43a047',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, restaurar',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=restaurar_producto", { id_producto: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "success", title: "¡Restaurado exitosamente!", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados");
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo restaurar." });
                    }
                });
            }
        });
    });

    $(document).off("click", ".btn-eliminar-def-producto").on("click", ".btn-eliminar-def-producto", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '⚠️ Eliminar definitivamente',
            html: `<strong>${nombre}</strong><br><span class="text-danger mt-2 d-block">Esta acción es IRREVERSIBLE. Se borrarán todos los datos asociados.</span>`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Eliminar para siempre',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=eliminar_definitivo_producto", { id_producto: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "info", title: "Producto eliminado definitivamente.", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados");
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo eliminar." });
                    }
                });
            }
        });
    });

    // ==========================================
    // LÓGICA CATEGORÍAS
    // ==========================================
    $(document).off("click", ".btn-restaurar-categoria").on("click", ".btn-restaurar-categoria", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '¿Restaurar categoría?',
            html: `¿Volver a habilitar <strong>${nombre}</strong>?`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#43a047',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, restaurar',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=restaurar_categoria", { id_categoria: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "success", title: "¡Restaurada exitosamente!", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados");
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo restaurar." });
                    }
                });
            }
        });
    });

    $(document).off("click", ".btn-eliminar-def-categoria").on("click", ".btn-eliminar-def-categoria", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '⚠️ Eliminar definitivamente',
            html: `<strong>${nombre}</strong><br><span class="text-danger mt-2 d-block">Esta acción es IRREVERSIBLE.</span>`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Eliminar para siempre',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=eliminar_definitivo_categoria", { id_categoria: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "info", title: "Categoría eliminada definitivamente.", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados");
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo eliminar." });
                    }
                });
            }
        });
    });
    // Restaurar perfil
    $(document).off("click", ".btn-restaurar-perfil").on("click", ".btn-restaurar-perfil", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '¿Restaurar rol?',
            html: `<strong>${nombre}</strong> volverá a estar disponible.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, restaurar',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=restaurar_perfil", { id_perfil: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "success", title: "¡Rol restaurado!", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados");
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo restaurar el rol." });
                    }
                });
            }
        });
    });

    // Purgar perfil
    $(document).off("click", ".btn-eliminar-def-perfil").on("click", ".btn-eliminar-def-perfil", function () {
        const id = $(this).data("id");
        const nombre = $(this).data("nombre");
        const csrf = document.querySelector("#form-eliminados-csrf [name='_csrf']")?.value || "";

        Swal.fire({
            title: '⚠️ Eliminar DEFINITIVAMENTE',
            html: `¿Eliminar para siempre el rol <strong>${nombre}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Sí, purgar',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (r.isConfirmed) {
                $.post("views/eliminados.php?action=eliminar_definitivo_perfil", { id_perfil: id, _csrf: csrf }, function(resp) {
                    if (resp.trim() === "OK") {
                        Swal.fire({ toast: true, position: "top-end", icon: "info", title: "Rol eliminado definitivamente.", showConfirmButton: false, timer: 2500 });
                        AbrirPagina("eliminados");
                    } else {
                        Swal.fire({ icon: "error", title: "Error", text: "No se pudo eliminar el rol." });
                    }
                });
            }
        });
    });

    // Actualizar badge
    document.getElementById("badge-perfiles-eliminados").innerText = "<?= count($perfilesEliminados) ?>";
}
</script>
