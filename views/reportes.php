<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../controllers/ReporteController.php';
require_once __DIR__ . '/../models/ReporteModel.php';
require_once __DIR__ . '/../controllers/SecurityHelper.php';

$controller = new ReporteController();
$reporteModel = new ReporteModel();

if (isset($_GET['action'])) {
    exigirSesionJson();

    if ($_GET['action'] === 'bajoStock') {
        header('Content-Type: application/json');
        echo json_encode($reporteModel->obtenerBajoStock());
        exit;
    }

    if ($_GET['action'] === 'topVendidos') {
        header('Content-Type: application/json');
        echo json_encode($reporteModel->topProductosVendidos());
        exit;
    }

    if ($_GET['action'] === 'exportTopExcel') { $controller->exportTopExcel(); }
    if ($_GET['action'] === 'exportTopPDF') { $controller->exportTopPDF(); }
    if ($_GET['action'] === 'export_bajo_excel') { $controller->export_bajo_excel(); }
    if ($_GET['action'] === 'export_bajo_pdf') { $controller->export_bajo_pdf(); }

    if ($_GET['action'] === 'vendedorTop') {
        header('Content-Type: application/json');
        echo json_encode($reporteModel->vendedorTop());
        exit;
    }

    if ($_GET['action'] === 'ventasPorMes') {
        header('Content-Type: application/json');
        echo json_encode($reporteModel->obtenerVentasPorMes());
        exit;
    }

    if ($_GET['action'] === 'top3') {
        header('Content-Type: application/json');
        echo json_encode($reporteModel->top3ProductosVendidos());
        exit;
    }
}
?>

<div class="content p-4 fade-in-section">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="font-weight-bold text-dark mb-1"><i class="fas fa-chart-line text-primary mr-2"></i> Dashboard de Reportes</h3>
            <p class="text-muted mb-0">Visualiza métricas clave y el estado general de las ventas y el inventario</p>
        </div>
    </div>

    <div class="row" id="contenedor-reportes">
        <!-- VENDEDOR CON MÁS VENTAS -->
        <div class="col-md-12 mb-4">
            <div class="card soft-card border-0" style="background: linear-gradient(135deg, #e0e7ff 0%, #ffffff 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-white shadow-sm mr-3" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-trophy text-warning" style="font-size: 1.5rem;"></i>
                        </div>
                        <h4 class="font-weight-bold text-dark m-0" style="color:#0066ff;">Mejor Vendedor del Mes</h4>
                    </div>

                    <div class="table-responsive bg-white shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <table class="table table-hover table-borderless text-center m-0">
                            <thead class="bg-light text-muted text-uppercase" style="font-size: 0.85rem;">
                                <tr>
                                    <th class="py-3 text-left pl-4">Vendedor</th>
                                    <th class="py-3">Cantidad Vendida</th>
                                    <th class="py-3 pr-4">Total Ingresado</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-vendedor">
                                <tr><td colspan="3" class="text-muted py-4"><i class="fas fa-spinner fa-spin mr-2"></i> Cargando...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOP 5 PRODUCTOS MÁS VENDIDOS -->
        <div class="col-md-6 mb-4">
            <div class="card soft-card border-0 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-light mr-3" style="width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-star text-success"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark m-0">Top Productos</h5>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm text-muted dropdown-toggle shadow-sm" type="button" data-toggle="dropdown" style="border-radius: 6px;">
                                Exportar
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius: 8px;">
                                <a class="dropdown-item text-danger" href="#" onclick="exportarPDF('top')"><i class="fas fa-file-pdf mr-2"></i>Descargar PDF</a>
                                <a class="dropdown-item text-success" href="#" onclick="exportarExcel('top')"><i class="fas fa-file-excel mr-2"></i>Descargar Excel</a>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive border" style="border-radius: 12px; border-color: #f1f5f9 !important;">
                        <table class="table table-hover table-borderless text-center m-0" id="tablaReportes">
                            <thead class="bg-light text-muted text-uppercase" style="font-size: 0.8rem;">
                                <tr>
                                    <th class="py-3 pl-3">ID</th>
                                    <th class="py-3 text-left">Producto</th>
                                    <th class="py-3">Cant.</th>
                                    <th class="py-3 pr-3">Ingresos</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-top-vendidos">
                                <tr><td colspan="4" class="text-muted py-4"><i class="fas fa-spinner fa-spin mr-2"></i> Cargando...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCTOS CON BAJO STOCK -->
        <div class="col-md-6 mb-4">
            <div class="card soft-card border-0 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-light mr-3" style="width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-exclamation-triangle text-danger"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark m-0">Stock Crítico</h5>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm text-muted dropdown-toggle shadow-sm" type="button" data-toggle="dropdown" style="border-radius: 6px;">
                                Exportar
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius: 8px;">
                                <a class="dropdown-item text-danger" href="#" onclick="exportarPDF('bajo')"><i class="fas fa-file-pdf mr-2"></i>Descargar PDF</a>
                                <a class="dropdown-item text-success" href="#" onclick="exportarExcel('bajo')"><i class="fas fa-file-excel mr-2"></i>Descargar Excel</a>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive border" style="border-radius: 12px; border-color: #f1f5f9 !important;">
                        <table class="table table-hover table-borderless text-center m-0" id="tablaBajoStock">
                            <thead class="bg-light text-muted text-uppercase" style="font-size: 0.8rem;">
                                <tr>
                                    <th class="py-3 pl-3">ID</th>
                                    <th class="py-3 text-left">Producto</th>
                                    <th class="py-3">Stock</th>
                                    <th class="py-3 pr-3">Mínimo</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-bajo-stock">
                                <tr><td colspan="4" class="text-muted py-4"><i class="fas fa-spinner fa-spin mr-2"></i> Cargando...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


