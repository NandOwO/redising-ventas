<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/PerfilModel.php';
require_once __DIR__ . '/../controllers/ClienteController.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';

$controller = new UsuarioController();
$usuarioModel = new UsuarioModel();
$perfilModel = new PerfilModel();
$tokenCsrf = asegurarTokenCsrf();
$idPerfil = $_SESSION['id_perfil'] ?? 0;

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'obtener') {
        exigirSesionJson();
        header('Content-Type: application/json');
        $u = $usuarioModel->obtenerPorId(intval($_GET['id'] ?? 0));
        unset($u['clave']);
        echo json_encode($u);
        exit;
    }
    if ($_GET['action'] === 'buscarDni') {
        exigirSesionJson();
        header('Content-Type: application/json');
        (new ClienteController())->consultarDocumento($_GET['documento'] ?? '');
        exit;
    }
    if ($_GET['action'] === 'guardar_usuario') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->guardarUsuario($_POST);
        exit;
    }
    if ($_GET['action'] === 'estado') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->cambiarEstadoUsuario($_POST['id_usuario'] ?? 0, $_POST['estado'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'eliminar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->eliminarUsuario($_POST['id_usuario'] ?? 0);
        exit;
    }
}

$usuarios = $usuarioModel->obtenerUsuarios();
$perfiles = $perfilModel->obtenerActivos();
?>

<style>
    /* ── Integración visual del botón ojo y buscar ── */
    .input-seamless .form-control {
        border-radius: 8px 0 0 8px !important;
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .input-seamless .btn-append {
        background: #fff;
        border: none;
        border-radius: 0 8px 8px 0 !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        padding: 0 14px;
        color: #94a3b8;
        transition: color .2s;
    }

    .input-seamless .btn-append:hover {
        color: #4f46e5;
    }

    .input-seamless .btn-buscar {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        border: none;
        border-radius: 0 8px 8px 0 !important;
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
        color: #fff;
        padding: 0 18px;
        font-weight: 600;
        transition: opacity .2s;
    }

    .input-seamless .btn-buscar:hover {
        opacity: .88;
    }

    /* Validador contraseña — panel compacto */
    #password-validator {
        background: #f1f5f9;
        border-radius: 8px;
        padding: 10px 14px;
        margin-top: 8px;
        display: none;
    }

    #password-validator div {
        font-size: 0.82rem;
        line-height: 1.6;
    }

    /* Modal forzado más ancho */
    #modal-usuario .modal-dialog {
        max-width: min(92vw, 980px) !important;
        width: min(92vw, 980px) !important;
    }
</style>

<div class="content p-4 fade-in-section">
    <div class="card soft-card">
        <div class="align-items-center d-flex justify-content-between px-4 py-4">
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-users-cog text-primary mr-2"></i> Gestión de Usuarios
            </h4>
            <?php if ($idPerfil == 1): ?>
                <button id="btn-crear-usuario" class="btn btn-primary shadow-sm" style="border-radius:8px;font-weight:600;">
                    <i class="fas fa-plus mr-1"></i> Nuevo Usuario
                </button>
            <?php endif; ?>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <div class="input-group shadow-sm" style="max-width:300px;border-radius:8px;overflow:hidden;">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" id="buscarUsuario" class="form-control bg-light border-0"
                        placeholder="Buscar usuario..." style="box-shadow:none;">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-borderless text-center" id="tabla-usuarios"
                    style="border-radius:8px;overflow:hidden;">
                    <thead class="bg-light text-muted text-uppercase" style="font-size:0.85rem;">
                        <tr>
                            <th class="py-3 text-left pl-3">Nombre Completo</th>
                            <th class="py-3">Cargo</th>
                            <th class="py-3">Perfil</th>
                            <th class="py-3">Vigencia Contrato</th>
                            <th class="py-3">Estado</th>
                            <th class="py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        <?php if (!empty($usuarios)): ?>
                            <?php foreach ($usuarios as $u): ?>
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td class="align-middle text-left pl-3">
                                        <div class="d-flex align-items-center">
                                            <div
                                                style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#667eea,#764ba2);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;margin-right:10px;flex-shrink:0;font-size:1rem;">
                                                <?= strtoupper(substr($u['nombre'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold text-dark" style="line-height:1.3;">
                                                    <?= htmlspecialchars($u['nombre']) ?>
                                                    <?= htmlspecialchars($u['apellidos'] ?? '') ?>
                                                </div>
                                                <small class="text-muted"><?= htmlspecialchars($u['correo'] ?? '') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle text-secondary"><?= htmlspecialchars($u['cargo'] ?? '—') ?></td>
                                    <td class="align-middle">
                                        <span class="badge badge-light px-2 py-1"
                                            style="border-radius:6px;border:1px solid #e0e7ff;color:#4f46e5;font-weight:600;">
                                            <?= htmlspecialchars($u['nombre_perfil'] ?? 'N/A') ?>
                                        </span>
                                    </td>
                                    <td class="align-middle" style="font-size:0.85rem;">
                                        <?php if (!empty($u['fecha_fin_contrato'])): ?>
                                            <?php
                                            $hoy = new DateTime('today');
                                            $fin = new DateTime($u['fecha_fin_contrato']);
                                            $diff = (int) $hoy->diff($fin)->days;
                                            $vencido = $fin < $hoy;
                                            $proximo = !$vencido && $diff <= 30;
                                            ?>
                                            <span class="badge px-2 py-1"
                                                style="border-radius:6px;
                                                     background:<?= $vencido ? '#ffebee' : ($proximo ? '#fff8e1' : '#e8f5e9') ?>;
                                                     color:<?= $vencido ? '#e53935' : ($proximo ? '#f9a825' : '#43a047') ?>;"
                                                title="Hasta <?= htmlspecialchars($u['fecha_fin_contrato']) ?>">
                                                <?php if ($vencido): ?>
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>Vencido
                                                <?php elseif ($proximo): ?>
                                                    <i class="fas fa-clock mr-1"></i><?= $diff ?>d restantes
                                                <?php else: ?>
                                                    <i
                                                        class="fas fa-calendar-check mr-1"></i><?= date('d/m/Y', strtotime($u['fecha_fin_contrato'])) ?>
                                                <?php endif; ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?php if ($u['estado'] == 1): ?>
                                            <span class="badge px-2 py-1"
                                                style="background:#e8f5e9;color:#43a047;border-radius:6px;">Activo</span>
                                        <?php else: ?>
                                            <span class="badge px-2 py-1"
                                                style="background:#ffebee;color:#e53935;border-radius:6px;">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?php if ($idPerfil == 1): ?>
                                            <button class="btn btn-sm btn-light text-primary btn-editar-usuario shadow-sm mx-1"
                                                style="border-radius:6px;" data-id="<?= $u['id_usuario'] ?>"><i
                                                    class="fas fa-edit"></i></button>
                                            <button
                                                class="btn btn-sm btn-light <?= $u['estado'] ? 'text-secondary' : 'text-success' ?> shadow-sm mx-1"
                                                style="border-radius:6px;"
                                                onclick="UsuarioCambiarEstado(<?= $u['id_usuario'] ?>,<?= $u['estado'] ?>)"><i
                                                    class="fas <?= $u['estado'] ? 'fa-ban' : 'fa-check' ?>"></i></button>
                                            <button class="btn btn-sm btn-light text-danger shadow-sm mx-1"
                                                style="border-radius:6px;"
                                                onclick="UsuarioEliminar(<?= $u['id_usuario'] ?>,'<?= htmlspecialchars($u['nombre'], ENT_QUOTES) ?>')"><i
                                                    class="fas fa-trash"></i></button>
                                        <?php else: ?>
                                            <span class="text-muted"><i class="fas fa-lock"></i></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No hay usuarios registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL USUARIO
     ============================================================ -->
<div class="modal fade" id="modal-usuario" data-backdrop="false" tabindex="-1"
    style="background-color:rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width:min(92vw,980px);">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px; min-width:fit-content;">

            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark" id="modal-titulo-usuario">
                    <i class="fas fa-user-plus text-primary mr-2"></i> Crear Usuario
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal"
                    style="font-size:1.5rem;">&times;</button>
            </div>

            <div class="modal-body px-4 pt-3 pb-2">
                <form id="form-usuario">
                    <input type="hidden" name="action" value="guardar_usuario">
                    <input type="hidden" id="id-usuario" name="id_usuario">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">

                    <!-- ══ DATOS PERSONALES ════════════════════════════ -->
                    <div class="p-3 mb-3" style="background:#f8fafc;border-radius:10px;">
                        <p class="font-weight-bold text-muted text-uppercase mb-3"
                            style="font-size:0.75rem;letter-spacing:1px;">
                            <i class="fas fa-id-card text-primary mr-1"></i> Datos Personales
                        </p>

                        <!-- DNI + Buscar -->
                        <div class="form-group mb-3">
                            <label class="small font-weight-bold text-muted">DNI del Empleado</label>
                            <div class="input-group input-seamless">
                                <input type="text" id="usuario-dni" name="dni" class="form-control" maxlength="8"
                                    placeholder="8 dígitos (opcional)..."
                                    style="border-radius:8px 0 0 8px;border:none;box-shadow:0 2px 8px rgba(0,0,0,0.06);padding:12px 15px;">
                                <div class="input-group-append">
                                    <button class="btn-buscar" type="button" id="btn-buscar-dni-usuario">
                                        <i class="fas fa-search mr-1" id="icon-buscar-dni"></i> Buscar RENIEC
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted">Al buscar se completarán nombres y apellidos
                                automáticamente.</small>
                        </div>

                        <!-- Nombres | Apellidos -->
                        <div class="form-row mb-3">
                            <div class="col-md-6">
                                <label class="small font-weight-bold text-muted">Nombres <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="usuario-nombre" name="nombre"
                                    class="form-control bg-white border-0 shadow-sm" required
                                    style="border-radius:8px;padding:12px 15px;" placeholder="Nombres del empleado">
                            </div>
                            <div class="col-md-6">
                                <label class="small font-weight-bold text-muted">Apellidos <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="usuario-apellidos" name="apellidos"
                                    class="form-control bg-white border-0 shadow-sm" required
                                    style="border-radius:8px;padding:12px 15px;" placeholder="Apellidos del empleado">
                            </div>
                        </div>

                        <!-- Correo | Teléfono -->
                        <div class="form-row">
                            <div class="col-md-6">
                                <label class="small font-weight-bold text-muted">Correo</label>
                                <input type="email" id="usuario-correo" name="correo"
                                    class="form-control bg-white border-0 shadow-sm"
                                    style="border-radius:8px;padding:12px 15px;" placeholder="correo@ejemplo.com">
                            </div>
                            <div class="col-md-6">
                                <label class="small font-weight-bold text-muted">Teléfono</label>
                                <input type="text" id="usuario-telefono" name="telefono"
                                    class="form-control bg-white border-0 shadow-sm"
                                    style="border-radius:8px;padding:12px 15px;" placeholder="Ej: 987654321">
                            </div>
                        </div>
                    </div>

                    <!-- ══ DATOS LABORALES ════════════════════════════ -->
                    <div class="p-3 mb-3" style="background:#f8fafc;border-radius:10px;">
                        <p class="font-weight-bold text-muted text-uppercase mb-3"
                            style="font-size:0.75rem;letter-spacing:1px;">
                            <i class="fas fa-briefcase text-primary mr-1"></i> Datos Laborales
                        </p>

                        <!-- Cargo | Perfil -->
                        <div class="form-row mb-3">
                            <div class="col-md-6">
                                <label class="small font-weight-bold text-muted">Cargo</label>
                                <input type="text" id="usuario-cargo" name="cargo"
                                    class="form-control bg-white border-0 shadow-sm"
                                    style="border-radius:8px;padding:12px 15px;" placeholder="Ej: Vendedor, Gerente...">
                            </div>
                            <div class="col-md-6">
                                <label class="small font-weight-bold text-muted">Perfil / Rol <span
                                        class="text-danger">*</span></label>
                                <div class="input-group input-seamless shadow-sm" style="border-radius:8px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-0"
                                            style="color:#667eea; border-radius:8px 0 0 8px;">
                                            <i class="fas fa-user-shield"></i>
                                        </span>
                                    </div>
                                    <select id="usuario-id-perfil" name="id_perfil"
                                        class="form-control bg-white border-0" required
                                        style="border-radius:0 8px 8px 0; height:46px; cursor:pointer;">
                                        <option value="" disabled selected>Seleccione un perfil...</option>
                                        <?php foreach ($perfiles as $p): ?>
                                            <option value="<?= $p['id_perfil'] ?>"><?= strtoupper($p['nombre_perfil']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Fechas contrato -->
                        <div class="form-row">
                            <div class="col-md-6">
                                <label class="small font-weight-bold text-muted">Inicio de Contrato</label>
                                <input type="date" id="usuario-fecha-inicio" name="fecha_inicio_contrato"
                                    class="form-control bg-white border-0 shadow-sm"
                                    style="border-radius:8px;padding:11px 15px;">
                            </div>
                            <div class="col-md-6">
                                <label class="small font-weight-bold text-muted">Fin de Contrato</label>
                                <input type="date" id="usuario-fecha-fin" name="fecha_fin_contrato"
                                    class="form-control bg-white border-0 shadow-sm"
                                    style="border-radius:8px;padding:11px 15px;">
                            </div>
                        </div>
                    </div>

                    <!-- ══ CREDENCIALES ════════════════════════════════ -->
                    <div class="p-3 mb-3" style="background:#f8fafc;border-radius:10px;">
                        <p class="font-weight-bold text-muted text-uppercase mb-3"
                            style="font-size:0.75rem;letter-spacing:1px;">
                            <i class="fas fa-lock text-primary mr-1"></i> Credenciales de Acceso
                        </p>

                        <!-- Usuario — fila completa -->
                        <div class="form-group mb-3">
                            <label class="small font-weight-bold text-muted">
                                Usuario (Login) <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="usuario-username" name="usuario"
                                class="form-control bg-white border-0 shadow-sm" required
                                style="border-radius:8px;padding:12px 15px;" placeholder="Ej: jperez"
                                autocomplete="off">
                        </div>

                        <!-- Contraseña — fila completa con ojo integrado -->
                        <div class="form-group mb-1">
                            <label class="small font-weight-bold text-muted">
                                Contraseña
                                <small class="text-info font-weight-normal ml-1" id="clave-hint">(obligatoria al
                                    crear)</small>
                            </label>
                            <div class="input-group input-seamless">
                                <input type="password" id="usuario-clave" name="clave" class="form-control"
                                    autocomplete="new-password"
                                    placeholder="Mín 8 caracteres, mayúsculas, números, especial..."
                                    style="border-radius:8px 0 0 8px;border:none;box-shadow:0 2px 8px rgba(0,0,0,0.06);padding:12px 15px;">
                                <div class="input-group-append">
                                    <button class="btn-append" type="button" id="btn-toggle-clave">
                                        <i class="fas fa-eye" id="icon-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- Indicadores compactos — solo visibles al escribir -->
                            <div id="password-validator">
                                <div class="d-flex flex-wrap" style="gap:4px 16px;">
                                    <span id="req-len" class="text-danger"><i class="fas fa-times-circle mr-1"></i>8+
                                        chars</span>
                                    <span id="req-upper" class="text-danger"><i
                                            class="fas fa-times-circle mr-1"></i>Mayúscula</span>
                                    <span id="req-lower" class="text-danger"><i
                                            class="fas fa-times-circle mr-1"></i>Minúscula</span>
                                    <span id="req-num" class="text-danger"><i
                                            class="fas fa-times-circle mr-1"></i>Número</span>
                                    <span id="req-spec" class="text-danger"><i
                                            class="fas fa-times-circle mr-1"></i>Especial</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="d-flex justify-content-end pb-1" style="gap:10px;">
                        <button type="button" class="btn btn-light" data-dismiss="modal"
                            style="border-radius:8px;font-weight:600;padding:10px 24px;">Cancelar</button>
                        <button type="submit" class="btn btn-primary shadow-sm"
                            style="border-radius:8px;font-weight:600;padding:10px 24px;">
                            <i class="fas fa-save mr-1"></i> Guardar Usuario
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>


<script>
    // Filtro tabla — corre cada vez que la vista se inyecta (inline, no guard)
    document.getElementById("buscarUsuario")?.addEventListener("keyup", function () {
        const f = this.value.toLowerCase();
        document.querySelectorAll("#tabla-usuarios tbody tr").forEach(row => {
            if (!row.querySelector("td[colspan]"))
                row.style.display = row.innerText.toLowerCase().includes(f) ? "" : "none";
        });
    });
</script>