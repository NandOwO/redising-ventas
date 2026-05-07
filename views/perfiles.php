<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../controllers/PerfilController.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';
require_once __DIR__ . '/../models/OpcionModel.php';

$controller = new PerfilController();
$opcionModel = new OpcionModel();
$tokenCsrf = asegurarTokenCsrf();
$idPerfil = $_SESSION['id_perfil'] ?? 0;

// Ajax Handlers (se mantienen iguales para soportar la lógica)
if (isset($_GET['action']) && $_GET['action'] === 'obtener') {
    exigirSesionJson();
    $controller->obtenerPerfil((int)$_GET['id']);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'guardar_perfil') {
    exigirSesionJson();
    exigirPostConCsrf();
    $controller->guardarPerfil($_POST);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'obtener_permisos') {
    exigirSesionJson();
    $controller->obtenerPermisosPerfil((int)$_GET['id']);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'activar') {
    exigirSesionJson();
    exigirPostConCsrf();
    $controller->activar($_POST['id'] ?? 0);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'anular') {
    exigirSesionJson();
    exigirPostConCsrf();
    $controller->anular($_POST['id'] ?? 0);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'eliminar') {
    exigirSesionJson();
    exigirPostConCsrf();
    $controller->eliminar($_POST['id'] ?? 0);
    exit;
}

$perfiles = $controller->listarPerfilesAdmin();
$todasLasOpciones = $opcionModel->obtenerTodas();
?>

<div class="content p-4 fade-in-section">
    <div class="row">
        <!-- COLUMNA IZQUIERDA: LISTA DE ROLES -->
        <div class="col-md-5 mb-4">
            <div class="card soft-card h-100">
                <div class="card-header bg-white border-0 pt-4 pb-2">
                    <h4 class="font-weight-bold text-dark mb-0">
                        <i class="fas fa-list text-primary mr-2"></i> Roles del Sistema
                    </h4>
                </div>
                <div class="card-body">
                    
                    <?php if (isset($_SESSION['alerta_perfil'])): ?>
                        <?php if ($_SESSION['alerta_perfil'] === 'perfil_admin_no_delete'): ?>
                        <div class="alert alert-danger" style="border-radius: 10px;">No se puede eliminar el perfil ADMINISTRADOR.</div>
                        <?php elseif ($_SESSION['alerta_perfil'] === 'perfil_admin_no_desactivar'): ?>
                        <div class="alert alert-danger" style="border-radius: 10px;">No se puede desactivar el perfil ADMINISTRADOR.</div>
                        <?php endif; unset($_SESSION['alerta_perfil']); ?>
                    <?php endif; ?>

                    <?php if ($idPerfil == 1): ?>
                    <button class="btn btn-primary btn-block mb-4 shadow-sm py-2" style="border-radius: 8px; font-weight: 600;" onclick="prepararNuevoPerfil()">
                        <i class="fas fa-plus mr-1"></i> Crear Nuevo Rol
                    </button>
                    <?php endif; ?>

                    <div class="input-group shadow-sm mb-3" style="border-radius: 8px; overflow: hidden;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" id="buscarPerfil" class="form-control border-0" placeholder="Buscar rol..." style="box-shadow: none;">
                    </div>
                    
                    <div class="list-group rounded-lg shadow-sm border-0" id="lista-perfiles">
                        <?php if (empty($perfiles)): ?>
                            <div class="list-group-item text-center text-muted border-0">No hay roles registrados.</div>
                        <?php else: ?>
                            <?php foreach ($perfiles as $p): ?>
                                <?php
                                    $id = $p['id_perfil'];
                                    $nombre = htmlspecialchars($p['nombre_perfil']);
                                    $estado = intval($p['estado']);
                                    $bordeColor = ($estado == 1) ? '#4caf50' : (($estado == 0) ? '#f44336' : '#9e9e9e');
                                ?>
                                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 mb-1 perfil-item" 
                                     style="cursor: pointer; border-left: 4px solid <?= $bordeColor ?> !important; border-radius: 8px;" 
                                     onclick="cargarPerfil(<?= $id ?>, '<?= addslashes($nombre) ?>')">
                                     
                                    <div>
                                        <h6 class="mb-0 font-weight-bold text-dark"><?= $nombre ?></h6>
                                        <small class="text-muted">ID: #<?= $id ?></small>
                                    </div>
                                                                        <div class="d-flex align-items-center" style="gap: 5px;">
                                        <?php if ($estado == 1): ?>
                                            <span class="badge badge-success mr-2" style="background: #e8f5e9; color: #43a047;">ACTIVO</span>
                                        <?php elseif ($estado == 0): ?>
                                            <span class="badge badge-danger mr-2" style="background: #ffebee; color: #e53935;">INACTIVO</span>
                                        <?php endif; ?>

                                        <?php if ($idPerfil == 1): // Solo Admin puede ver botones de acción ?>
                                            <?php if ($estado == 0): ?>
                                                <button class="btn btn-sm text-success p-1 btn-accion" onclick="event.stopPropagation(); PerfilCambiarEstado(<?= $id ?>, <?= $estado ?>)" title="Activar"><i class="fas fa-check-circle fa-lg"></i></button>
                                            <?php elseif ($estado == 1): ?>
                                                <button class="btn btn-sm text-secondary p-1 btn-accion" onclick="event.stopPropagation(); PerfilCambiarEstado(<?= $id ?>, <?= $estado ?>)" title="Desactivar"><i class="fas fa-ban fa-lg"></i></button>
                                            <?php endif; ?>
                                            
                                            <?php if ($estado != 2): ?>
                                                <button class="btn btn-sm text-danger p-1 btn-accion" onclick="event.stopPropagation(); PerfilEliminar(<?= $id ?>)" title="Eliminar"><i class="fas fa-trash fa-lg"></i></button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA: FORMULARIO UNIFICADO -->
        <div class="col-md-7 mb-4">
            <div class="card soft-card h-100" id="panel-formulario">
                <div class="card-header bg-white border-0 pt-4 pb-2">
                    <h4 class="font-weight-bold text-dark mb-0" id="titulo-formulario">
                        <i class="fas fa-user-shield text-warning mr-2"></i> Crear Nuevo Rol
                    </h4>
                </div>
                <div class="card-body">
                    <form id="form-perfil-unificado">
                        <input type="hidden" name="action" value="guardar_perfil">
                        <input type="hidden" id="id-perfil" name="id_perfil" value="">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted" style="font-size: 0.9rem;">Nombre del Rol <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-light border-0" id="nombre-perfil" name="nombre_perfil" required style="border-radius: 8px; box-shadow: none; padding: 12px 15px;">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted" style="font-size: 0.9rem;">Descripción</label>
                                <input type="text" class="form-control bg-light border-0" id="descripcion-perfil" name="descripcion" style="border-radius: 8px; box-shadow: none; padding: 12px 15px;">
                            </div>
                        </div>

                        <hr class="mt-2 mb-4">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="font-weight-bold text-dark m-0"><i class="fas fa-key text-info mr-2"></i>Asignar Permisos</h5>
                            <div>
                                <button type="button" class="btn btn-sm btn-light rounded-lg font-weight-bold text-muted shadow-sm" onclick="seleccionarTodosPermisos(true)" <?= ($idPerfil != 1) ? 'disabled' : '' ?>>Todos</button>
                                <button type="button" class="btn btn-sm btn-light rounded-lg font-weight-bold text-muted shadow-sm ml-1" onclick="seleccionarTodosPermisos(false)" <?= ($idPerfil != 1) ? 'disabled' : '' ?>>Ninguno</button>
                            </div>
                        </div>

                        <div class="table-responsive rounded-lg shadow-sm" style="max-height: 380px; overflow-y: auto; border: 1px solid #f1f5f9;">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 px-4 py-3 text-muted text-uppercase" style="font-size: 0.8rem;">Módulo / Opción</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    <?php foreach ($todasLasOpciones as $op): ?>
                                        <tr>
                                            <td class="px-4 py-3 border-bottom border-top-0">
                                                <label class="d-flex align-items-center m-0" style="gap:12px; cursor:pointer;">
                                                    <input type="checkbox" name="opciones_seleccionadas[]" value="<?= $op['id_opcion'] ?>" class="permiso-checkbox" <?= ($idPerfil != 1) ? 'disabled' : '' ?> style="width: 18px; height: 18px; cursor:<?= ($idPerfil == 1) ? 'pointer' : 'default' ?>; accent-color: #1e88e5;"> 
                                                    <span class="font-weight-bold" style="color: #475569;"><?= htmlspecialchars($op['nombre']) ?></span>
                                                </label>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($idPerfil == 1): ?>
                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm" style="border-radius: 8px; font-weight: 600;">
                                <i class="fas fa-save mr-2"></i> Guardar Rol y Permisos
                            </button>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info mt-4">
                            <i class="fas fa-info-circle mr-2"></i> Solo los administradores pueden modificar los permisos de los roles.
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmación de Eliminación -->
<div class="modal fade" id="modal-confirmacion" data-backdrop="false" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg text-center p-4" style="border-radius: 16px;">
            <div class="mb-3 text-warning">
                <i class="fas fa-exclamation-triangle fa-3x"></i>
            </div>
            <h5 class="font-weight-bold mb-3">¿Confirmar Acción?</h5>
            <p id="confirmacion-mensaje" class="text-muted"></p>
            <div class="d-flex justify-content-center" style="gap: 10px;">
                <button type="button" class="btn btn-light px-4" style="border-radius: 8px;" data-dismiss="modal">No</button>
                <a id="confirmacion-btn-aceptar" class="btn btn-warning px-4 text-white shadow-sm" style="border-radius: 8px;">Sí, Aceptar</a>
            </div>
        </div>
    </div>
</div>


<script>
// Filtro visual rápido para la lista de la izquierda
document.getElementById("buscarPerfil")?.addEventListener("keyup", function(){
    const filtro = this.value.toLowerCase();
    const items = document.querySelectorAll("#lista-perfiles .perfil-item");

    items.forEach(item => {
        const texto = item.innerText.toLowerCase();
        item.style.display = texto.includes(filtro) ? "flex" : "none";
    });
});
</script>
