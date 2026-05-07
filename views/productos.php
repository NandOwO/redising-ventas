<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../controllers/ProductoController.php';
require_once __DIR__ . '/../models/CategoriaModel.php';
require_once __DIR__ . '/../models/ProveedorModel.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';

$controller = new ProductoController();
$categoriaModel = new CategoriaModel();
$proveedorModel = new ProveedorModel();
$tokenCsrf = asegurarTokenCsrf();

// Ajax Handlers
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'obtener') {
        exigirSesionJson();
        $model = new ProductoModel();
        header('Content-Type: application/json');
        echo json_encode($model->obtenerPorId($_GET['id'] ?? 0));
        exit;
    }
    if ($_GET['action'] === 'guardar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->guardarProducto($_POST, $_FILES);
        exit;
    }
    if ($_GET['action'] === 'eliminar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0)
            $controller->eliminarProducto($id);
        exit;
    }
    if ($_GET['action'] === 'estado') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->cambiarEstadoProducto($_POST['id'] ?? 0, $_POST['estado'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'listarTodos') {
        exigirSesionJson();
        $model = new ProductoModel();
        $data = [];
        foreach ($model->obtenerActivos() as $p) {
            $data[] = ["id" => $p["id"], "nombre" => $p["nombre"], "precio" => $p["precio"], "stock" => $p["stock"]];
        }
        header("Content-Type: application/json");
        echo json_encode($data);
        exit;
    }
}

$model = new ProductoModel();
$productos = $model->obtenerTodos();
$categorias = $categoriaModel->obtenerTodos();
$proveedores = $proveedorModel->obtenerActivos();
?>

<div class="content p-4 fade-in-section">
    <div class="card soft-card">
        <div class="align-items-center d-flex justify-content-between px-4 py-4">
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-box text-primary mr-2"></i> Gestión de Productos
            </h4>
            <button id="btn-crear-producto" class="btn btn-primary shadow-sm"
                style="border-radius: 8px; font-weight: 600;" data-toggle="modal" data-target="#modal-producto">
                <i class="fas fa-plus mr-1"></i> Nuevo Producto
            </button>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <div class="input-group shadow-sm" style="max-width: 300px; border-radius: 8px; overflow: hidden;">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" id="buscarProducto" class="form-control bg-light border-0"
                        placeholder="Buscar producto..." style="box-shadow: none;">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-borderless text-center" id="tabla-productos"
                    style="border-radius: 8px; overflow: hidden;">
                    <thead class="bg-light text-muted text-uppercase" style="font-size: 0.85rem;">
                        <tr>
                            <th class="py-3">Img</th>
                            <th class="py-3 text-left">Producto</th>
                            <th class="py-3">Categoría</th>
                            <th class="py-3">Proveedor</th>
                            <th class="py-3">Precio</th>
                            <th class="py-3">Stock</th>
                            <th class="py-3">Mín</th>
                            <th class="py-3">Estado</th>
                            <th class="py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        <?php if (!empty($productos)): ?>
                            <?php foreach ($productos as $p): ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="align-middle">
                                        <div
                                            style="width: 45px; height: 45px; border-radius: 8px; overflow: hidden; margin: 0 auto; background: #f8f9fa;">
                                            <?php $imgSrc = !empty($p['imagen_url']) ? htmlspecialchars($p['imagen_url']) : 'assets/img/default_perfume.png'; ?>
                                            <img src="<?= $imgSrc ?>" style="width: 100%; height: 100%; object-fit: cover;"
                                                onerror="this.src='assets/img/default_perfume.png'">
                                        </div>
                                    </td>
                                    <td class="align-middle text-left">
                                        <h6 class="font-weight-bold text-dark mb-0"><?= htmlspecialchars($p['nombre']) ?></h6>
                                        <small class="text-muted text-truncate d-inline-block"
                                            style="max-width: 150px;"><?= htmlspecialchars($p['descripcion']) ?></small>
                                    </td>
                                    <td class="align-middle"><span class="badge badge-light text-secondary px-2 py-1"
                                            style="border-radius: 6px; border: 1px solid #e2e8f0;"><?= htmlspecialchars($p['categoria_nombre']) ?></span>
                                    </td>
                                    <td class="align-middle">
                                        <?php if (!empty($p['nombre_proveedor'])): ?>
                                            <span class="badge badge-light text-primary px-2 py-1"
                                                style="border-radius: 6px; border: 1px solid #c7d2fe; font-size: 0.8rem;">
                                                <i class="fas fa-truck mr-1"></i><?= htmlspecialchars($p['nombre_proveedor']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size: 0.85rem;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle font-weight-bold text-dark">S/ <?= number_format($p['precio'], 2) ?>
                                    </td>

                                    <td class="align-middle">
                                        <?php if ($p['stock'] <= $p['stock_minimo']): ?>
                                            <span class="badge badge-danger px-2 py-1" style="border-radius: 6px;"><i
                                                    class="fas fa-exclamation-triangle mr-1"></i><?= $p['stock'] ?></span>
                                        <?php else: ?>
                                            <span class="badge badge-success px-2 py-1"
                                                style="background: #e8f5e9; color: #43a047; border-radius: 6px;"><?= $p['stock'] ?></span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="align-middle text-muted"><?= $p['stock_minimo'] ?></td>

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
                                        <button class="btn btn-sm btn-light text-primary btn-editar-producto shadow-sm mx-1"
                                            style="border-radius: 6px;" data-id="<?= $p['id'] ?>" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button
                                            class="btn btn-sm btn-light <?= ($p['estado'] ? 'text-secondary' : 'text-success') ?> shadow-sm mx-1"
                                            style="border-radius: 6px;"
                                            onclick="ProductoCambiarEstado(<?= $p['id'] ?>, <?= $p['estado'] ?>)"
                                            title="<?= $p['estado'] ? 'Desactivar' : 'Activar' ?>">
                                            <i class="fas <?= ($p['estado'] ? 'fa-ban' : 'fa-check') ?>"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light text-danger shadow-sm mx-1"
                                            style="border-radius: 6px;"
                                            onclick="ProductoEliminar(<?= $p['id'] ?>, '<?= htmlspecialchars($p['nombre'], ENT_QUOTES) ?>')"
                                            title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No hay productos registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Formulario Producto — Con campo Proveedor -->
<div class="modal fade" id="modal-producto" data-backdrop="false" tabindex="-1"
    style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; min-width:fit-content;">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark" id="modal-titulo-producto">
                    <i class="fas fa-box-open text-primary mr-2"></i> Crear Producto
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal"
                    style="font-size: 1.5rem;">&times;</button>
            </div>
            <div class="modal-body px-4 py-3">
                <form id="form-producto" enctype="multipart/form-data">
                    <input type="hidden" id="producto-id" name="id">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" id="imagen-actual" name="imagen_actual">

                    <!-- Fila 1: Nombre + Categoría -->
                    <div class="form-row mb-3">
                        <div class="col-md-8">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Nombre del Producto
                                <span class="text-danger">*</span></label>
                            <input type="text" id="nombre" name="nombre" class="form-control bg-light border-0" required
                                style="border-radius: 8px; padding: 12px 15px;" placeholder="Ej: Dior Sauvage 100ml">
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Categoría <span
                                    class="text-danger">*</span></label>
                            <select id="id_categoria" name="id_categoria" class="form-control bg-light border-0"
                                required style="border-radius: 8px; height: 48px;">
                                <option value="">Seleccione...</option>
                                <?php foreach ($categorias as $c): ?>
                                    <?php if ($c['estado'] == 1): ?>
                                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Fila 2: Proveedor (nuevo!) -->
                    <div class="form-group mb-3">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">
                            <i class="fas fa-truck text-muted mr-1"></i> Proveedor
                            <small class="text-info font-weight-normal ml-1">(opcional)</small>
                        </label>
                        <select id="id_proveedor" name="id_proveedor" class="form-control bg-light border-0"
                            style="border-radius: 8px; height: 48px;">
                            <option value="">Sin proveedor asignado</option>
                            <?php foreach ($proveedores as $pv): ?>
                                <option value="<?= $pv['id_proveedor'] ?>">
                                    <?= htmlspecialchars($pv['nombre_proveedor']) ?>
                                    <?php if (!empty($pv['ruc'])): ?> — RUC:
                                        <?= htmlspecialchars($pv['ruc']) ?>     <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Descripción -->
                    <div class="form-group mb-3">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Descripción</label>
                        <textarea id="descripcion" name="descripcion" class="form-control bg-light border-0" rows="2"
                            style="border-radius: 8px; padding: 12px 15px;"
                            placeholder="Notas de fragancia, características..."></textarea>
                    </div>

                    <!-- Fila 3: Precio + Stock + Stock Mín -->
                    <div class="form-row mb-3">
                        <div class="col-md-4">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Precio (S/) <span
                                    class="text-danger">*</span></label>
                            <input type="number" id="precio" name="precio" step="0.01"
                                class="form-control bg-light border-0" required
                                style="border-radius: 8px; padding: 12px 15px;" placeholder="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Stock Actual <span
                                    class="text-danger">*</span></label>
                            <input type="number" id="stock_actual" name="stock_actual"
                                class="form-control bg-light border-0" required
                                style="border-radius: 8px; padding: 12px 15px;" placeholder="0">
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Stock Mínimo <span
                                    class="text-danger">*</span></label>
                            <input type="number" id="stock_minimo" name="stock_minimo"
                                class="form-control bg-light border-0" required
                                style="border-radius: 8px; padding: 12px 15px;" placeholder="0">
                        </div>
                    </div>

                    <!-- Imagen -->
                    <div class="form-group mb-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Imagen del
                            Producto</label>

                        <div class="btn-group btn-group-toggle d-flex mb-2" data-toggle="buttons">
                            <label class="btn btn-sm btn-outline-primary active w-100">
                                <input type="radio" name="tipo_imagen" value="local" checked> Subir archivo
                            </label>
                            <label class="btn btn-sm btn-outline-primary w-100">
                                <input type="radio" name="tipo_imagen" value="web"> Usar Link (URL)
                            </label>
                        </div>

                        <div id="wrapper-imagen-local">
                            <div class="custom-file" style="border-radius: 8px; overflow: hidden;">
                                <input type="file" id="imagen" name="imagen" accept="image/*" class="custom-file-input">
                                <label class="custom-file-label bg-light border-0" for="imagen">Elegir
                                    archivo...</label>
                            </div>
                        </div>

                        <div id="wrapper-imagen-web" style="display:none;">
                            <input type="text" id="imagen_url_web" name="imagen_url_web"
                                class="form-control bg-light border-0" style="border-radius: 8px;"
                                placeholder="https://ejemplo.com/imagen.jpg">
                        </div>

                        <div class="mt-3 text-center">
                            <div
                                style="width: 150px; height: 150px; border-radius: 12px; overflow: hidden; margin: 0 auto; background: #f1f5f9; border: 2px dashed #cbd5e1; display: flex; align-items: center; justify-content: center;">
                                <img id="imagen-preview" src="assets/img/default_perfume.png"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <small class="text-muted d-block mt-1">Vista previa de la imagen</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end" style="gap: 10px;">
                        <button type="button" class="btn btn-light" data-dismiss="modal"
                            style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Cancelar</button>
                        <button type="submit" class="btn btn-primary shadow-sm"
                            style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Guardar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    document.getElementById("buscarProducto")?.addEventListener("keyup", function () {
        const filtro = this.value.toLowerCase();
        const filas = document.querySelectorAll("#tabla-productos tbody tr");
        filas.forEach(fila => {
            if (fila.innerText.includes("No hay productos")) return;
            fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? "" : "none";
        });
    });
</script>