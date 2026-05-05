<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/CategoriaModel.php';
require_once __DIR__ . '/../controllers/CategoriaController.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';

$controller = new CategoriaController();
$tokenCsrf = asegurarTokenCsrf();

// Ajax Handlers
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'obtener') {
        exigirSesionJson();
        $controller->obtenerCategoria($_GET["id"]);
        exit;
    }
    if ($_GET['action'] === 'guardar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->guardarCategoria($_POST);
        exit;
    }
    if ($_GET['action'] === 'eliminar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->eliminarCategoria($_POST["id"] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'estado') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->cambiarEstado($_POST["id"] ?? 0, $_POST["estado"] ?? 0);
        exit;
    }
}

$model = new CategoriaModel();
$categorias = $model->obtenerTodos();
?>

<div class="content p-4 fade-in-section">
    <div class="card soft-card">
        <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-tags text-primary mr-2"></i> Gestión de Categorías
            </h4>
            <button id="btn-crear-categoria" class="btn btn-primary shadow-sm"
                style="border-radius: 8px; font-weight: 600;" data-toggle="modal" data-target="#modal-categoria">
                <i class="fas fa-plus mr-1"></i> Nueva Categoría
            </button>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <div class="input-group shadow-sm" style="max-width: 300px; border-radius: 8px; overflow: hidden;">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" id="buscarCategoria" class="form-control bg-light border-0"
                        placeholder="Buscar categoría..." style="box-shadow: none;">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-borderless text-center" id="tabla-categorias"
                    style="border-radius: 8px; overflow: hidden;">
                    <thead class="bg-light text-muted text-uppercase" style="font-size: 0.85rem;">
                        <tr>
                            <th class="py-3">ID</th>
                            <th class="py-3">Nombre</th>
                            <th class="py-3">Descripción</th>
                            <th class="py-3">Cant. Productos</th>
                            <th class="py-3">Estado</th>
                            <th class="py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        <?php if (!empty($categorias)): ?>
                            <?php foreach ($categorias as $c): ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="align-middle text-muted">#<?= $c['id'] ?></td>
                                    <td class="align-middle font-weight-bold text-dark"><?= htmlspecialchars($c['nombre']) ?>
                                    </td>
                                    <td class="align-middle text-secondary"><?= htmlspecialchars($c['descripcion']) ?></td>
                                    <td class="align-middle"><span class="badge badge-info px-3 py-1"
                                            style="border-radius: 6px;"><?= $c['cantidad_productos'] ?></span></td>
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
                                        <button class="btn btn-sm btn-light text-primary btn-editar-categoria shadow-sm mx-1"
                                            style="border-radius: 6px;" data-id="<?= $c['id'] ?>" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button
                                            class="btn btn-sm btn-light <?= ($c['estado'] ? 'text-secondary' : 'text-success') ?> shadow-sm mx-1"
                                            style="border-radius: 6px;"
                                            onclick="CategoriaEstado(<?= $c['id'] ?>, <?= $c['estado'] ?>)"
                                            title="<?= $c['estado'] ? 'Desactivar' : 'Activar' ?>">
                                            <i class="fas <?= ($c['estado'] ? 'fa-ban' : 'fa-check') ?>"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light text-danger shadow-sm mx-1"
                                            style="border-radius: 6px;"
                                            onclick="CategoriaEliminar(<?= $c['id'] ?>, '<?= htmlspecialchars($c['nombre'], ENT_QUOTES) ?>')"
                                            title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No hay categorías registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Formulario Categoría -->
<div class="modal fade" id="modal-categoria" data-backdrop="false" tabindex="-1"
    style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; min-width:fit-content;">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark" id="modal-titulo-categoria"><i
                        class="fas fa-tags text-primary mr-2"></i> Crear Categoría</h5>
                <button type="button" class="close text-muted" data-dismiss="modal"
                    style="font-size: 1.5rem;">&times;</button>
            </div>
            <div class="modal-body px-4 py-3">
                <form id="form-categoria">
                    <input type="hidden" id="categoria-id" name="id">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="form-group mb-3">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Nombre de la Categoría
                            <span class="text-danger">*</span></label>
                        <input type="text" id="categoria-nombre" name="nombre" class="form-control bg-light border-0"
                            required style="border-radius: 8px; padding: 12px 15px;">
                    </div>

                    <div class="form-group mb-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Descripción <span
                                class="text-danger">*</span></label>
                        <textarea id="categoria-descripcion" name="descripcion" class="form-control bg-light border-0"
                            required rows="3" style="border-radius: 8px; padding: 12px 15px;"></textarea>
                    </div>

                    <div class="d-flex justify-content-end" style="gap: 10px;">
                        <button type="button" class="btn btn-light" data-dismiss="modal"
                            style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Cancelar</button>
                        <button type="submit" class="btn btn-primary shadow-sm"
                            style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Guardar Categoría</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    // Filtro tabla
    document.getElementById("buscarCategoria")?.addEventListener("keyup", function () {
        const filtro = this.value.toLowerCase();
        const filas = document.querySelectorAll("#tabla-categorias tbody tr");
        filas.forEach(fila => {
            if (fila.innerText.includes("No hay categorías")) return;
            fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? "" : "none";
        });
    });
</script>