<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/ProveedorModel.php';
require_once __DIR__ . '/../controllers/ProveedorController.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';

$controller = new ProveedorController();
$model = new ProveedorModel();
$tokenCsrf = asegurarTokenCsrf();

// Ajax Handlers
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'obtener') {
        exigirSesionJson();
        header('Content-Type: application/json');
        echo json_encode($model->obtenerPorId($_GET['id'] ?? 0));
        exit;
    }
    if ($_GET['action'] === 'guardar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->guardarProveedor($_POST);
        exit;
    }
    if ($_GET['action'] === 'eliminar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->eliminarProveedor($_POST['id'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'estado') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->cambiarEstadoProveedor($_POST['id'] ?? 0, $_POST['estado'] ?? 0);
        exit;
    }
}

$proveedores = $model->obtenerTodos();
?>

<div class="content p-4 fade-in-section">
    <div class="card soft-card">
        <div class="align-items-center d-flex justify-content-between px-4 py-4">
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-truck text-primary mr-2"></i> Gestión de Proveedores
            </h4>
            <button id="btn-crear-proveedor" class="btn btn-primary shadow-sm"
                style="border-radius: 8px; font-weight: 600;" data-toggle="modal" data-target="#modal-proveedor">
                <i class="fas fa-plus mr-1"></i> Nuevo Proveedor
            </button>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <div class="input-group shadow-sm" style="max-width: 300px; border-radius: 8px; overflow: hidden;">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" id="buscarProveedor" class="form-control bg-light border-0"
                        placeholder="Buscar proveedor..." style="box-shadow: none;">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-borderless text-center" id="tabla-proveedores"
                    style="border-radius: 8px; overflow: hidden; min-width: 800px;">
                    <thead class="bg-light text-muted text-uppercase" style="font-size: 0.85rem;">
                        <tr>
                            <th class="py-3">Proveedor</th>
                            <th class="py-3">RUC</th>
                            <th class="py-3">Contacto</th>
                            <th class="py-3">Estado</th>
                            <th class="py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        <?php if (!empty($proveedores)): ?>
                            <?php foreach ($proveedores as $p): ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="align-middle text-left">
                                        <h6 class="font-weight-bold text-dark mb-0">
                                            <?= htmlspecialchars($p['nombre_proveedor']) ?>
                                        </h6>
                                        <small class="text-muted"><i class="fas fa-map-marker-alt mr-1"></i>
                                            <?= htmlspecialchars($p['direccion'] ?: 'Sin dirección') ?></small>
                                    </td>
                                    <td class="align-middle font-weight-bold text-secondary"><?= htmlspecialchars($p['ruc']) ?>
                                    </td>
                                    <td class="align-middle text-left">
                                        <div><i class="fas fa-user text-muted mr-1"></i>
                                            <?= htmlspecialchars($p['representante'] ?: 'N/A') ?></div>
                                        <div><i class="fas fa-phone text-muted mr-1"></i>
                                            <?= htmlspecialchars($p['telefono'] ?: 'N/A') ?></div>
                                        <div><i class="fas fa-envelope text-muted mr-1"></i>
                                            <?= htmlspecialchars($p['correo'] ?: 'N/A') ?></div>
                                    </td>
                                    <td class="align-middle">
                                        <?php if ($p['estado'] == 1): ?>
                                            <span class="badge badge-success px-2 py-1"
                                                style="background: #e8f5e9; color: #43a047; border-radius: 6px;">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger px-2 py-1"
                                                style="background: #ffebee; color: #e53935; border-radius: 6px;">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <button class="btn btn-sm btn-light text-primary btn-editar-proveedor shadow-sm mx-1"
                                            style="border-radius: 6px;" data-id="<?= $p['id_proveedor'] ?>" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button
                                            class="btn btn-sm btn-light <?= ($p['estado'] ? 'text-secondary' : 'text-success') ?> shadow-sm mx-1"
                                            style="border-radius: 6px;"
                                            onclick="ProveedorCambiarEstado(<?= $p['id_proveedor'] ?>, <?= $p['estado'] ?>)"
                                            title="<?= $p['estado'] ? 'Desactivar' : 'Activar' ?>">
                                            <i class="fas <?= ($p['estado'] ? 'fa-ban' : 'fa-check') ?>"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light text-danger shadow-sm mx-1"
                                            style="border-radius: 6px;"
                                            onclick="ProveedorEliminar(<?= $p['id_proveedor'] ?>, '<?= htmlspecialchars($p['nombre_proveedor'], ENT_QUOTES) ?>')"
                                            title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No hay proveedores registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Formulario Proveedor -->
<div class="modal fade" id="modal-proveedor" data-backdrop="false" tabindex="-1"
    style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; min-width:fit-content;">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark" id="modal-titulo-proveedor"><i
                        class="fas fa-truck-loading text-primary mr-2"></i> Crear Proveedor</h5>
                <button type="button" class="close text-muted" data-dismiss="modal"
                    style="font-size: 1.5rem;">&times;</button>
            </div>
            <div class="modal-body px-4 py-3">
                <form id="form-proveedor">
                    <input type="hidden" id="proveedor-id" name="id">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="form-row mb-3">
                        <div class="col-md-8">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Nombre / Razón Social
                                <span class="text-danger">*</span></label>
                            <input type="text" id="nombre_proveedor" name="nombre_proveedor"
                                class="form-control bg-light border-0" required
                                style="border-radius: 8px; padding: 12px 15px;">
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">RUC <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" id="ruc" name="ruc" maxlength="11"
                                    class="form-control bg-light border-0" required
                                    style="border-radius: 8px 0 0 8px; padding: 12px 15px;">
                                <div class="input-group-append">
                                    <button type="button" id="btn-buscar-ruc-prov" class="btn btn-primary"
                                        style="border-radius: 0 8px 8px 0;">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Representante
                            Legal</label>
                        <input type="text" id="representante" name="representante"
                            class="form-control bg-light border-0" style="border-radius: 8px; padding: 12px 15px;">
                    </div>

                    <div class="form-row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Teléfono</label>
                            <input type="text" id="telefono" name="telefono" class="form-control bg-light border-0"
                                style="border-radius: 8px; padding: 12px 15px;">
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Correo
                                Electrónico</label>
                            <input type="email" id="correo" name="correo" class="form-control bg-light border-0"
                                style="border-radius: 8px; padding: 12px 15px;">
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Dirección Física</label>
                        <textarea id="direccion" name="direccion" class="form-control bg-light border-0" rows="2"
                            style="border-radius: 8px; padding: 12px 15px;"></textarea>
                    </div>

                    <div class="d-flex justify-content-end" style="gap: 10px;">
                        <button type="button" class="btn btn-light" data-dismiss="modal"
                            style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Cancelar</button>
                        <button type="submit" class="btn btn-primary shadow-sm"
                            style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Guardar Proveedor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    // Filtro tabla
    document.getElementById("buscarProveedor")?.addEventListener("keyup", function () {
        const filtro = this.value.toLowerCase();
        const filas = document.querySelectorAll("#tabla-proveedores tbody tr");
        filas.forEach(fila => {
            if (fila.innerText.includes("No hay proveedores")) return;
            fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? "" : "none";
        });
    });

    // Buscar RUC
    document.getElementById("btn-buscar-ruc-prov")?.addEventListener("click", async function () {
        const ruc = document.getElementById("ruc").value.trim();
        if (ruc.length !== 11) {
            Swal.fire("Aviso", "El RUC debe tener 11 dígitos", "warning");
            return;
        }

        const btn = this;
        const icon = btn.querySelector("i");
        icon.classList.replace("fa-search", "fa-spinner");
        icon.classList.add("fa-spin");
        btn.disabled = true;

        try {
            const resp = await fetch(`views/clientes.php?action=buscarDocumento&documento=${ruc}`);
            const json = await resp.json();

            if (json.exito) {
                document.getElementById("nombre_proveedor").value = json.nombre || "";
                document.getElementById("direccion").value = json.direccion || "";
                Swal.fire("Encontrado", "Datos recuperados de SUNAT", "success");
            } else {
                Swal.fire("No encontrado", "No se hallaron datos para este RUC", "info");
            }
        } catch (e) {
            Swal.fire("Error", "Ocurrió un error al consultar el RUC", "error");
        } finally {
            icon.classList.remove("fa-spin");
            icon.classList.replace("fa-spinner", "fa-search");
            btn.disabled = false;
        }
    });
</script>