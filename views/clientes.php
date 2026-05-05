<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../controllers/ClienteController.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';

$tokenCsrf = asegurarTokenCsrf();
$controller = new ClienteController();

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'obtener') {
        exigirSesionJson();
        header('Content-Type: application/json');
        echo json_encode((new ClienteModel())->obtenerPorId($_GET['id'] ?? 0));
        exit;
    }
    if ($_GET['action'] === 'buscarDocumento') {
        exigirSesionJson();
        header('Content-Type: application/json');
        $controller->consultarDocumento($_GET['documento'] ?? '');
        exit;
    }
    if ($_GET['action'] === 'guardar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->guardarClientes($_POST);
        exit;
    }
    if ($_GET['action'] === 'eliminar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->eliminarClientes($_POST['id'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'estado') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->cambiarEstadoCliente($_POST['id'] ?? 0, $_POST['estado'] ?? 0);
        exit;
    }
}

$model = new ClienteModel();
$clientes = $model->obtenerTodos();
?>

<div class="content p-4 fade-in-section">
    <div class="card soft-card">
        <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-users text-primary mr-2"></i> Gestión de Clientes
            </h4>
            <button id="btn-crear-cliente" class="btn btn-primary shadow-sm"
                style="border-radius: 8px; font-weight: 600;" data-toggle="modal" data-target="#modal-cliente">
                <i class="fas fa-plus mr-1"></i> Nuevo Cliente
            </button>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <div class="input-group shadow-sm" style="max-width: 300px; border-radius: 8px; overflow: hidden;">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" id="buscarCliente" class="form-control bg-light border-0"
                        placeholder="Buscar cliente..." style="box-shadow: none;">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-borderless text-center" id="tabla-clientes"
                    style="border-radius: 8px; overflow: hidden;">
                    <thead class="bg-light text-muted text-uppercase" style="font-size: 0.85rem;">
                        <tr>
                            <th class="py-3">Tipo</th>
                            <th class="py-3">Documento</th>
                            <th class="py-3 text-left">Nombre / Razón Social</th>
                            <th class="py-3">Teléfono</th>
                            <th class="py-3">Correo</th>
                            <th class="py-3">Estado</th>
                            <th class="py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        <?php if (!empty($clientes)): ?>
                            <?php foreach ($clientes as $c): ?>
                                <?php $tipo = strlen($c['documento']) === 11 ? 'RUC' : 'DNI'; ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="align-middle">
                                        <span
                                            class="badge <?= $tipo === 'RUC' ? 'badge-warning text-dark' : 'badge-info' ?> px-2 py-1"
                                            style="border-radius: 6px; font-size: 0.75rem;"><?= $tipo ?></span>
                                    </td>
                                    <td class="align-middle font-weight-bold text-dark"><?= htmlspecialchars($c['documento']) ?>
                                    </td>
                                    <td class="align-middle text-left">
                                        <span class="font-weight-bold text-dark"><?= htmlspecialchars($c['nombre']) ?></span>
                                    </td>
                                    <td class="align-middle text-secondary"><?= htmlspecialchars($c['telefono'] ?? '-') ?></td>
                                    <td class="align-middle text-secondary"><?= htmlspecialchars($c['correo'] ?? '-') ?></td>
                                    <td class="align-middle">
                                        <?php if ($c['estado'] == 1): ?>
                                            <span class="badge badge-success px-2 py-1"
                                                style="background: #e8f5e9; color: #43a047; border-radius: 6px;">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger px-2 py-1"
                                                style="background: #ffebee; color: #e53935; border-radius: 6px;">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <button class="btn btn-sm btn-light text-primary btn-editar-cliente shadow-sm mx-1"
                                            style="border-radius: 6px;" data-id="<?= $c['id'] ?>" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button
                                            class="btn btn-sm btn-light <?= ($c['estado'] ? 'text-secondary' : 'text-success') ?> shadow-sm mx-1"
                                            style="border-radius: 6px;"
                                            onclick="ClienteCambiarEstado(<?= $c['id'] ?>, <?= $c['estado'] ?>)"
                                            title="<?= $c['estado'] ? 'Desactivar' : 'Activar' ?>">
                                            <i class="fas <?= ($c['estado'] ? 'fa-ban' : 'fa-check') ?>"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light text-danger shadow-sm mx-1"
                                            style="border-radius: 6px;"
                                            onclick="ClienteEliminar(<?= $c['id'] ?>, '<?= htmlspecialchars($c['nombre'], ENT_QUOTES) ?>')"
                                            title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No hay clientes registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Formulario Cliente — Con selector DNI/RUC y búsqueda mejorada -->
<div class="modal fade" id="modal-cliente" data-backdrop="false" tabindex="-1"
    style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; min-width:fit-content;">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark" id="modal-titulo-cliente">
                    <i class="fas fa-user-plus text-primary mr-2"></i> Crear Cliente
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal"
                    style="font-size: 1.5rem;">&times;</button>
            </div>
            <div class="modal-body px-4 py-3">
                <form id="form-cliente">
                    <input type="hidden" id="cliente-id" name="id">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">

                    <!-- Tipo de documento + Número + Búsqueda -->
                    <div class="form-group mb-3">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Tipo y Número de Documento
                            <span class="text-danger">*</span></label>
                        <div class="input-group input-seamless shadow-sm" style="border-radius: 8px;">
                            <div class="input-group-prepend">
                                <select id="tipo-doc-cliente" class="form-control bg-white border-0 text-center"
                                    style="border-radius: 8px 0 0 8px; height: 48px; font-weight: 600; color: #4f46e5; min-width: 85px; border-right: 1px solid #f1f5f9 !important;"
                                    onchange="actualizarCampoDoc()">
                                    <option value="DNI">DNI</option>
                                    <option value="RUC">RUC</option>
                                </select>
                            </div>
                            <input type="text" id="documento" name="documento" class="form-control bg-white border-0"
                                required maxlength="8" pattern="\d{8,11}" title="Debe contener 8 o 11 dígitos numéricos"
                                placeholder="Ingrese el número..."
                                style="height: 48px; padding-left: 15px; box-shadow: none;">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button" id="btn-buscar-doc"
                                    style="border-radius: 0 8px 8px 0; font-weight: 600; padding: 0 20px;">
                                    <i class="fas fa-search" id="icon-buscar-doc"></i> Buscar
                                </button>
                            </div>
                        </div>
                        <small class="text-muted mt-1 d-block" id="doc-hint"><i class="fas fa-info-circle mr-1"></i>DNI:
                            8 dígitos numéricos</small>
                    </div>

                    <div class="form-group mb-3">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">
                            <span id="label-nombre-cliente">Nombre Completo</span> <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="nombre" name="nombre" class="form-control bg-white shadow-sm border-0"
                            required style="border-radius: 8px; height: 48px; padding-left: 15px;"
                            placeholder="Se completa automáticamente...">
                    </div>

                    <div class="form-row mb-4">
                        <div class="col-6">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Teléfono</label>
                            <input type="text" id="telefono" name="telefono"
                                class="form-control bg-white shadow-sm border-0" pattern="[0-9]{9}"
                                title="Debe contener exactamente 9 dígitos numéricos"
                                style="border-radius: 8px; height: 48px; padding-left: 15px;"
                                placeholder="Ej: 987654321">
                        </div>
                        <div class="col-6">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Correo</label>
                            <input type="email" id="correo" name="correo"
                                class="form-control bg-white shadow-sm border-0"
                                style="border-radius: 8px; height: 48px; padding-left: 15px;"
                                placeholder="correo@ejemplo.com">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end" style="gap: 10px;">
                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal"
                            style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Cancelar</button>
                        <button type="submit" class="btn btn-primary shadow-sm"
                            style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Guardar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    // Filtro tabla
    document.getElementById("buscarCliente")?.addEventListener("keyup", function () {
        const filtro = this.value.toLowerCase();
        const filas = document.querySelectorAll("#tabla-clientes tbody tr");
        filas.forEach(fila => {
            if (fila.innerText.includes("No hay clientes registrados")) return;
            fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? "" : "none";
        });
    });

    // ==============================================================
    // SELECTOR DNI / RUC — Adaptar campo dinámicamente
    // ==============================================================
    function actualizarCampoDoc() {
        const tipo = document.getElementById("tipo-doc-cliente").value;
        const campo = document.getElementById("documento");
        const hint = document.getElementById("doc-hint");
        const label = document.getElementById("label-nombre-cliente");

        if (tipo === "DNI") {
            campo.maxLength = 8;
            campo.placeholder = "Ingrese el número...";
            hint.innerHTML = "<i class='fas fa-info-circle mr-1'></i>DNI: 8 dígitos numéricos";
            label.textContent = "Nombre Completo";
        } else {
            campo.maxLength = 11;
            campo.placeholder = "Ingrese el número...";
            hint.innerHTML = "<i class='fas fa-info-circle mr-1'></i>RUC: 11 dígitos numéricos";
            label.textContent = "Razón Social";
        }
        campo.value = "";
        document.getElementById("nombre").value = "";
    }

    // Búsqueda con API
    document.getElementById("btn-buscar-doc")?.addEventListener("click", async function () {
        const tipo = document.getElementById("tipo-doc-cliente").value;
        const doc = document.getElementById("documento").value.trim();
        const maxLen = tipo === "DNI" ? 8 : 11;

        if (doc.length !== maxLen || !/^\d+$/.test(doc)) {
            Swal.fire({ icon: "warning", title: "Documento inválido", text: `El ${tipo} debe tener exactamente ${maxLen} dígitos numéricos.`, timer: 3000, showConfirmButton: false });
            return;
        }

        const icon = document.getElementById("icon-buscar-doc");
        icon.className = "fas fa-spinner fa-spin";
        this.disabled = true;

        try {
            const res = await fetch(`views/clientes.php?action=buscarDocumento&documento=${doc}`);
            const data = await res.json();

            if (data.exito) {
                document.getElementById("nombre").value = data.nombre || "";
                Swal.fire({ toast: true, position: "top-end", icon: "success", title: `${data.tipo} encontrado`, showConfirmButton: false, timer: 2500 });
            } else {
                Swal.fire({ icon: "warning", title: "No encontrado", text: data.mensaje || "Documento no encontrado en el sistema." });
            }
        } catch (err) {
            Swal.fire({ icon: "error", title: "Error de conexión", text: "No se pudo consultar la API." });
        }

        icon.className = "fas fa-search";
        this.disabled = false;
    });
</script>