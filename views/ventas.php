<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/VentaModel.php';
require_once __DIR__ . '/../controllers/VentaController.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';

$controller = new VentaController();
$ventaModel = new VentaModel();
$tokenCsrf = asegurarTokenCsrf();

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'buscarClienteBD') {
        exigirSesionJson();
        $controller->buscarClienteBD($_GET['documento']);
        exit;
    }
    if ($_GET['action'] === 'crearClienteAuto') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->crearClienteAuto(
            $_POST['documento'] ?? '',
            $_POST['nombre'] ?? '',
            $_POST['direccion'] ?? null,
            $_POST['telefono'] ?? null,
            $_POST['correo'] ?? null
        );
        exit;
    }
    if ($_GET['action'] === 'correlativo') {
        exigirSesionJson();
        $controller->obtenerCorrelativo($_GET['tipo']);
        exit;
    }
    if ($_GET['action'] === 'guardar') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->guardarVenta($_POST);
        exit;
    }
    if ($_GET['action'] === 'detalle') {
        exigirSesionJson();
        $controller->obtenerDetalleVenta($_GET['id']);
        exit;
    }
    if ($_GET['action'] === 'pagarCuota') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->pagarCuota($_POST['id_cuota']);
        exit;
    }
    if ($_GET['action'] === 'anular') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->anularVenta($_POST['id'] ?? 0);
        exit;
    }
    if ($_GET['action'] === 'obtenerVenta') {
        exigirSesionJson();
        $controller->obtenerVenta($_GET['id']);
        exit;
    }
    if ($_GET['action'] === 'listar') {
        exigirSesionJson();
        header('Content-Type: application/json');
        echo json_encode($controller->getVentas());
        exit;
    }
    if ($_GET['action'] === 'validarSupervisor') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->validarSupervisor($_POST['clave']);
        exit;
    }
    if ($_GET['action'] === 'guardarEdicion') {
        exigirSesionJson();
        exigirPostConCsrf();
        $controller->guardarEdicion($_POST);
        exit;
    }
}

if (!isset($ventas)) {
    $ventas = $controller->getVentas();
}

if (isset($_GET['action']) && $_GET['action'] === 'ticket') {
    $id = $_GET['id'];
    $venta = $ventaModel->obtenerVentaPorId($id);
    $detalles = $ventaModel->obtenerDetalleVenta2($id);
    ?>
    <h3 class="text-center">MI TIENDA</h3>
    <p class="text-center">Ticket N° <?= $venta['id_venta'] ?></p>
    <p class="text-center"><strong>Fecha:</strong> <?= $venta['fecha'] ?></p>
    <hr>
    <h6><strong>Detalle</strong></h6>
    <?php foreach ($detalles as $d): ?>
        <div style="display:flex; justify-content:space-between;">
            <span><?= $d['cantidad'] ?> x <?= $d['nombre_producto'] ?></span>
            <span>S/ <?= number_format($d['subtotal'], 2) ?></span>
        </div>
    <?php endforeach; ?>
    <hr>
    <p style="font-weight:bold; display:flex; justify-content:space-between;">
        <span>Total:</span>
        <span>S/ <?= number_format($venta['total'], 2) ?></span>
    </p>
    <hr>
    <p class="text-center">¡Gracias por su compra!</p>
    <?php
    exit;
}
?>

<div class="content p-4 fade-in-section">
    <div class="card soft-card">
        <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-shopping-cart text-primary mr-2"></i> Gestión de Ventas
            </h4>
            <button id="btn-crear" class="btn btn-primary shadow-sm" style="border-radius: 8px; font-weight: 600;"
                data-toggle="modal" data-target="#modal-venta">
                <i class="fas fa-plus mr-1"></i> Nueva Venta
            </button>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <div class="input-group shadow-sm" style="max-width: 300px; border-radius: 8px; overflow: hidden;">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" id="buscarVenta" class="form-control bg-light border-0"
                        placeholder="Buscar venta..." style="box-shadow: none;">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-borderless text-center" id="tabla-ventas"
                    style="border-radius: 8px; overflow: hidden; min-width: 1200px;">
                    <thead class="bg-light text-muted text-uppercase" style="font-size: 0.85rem;">
                        <tr>
                            <th class="py-3">N° Doc</th>
                            <th class="py-3 text-left">Cliente</th>
                            <th class="py-3 text-left">Vendedor</th>
                            <th class="py-3">Fecha</th>
                            <th class="py-3">Total</th>
                            <th class="py-3">Pago</th>
                            <th class="py-3">Deuda</th>
                            <th class="py-3" style="width: 150px;">Progreso</th>
                            <th class="py-3">Estado</th>
                            <th class="py-3 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        <?php foreach ($ventas as $v): ?>
                            <tr id="fila-venta-<?= $v['id_venta'] ?>" style="border-bottom: 1px solid #f1f5f9;">
                                <td class="align-middle font-weight-bold text-dark">
                                    #<?= htmlspecialchars($v['nro_documento']) ?></td>
                                <td class="align-middle text-left">
                                    <div class="text-truncate" style="max-width: 200px;">
                                        <?= htmlspecialchars($v['cliente']) ?>
                                    </div>
                                </td>
                                <td class="align-middle text-left text-muted">
                                    <div class="text-truncate" style="max-width: 150px;">
                                        <?= htmlspecialchars($v['vendedor']) ?>
                                    </div>
                                </td>
                                <td class="align-middle text-secondary"><?= htmlspecialchars($v['fecha']) ?></td>
                                <td class="align-middle font-weight-bold text-success">S/
                                    <?= number_format($v['total'], 2) ?>
                                </td>
                                <td class="align-middle text-secondary"><span
                                        class="badge badge-light border border-secondary px-2 py-1"><?= htmlspecialchars($v['forma_pago']) ?></span>
                                </td>

                                <td class="col-deuda align-middle font-weight-bold text-danger">
                                    <?php if ($v['forma_pago'] == 'CREDITO'): ?>
                                        S/ <?= number_format($v['deuda_total'], 2) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-progreso align-middle">
                                    <?php $forma = strtoupper(trim(str_replace(['Á', 'É', 'Í', 'Ó', 'Ú'], ['A', 'E', 'I', 'O', 'U'], $v['forma_pago']))); ?>
                                    <?php if ($forma === 'CREDITO'): ?>
                                        <?php
                                        $texto = $v['progreso_credito'] ?: '0/' . $v['num_cuotas'];
                                        $partes = explode('/', $texto);
                                        $pagadas = intval($partes[0] ?? 0);
                                        $total = intval($partes[1] ?? 0);
                                        $porcentaje = ($total > 0) ? round(($pagadas / $total) * 100) : 0;
                                        ?>
                                        <div class="d-flex flex-column align-items-center" style="min-width: 100px;">
                                            <span class="badge badge-info mb-1 text-center"
                                                style="font-size: 0.8rem; border-radius: 6px;"><?= $texto ?> Cuotas</span>
                                            <div class="progress w-100"
                                                style="height: 6px; border-radius: 3px; background-color: #f1f5f9;">
                                                <div class="progress-bar bg-info" role="progressbar"
                                                    style="width: <?= $porcentaje ?>%; border-radius: 3px;"></div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-estado align-middle">
                                    <?php if ($v['forma_pago'] === 'CONTADO'): ?>
                                        <span class="badge badge-success px-2 py-1"
                                            style="background: #e8f5e9; color: #43a047; border-radius: 6px;">Pagada</span>
                                    <?php elseif ($v['estado_credito'] === 'ANULADA'): ?>
                                        <span class="badge badge-danger px-2 py-1"
                                            style="background: #ffebee; color: #e53935; border-radius: 6px;">Anulada</span>
                                    <?php elseif ($v['estado_credito'] === 'PENDIENTE'): ?>
                                        <span class="badge badge-warning px-2 py-1"
                                            style="background: #fff3cd; color: #f59e0b; border-radius: 6px;">Pendiente</span>
                                    <?php elseif ($v['estado_credito'] === 'PARCIAL'): ?>
                                        <span class="badge badge-info px-2 py-1"
                                            style="background: #e0f2fe; color: #0284c7; border-radius: 6px;">Parcial</span>
                                    <?php elseif ($v['estado_credito'] === 'PAGADO'): ?>
                                        <span class="badge badge-success px-2 py-1"
                                            style="background: #e8f5e9; color: #43a047; border-radius: 6px;">Pagada</span>
                                    <?php else: ?>
                                        <span class="badge badge-light text-secondary">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-acciones align-middle">
                                    <div class="d-flex justify-content-center" style="gap: 5px;">
                                        <button class="btn btn-sm btn-light text-info btn-detalle shadow-sm"
                                            style="border-radius: 6px;" data-id="<?= $v['id_venta'] ?>" title="Detalle">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <?php if ($v['estado_credito'] !== 'ANULADA' && $v['estado_credito'] !== 'PAGADO' && $v['forma_pago'] !== 'CONTADO'): ?>
                                            <button class="btn btn-sm btn-light text-success btn-pagar shadow-sm"
                                                style="border-radius: 6px;" data-id="<?= $v['id_venta'] ?>" title="Pagar Cuota">
                                                <i class="fas fa-dollar-sign"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-light text-muted shadow-sm"
                                                style="border-radius: 6px;" disabled>
                                                <i class="fas fa-dollar-sign"></i>
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($v['estado_credito'] !== 'ANULADA' && $v['estado_credito'] !== 'PAGADO'): ?>
                                            <button class="btn btn-sm btn-light text-danger btn-anular shadow-sm"
                                                style="border-radius: 6px;" data-id="<?= $v['id_venta'] ?>" title="Anular">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-light text-muted shadow-sm"
                                                style="border-radius: 6px;" disabled>
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        <?php endif; ?>

                                        <button class="btn btn-sm btn-light text-secondary btn-ticket shadow-sm"
                                            style="border-radius: 6px;" data-id="<?= $v['id_venta'] ?>"
                                            title="Imprimir Ticket">
                                            <i class="fas fa-receipt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nueva Venta — Ampliado -->
<div class="modal fade" data-backdrop="false" id="modal-venta" tabindex="-1" aria-hidden="true"
    style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width: 88%; margin: 1.5rem auto;">
        <div class="modal-content border-0 shadow-lg"
            style="border-radius: 16px; min-height: 80vh; min-width:fit-content;">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark"><i
                        class="fas fa-shopping-basket text-primary mr-2"></i> Registrar Venta</h5>
                <button type="button" class="close text-muted" data-dismiss="modal"
                    style="font-size: 1.5rem;">&times;</button>
            </div>
            <div class="modal-body px-4 py-3">
                <div class="row">
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">DNI/RUC del
                            Cliente</label>
                        <div class="input-group">
                            <input type="text" id="venta-dni" class="form-control bg-light border-0"
                                placeholder="DNI o RUC" style="border-radius: 8px 0 0 8px; height: 48px;">
                            <div class="input-group-append">
                                <button class="btn btn-info" id="btn-buscar-dni" style="border-radius: 0 8px 8px 0;">
                                    <i class="fas fa-search"></i> Buscar
                                </button>
                            </div>
                        </div>
                        <button class="btn btn-light text-primary btn-sm mt-2" id="btn-sin-cliente"
                            style="border-radius: 6px; font-weight: 600;">
                            <i class="fas fa-user-slash mr-1"></i> Venta sin cliente
                        </button>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Nombre Cliente</label>
                        <input type="text" id="venta-nombre" class="form-control bg-light border-0" readonly
                            style="border-radius: 8px;">
                        <input type="hidden" id="venta-id-cliente">
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Vendedor</label>
                        <input type="text" class="form-control bg-light border-0" value="<?= $_SESSION['nombre'] ?>"
                            readonly style="border-radius: 8px; height: 48px;">
                    </div>
                </div>

                <!-- Campos adicionales para registro de nuevo cliente (se muestran si el cliente no existe) -->
                <div id="section-nuevo-cliente" class="row mt-3" style="display: none;">
                    <div class="col-md-12">
                        <div class="alert alert-info py-2" style="font-size: 0.85rem; border-radius: 8px;">
                            <i class="fas fa-info-circle mr-2"></i> El cliente no está registrado. Complete los datos
                            para crearlo automáticamente.
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.8rem;">Dirección</label>
                        <input type="text" id="venta-nuevo-direccion" class="form-control bg-light border-0"
                            placeholder="Dirección del cliente" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.8rem;">Teléfono</label>
                        <input type="text" id="venta-nuevo-telefono" class="form-control bg-light border-0"
                            placeholder="Teléfono" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.8rem;">Correo (Opcional)</label>
                        <input type="email" id="venta-nuevo-correo" class="form-control bg-light border-0"
                            placeholder="Correo electrónico" style="border-radius: 8px;">
                    </div>
                </div>

                <hr class="my-4 border-light">

                <div class="row">
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Tipo Comprobante</label>
                        <select id="venta-comprobante" class="form-control bg-light border-0"
                            style="border-radius: 8px; height: 48px;">
                            <option value="" selected disabled>Seleccione Comprobante</option>
                            <option value="FACTURA">Factura F001</option>
                            <option value="BOLETA">Boleta B001</option>
                            <option value="NOTA">Nota N001</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">N° Documento</label>
                        <input type="text" id="venta-nro-doc" class="form-control bg-light border-0" readonly
                            style="border-radius: 8px;">
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Forma de Pago</label>
                        <div class="input-group">
                            <select id="venta-forma" class="form-control bg-light border-0"
                                style="border-radius: 8px; height: 48px;">
                                <option value="CONTADO">Contado</option>
                                <option value="CREDITO">Crédito</option>
                            </select>
                            <div class="ml-3 d-flex align-items-center">
                                <input type="checkbox" id="venta-credito"
                                    style="transform: scale(1.3); margin-right:8px;">
                                <label for="venta-credito" class="mb-0 text-muted font-weight-bold">¿Crédito?</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="section-credito"
                    style="display:none; background: #f8fafc; padding: 20px; border-radius: 12px; margin-top: 20px;">
                    <div class="row">
                        <div class="col-md-2">
                            <label class="text-muted font-weight-bold" style="font-size: 0.85rem;">Pago Inicial</label>
                            <input type="number" id="venta-pago-inicial"
                                class="form-control bg-white border-0 shadow-sm" value="0" style="border-radius: 8px;">
                        </div>
                        <div class="col-md-2">
                            <label class="text-muted font-weight-bold" style="font-size: 0.85rem;">N° Cuotas</label>
                            <input type="number" id="venta-cuotas" class="form-control bg-white border-0 shadow-sm"
                                value="1" min="1" max="24" style="border-radius: 8px;">
                        </div>
                        <div class="col-md-3">
                            <label class="text-muted font-weight-bold" style="font-size: 0.85rem;">Intereses
                                (10%)</label>
                            <select id="venta-intereses" class="form-control bg-white border-0 shadow-sm"
                                style="border-radius: 8px;">
                                <option value="SI">Sí, aplicar 10%</option>
                                <option value="NO" selected>No, sin intereses</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="text-muted font-weight-bold" style="font-size: 0.85rem;">Intervalo</label>
                            <select id="venta-periodicidad" class="form-control bg-white border-0 shadow-sm"
                                style="border-radius: 8px;">
                                <option value="MENSUAL">Mensual</option>
                                <option value="QUINCENAL">Quincenal</option>
                                <option value="SEMANAL">Semanal</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="text-muted font-weight-bold" style="font-size: 0.85rem;">Fecha 1°
                                Cuota</label>
                            <input type="date" id="venta-fecha-inicio" class="form-control bg-white border-0 shadow-sm"
                                style="border-radius: 8px;">
                        </div>
                    </div>
                    <table class="table table-borderless table-sm mt-3 text-center" id="tabla-cuotas"
                        style="background: white; border-radius: 8px; overflow: hidden;">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th>#</th>
                                <th>Fecha</th>
                                <th>Monto</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <hr class="my-4 border-light">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-info shadow-sm" id="btn-productos"
                        style="border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-box-open mr-1"></i> Añadir Productos
                    </button>
                    <div id="total-container" class="text-right">
                        <h3 class="font-weight-bold text-success mb-0">Total: S/ <span id="venta-total">0.00</span></h3>
                    </div>
                </div>

                <div class="table-responsive" style="border-radius: 8px; border: 1px solid #f1f5f9;">
                    <table class="table table-hover table-borderless mb-0 text-center" id="tabla-productos">
                        <thead class="bg-light text-muted text-uppercase" style="font-size: 0.85rem;">
                            <tr>
                                <th class="py-2">ID</th>
                                <th class="py-2 text-left">Producto</th>
                                <th class="py-2">Stock</th>
                                <th class="py-2" style="width: 100px;">Cant.</th>
                                <th class="py-2" style="width: 120px;">Precio</th>
                                <th class="py-2" style="width: 100px;">Desc.</th>
                                <th class="py-2 text-success font-weight-bold">Subtotal</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button class="btn btn-light" data-dismiss="modal"
                    style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Cancelar</button>
                <button class="btn btn-primary shadow-sm" id="btn-guardar-venta"
                    style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Guardar Venta</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Buscar Productos -->
<div class="modal fade" id="modal-productos" data-backdrop="false" tabindex="-1"
    style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark"><i class="fas fa-search text-primary mr-2"></i>
                    Buscar Productos</h5>
                <button class="close text-muted" data-dismiss="modal" style="font-size: 1.5rem;">&times;</button>
            </div>
            <div class="modal-body px-4 py-3">
                <div class="input-group shadow-sm mb-3" style="border-radius: 8px; overflow: hidden;">
                    <input type="text" id="buscarProductoVenta" class="form-control bg-light border-0"
                        placeholder="Buscar por nombre...">
                    <div class="input-group-append">
                        <button class="btn btn-primary border-0"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="table-responsive" style="max-height: 40vh; overflow-y: auto;">
                    <table class="table table-hover table-borderless text-center" id="tabla-buscar-productos">
                        <thead class="bg-light text-muted" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th>ID</th>
                                <th class="text-left">Producto</th>
                                <th>Stock</th>
                                <th>Precio</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rest of original modals kept functional but visually modernized via soft-card classes inherited -->
<div class="modal fade" data-backdrop="false" id="modal-detalle" tabindex="-1"
    style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark">Detalle de Venta</h5>
                <button class="close text-muted" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body px-4 py-3" id="detalle-body"></div>
        </div>
    </div>
</div>

<div class="modal fade" data-backdrop="false" id="modal-cuotas" tabindex="-1"
    style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; min-width: fit-content;">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title font-weight-bold text-dark">Cuotas de la Venta</h5>
                <button class="close text-muted" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body px-4 py-3">
                <input type="hidden" id="cuotas-id-venta">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless text-center">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th>#</th>
                                <th>Fecha</th>
                                <th>Monto</th>
                                <th>Pagado</th>
                                <th>Saldo</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-cuotas-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Venta -->
<div class="modal fade" id="modal-editar-venta" data-backdrop="false" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-xl modal-venta-grande" style="max-width:95% !important;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; padding: 20px 25px;">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title font-weight-bold text-dark"><i class="fas fa-edit text-warning mr-2"></i> Editar
                    Venta</h5>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body px-4 py-3">
                <input type="hidden" id="edit-id-venta">

                <h5 class="mb-3 font-weight-bold text-dark" style="font-size: 1.1rem;">Datos Principales</h5>

                <div class="form-row mb-3">
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Cliente</label>
                        <input type="text" id="edit-cliente" class="form-control bg-light border-0" readonly
                            style="border-radius: 8px;">
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Vendedor</label>
                        <input type="text" id="edit-vendedor" class="form-control bg-light border-0" readonly
                            style="border-radius: 8px;">
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Forma de pago</label>
                        <select id="edit-forma" class="form-control bg-light border-0" style="border-radius: 8px;">
                            <option value="CONTADO">Contado</option>
                            <option value="CREDITO">Crédito</option>
                        </select>
                    </div>
                </div>

                <div class="form-row mb-4">
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Comprobante</label>
                        <input type="text" id="edit-comprobante" class="form-control bg-light border-0" readonly
                            style="border-radius: 8px;">
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">N° Documento</label>
                        <input type="text" id="edit-nro-doc" class="form-control bg-light border-0"
                            style="border-radius: 8px;">
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted font-weight-bold" style="font-size: 0.9rem;">Pago Inicial</label>
                        <input type="number" id="edit-pago-inicial" class="form-control bg-light border-0" min="0"
                            value="0" style="border-radius: 8px;">
                    </div>
                </div>

                <hr class="border-light my-4">

                <!-- PRODUCTOS -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-weight-bold text-dark m-0" style="font-size: 1.1rem;">Productos</h5>
                    <button class="btn btn-success btn-sm shadow-sm" id="btn-editar-agregar-producto"
                        style="border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-plus mr-1"></i> Agregar Producto
                    </button>
                </div>

                <div class="table-responsive" style="border-radius: 8px; border: 1px solid #f1f5f9;">
                    <table class="table table-hover table-borderless text-center mb-0" id="tabla-editar-productos">
                        <thead class="bg-light text-muted" style="font-size: 0.85rem;">
                            <tr>
                                <th class="text-left">Producto</th>
                                <th width="80">Cant</th>
                                <th width="120">Precio</th>
                                <th width="120">Desc.</th>
                                <th width="120">Subtotal</th>
                                <th width="50">Acción</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <!-- TOTAL -->
                <div class="text-right mt-3 mb-4">
                    <h4 class="font-weight-bold text-success m-0">Total Venta: S/ <span id="edit-total">0.00</span></h4>
                </div>

                <hr class="border-light my-4">

                <!-- CUOTAS -->
                <div id="seccion-editar-cuotas">
                    <h5 class="font-weight-bold text-dark mb-3" style="font-size: 1.1rem;">Cuotas</h5>
                    <div class="table-responsive" style="border-radius: 8px; border: 1px solid #f1f5f9;">
                        <table class="table table-hover table-borderless text-center mb-0" id="tabla-editar-cuotas">
                            <thead class="bg-light text-muted" style="font-size: 0.85rem;">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Fecha</th>
                                    <th>Monto</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button class="btn btn-light" data-dismiss="modal"
                    style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">
                    <i class="fas fa-times mr-1"></i> Cerrar
                </button>
                <button class="btn btn-success shadow-sm" id="btn-guardar-edicion"
                    style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">
                    <i class="fas fa-save mr-1"></i> Guardar Cambios
                </button>
            </div>
        </div>
    </div>
</div>



<style>
    .modal-venta-grande .modal-content {
        height: 90vh !important;
        overflow-y: auto !important;
    }

    .modal-dialog-centered {
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }
</style>


<script>
    // Prevent double binding by placing listener inside a function scope or using .off()
    $(document).off("click", ".btn-ticket").on("click", ".btn-ticket", async function (e) {
        const id = $(this).data("id");
        const res = await fetch(`views/ventas.php?action=ticket&id=${id}`);
        const html = await res.text();

        // Abrir ventana nueva para impresión limpia
        const printWin = window.open('', '_blank', 'width=450,height=600');
        printWin.document.write(`
            <html>
                <head>
                    <title>Imprimir Ticket</title>
                    <style>
                        body { font-family: 'Courier New', monospace; padding: 20px; font-size: 14px; }
                        .text-center { text-align: center; }
                        hr { border: 0; border-top: 1px dashed #000; margin: 10px 0; }
                    </style>
                </head>
                <body>
                    ${html}
                    <script>
                        window.onload = function() {
                            window.print();
                            window.onafterprint = function() { window.close(); };
                            setTimeout(function() { window.close(); }, 5000);
                        };
                    <\/script>
                </body>
            </html>
        `);
        printWin.document.close();
    });
</script>