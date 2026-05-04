<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/ReporteModel.php';

$usuarioModel = new UsuarioModel();
$productoModel = new ProductoModel();
$clienteModel = new ClienteModel();
$reporteModel = new ReporteModel();

$usuariosActivos = $usuarioModel->contarUsuariosActivos();
$totalProductos = $productoModel->contarProductosActivos();
$bajoStock = $productoModel->obtenerBajoStock();
$clientesActivos = $clienteModel->contarClientes();
$topVendidos = $reporteModel->top3ProductosVendidos();
$ventasPorMes = $reporteModel->obtenerVentasPorMes();
$ventasHoy = $reporteModel->ventasDelDia()['ventas_hoy'] ?? 0;
$cantVentasHoy = $reporteModel->cantidadVentasHoy()['cantidad_hoy'] ?? 0;
$productosHoy = $reporteModel->productosVendidosHoy()['productos_hoy'] ?? 0;
$vendedorTopHoy = $reporteModel->vendedorTopHoy()['vendedor'] ?? '---';

$nombre = $_SESSION['nombre'] ?? 'Usuario';
$rol = $_SESSION['rol'] ?? 'Sin rol asignado';
?>

<style>
    /* Soft UI Custom CSS */
    .soft-card {
        background: var(--bg-card, #ffffff);
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        padding: 20px;
        margin-bottom: 20px;
    }

    .soft-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .soft-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .soft-icon-primary {
        background: #e3f2fd;
        color: #1e88e5;
    }

    .soft-icon-success {
        background: #e8f5e9;
        color: #43a047;
    }

    .soft-icon-warning {
        background: #fff8e1;
        color: #ffb300;
    }

    .soft-icon-danger {
        background: #ffebee;
        color: #e53935;
    }

    body.dark-mode .soft-card {
        background: #2a2d3e;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        color: #e0e0e0;
    }

    body.dark-mode .soft-icon-primary {
        background: rgba(30, 136, 229, 0.2);
    }

    body.dark-mode .soft-icon-success {
        background: rgba(67, 160, 71, 0.2);
    }

    body.dark-mode .soft-icon-warning {
        background: rgba(255, 179, 0, 0.2);
    }

    body.dark-mode .soft-icon-danger {
        background: rgba(229, 57, 53, 0.2);
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0;
    }

    .stat-label {
        color: #888;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-soft {
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    .table-soft thead th {
        border: none;
        background: transparent;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
    }

    .table-soft tbody tr {
        background: #f8f9fa;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
        border-radius: 8px;
    }

    body.dark-mode .table-soft tbody tr {
        background: #343b4f;
    }

    .table-soft tbody td {
        border: none;
        vertical-align: middle;
    }

    .table-soft tbody td:first-child {
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
    }

    .table-soft tbody td:last-child {
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
    }

    .badge-soft-danger {
        background: #ffebee;
        color: #e53935;
        border: none;
        padding: 6px 10px;
        border-radius: 6px;
    }

    body.dark-mode .badge-soft-danger {
        background: rgba(229, 57, 53, 0.2);
        color: #ff5252;
    }

    /* Gráficos responsivos */
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
</style>

<div class="content p-4 fade-in-section">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold mb-0">Hola, <?php echo htmlspecialchars($nombre) ?> </h3> <i
                class="bi bi-person-raised-hand"></i>
            <p class="text-muted mb-0">Aquí tienes un resumen de la actividad de hoy</p>
        </div>
    </div>

    <!-- Cards (Soft UI) -->
    <div class="row">
        <!-- Ventas Hoy -->
        <div class="col-lg-3 col-md-6">
            <div class="soft-card d-flex align-items-center">
                <div class="soft-icon soft-icon-primary mr-3">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <p class="stat-label">Ventas del Día</p>
                    <h3 class="stat-value">S/ <?php echo number_format($ventasHoy, 2) ?></h3>
                </div>
            </div>
        </div>

        <!-- Cantidad -->
        <div class="col-lg-3 col-md-6">
            <div class="soft-card d-flex align-items-center">
                <div class="soft-icon soft-icon-success mr-3">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div>
                    <p class="stat-label">Total Transacciones</p>
                    <h3 class="stat-value"><?php echo $cantVentasHoy ?></h3>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="col-lg-3 col-md-6">
            <div class="soft-card d-flex align-items-center">
                <div class="soft-icon soft-icon-warning mr-3">
                    <i class="fas fa-box-open"></i>
                </div>
                <div>
                    <p class="stat-label">Productos Vendidos</p>
                    <h3 class="stat-value"><?php echo $productosHoy ?></h3>
                </div>
            </div>
        </div>

        <!-- Vendedor -->
        <div class="col-lg-3 col-md-6">
            <div class="soft-card d-flex align-items-center">
                <div class="soft-icon soft-icon-danger mr-3">
                    <i class="fas fa-star"></i>
                </div>
                <div style="overflow: hidden;">
                    <p class="stat-label">Vendedor Estrella</p>
                    <h3 class="stat-value"
                        style="font-size: 1.3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <?php echo htmlspecialchars($vendedorTopHoy) ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row">
        <!-- Gráfico de Ventas Mensuales -->
        <div class="col-lg-8 mb-4">
            <div class="soft-card h-100">
                <h5 class="font-weight-bold mb-4">Evolución de Ventas (Anual)</h5>
                <div class="chart-container">
                    <canvas id="ventasChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico Top Productos -->
        <div class="col-lg-4 mb-4">
            <div class="soft-card h-100">
                <h5 class="font-weight-bold mb-4">Top 3 Productos</h5>
                <div class="chart-container" style="height: 250px;">
                    <canvas id="productosChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tablas de Bajo Stock -->
    <div class="row">
        <div class="col-12">
            <div class="soft-card">
                <h5 class="font-weight-bold text-danger mb-4"><i class="fas fa-exclamation-triangle"></i> Atención:
                    Productos con Bajo Stock</h5>

                <div class="table-responsive">
                    <table class="table table-soft table-borderless text-center w-100">
                        <thead>
                            <tr>
                                <th class="text-left">Producto</th>
                                <th>Categoría</th>
                                <th>Stock Actual</th>
                                <th>Mínimo Requerido</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bajoStock)): ?>
                                <?php foreach ($bajoStock as $p): ?>
                                    <tr>
                                        <td class="font-weight-bold text-left"><?php echo htmlspecialchars($p['nombre']) ?></td>
                                        <td><?php echo htmlspecialchars($p['categoria_nombre']) ?></td>
                                        <td>
                                            <span class="badge badge-soft-danger">
                                                <i class="fas fa-arrow-down mr-1"></i> <?php echo $p['stock'] ?> unds
                                            </span>
                                        </td>
                                        <td class="text-muted"><?php echo $p['stock_minimo'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4">Todo el inventario está en niveles óptimos 🎉
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
    // Datos PHP a JS
    const ventasMensualesData = <?php echo json_encode($ventasPorMes); ?>;
    const topProductosData = <?php echo json_encode($topVendidos); ?>;

    // Colores para el tema
    const isDark = document.body.classList.contains('dark-mode');
    const textColor = isDark ? '#e0e0e0' : '#4a5568';
    const gridColor = isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.05)';

    Chart.defaults.color = textColor;
    Chart.defaults.font.family = "'Inter', sans-serif";

    // --- Gráfico de Líneas (Ventas) ---
    const ctxVentas = document.getElementById('ventasChart').getContext('2d');
    const mesesNombres = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];

    let labelsVentas = [];
    let dataVentas = [];

    if (ventasMensualesData && ventasMensualesData.length > 0) {
        ventasMensualesData.forEach(item => {
            labelsVentas.push(mesesNombres[item.mes - 1]);
            dataVentas.push(parseFloat(item.total_ventas));
        });
    } else {
        labelsVentas = ["Ene", "Feb", "Mar"];
        dataVentas = [0, 0, 0];
    }

    const gradientVentas = ctxVentas.createLinearGradient(0, 0, 0, 300);
    gradientVentas.addColorStop(0, 'rgba(30,136,229,0.4)');
    gradientVentas.addColorStop(1, 'rgba(30,136,229,0.0)');

    new Chart(ctxVentas, {
        type: 'line',
        data: {
            labels: labelsVentas,
            datasets: [{
                label: 'Ingresos (S/)',
                data: dataVentas,
                borderColor: '#1e88e5',
                backgroundColor: gradientVentas,
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#1e88e5',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: isDark ? 'rgba(0,0,0,0.8)' : 'rgba(255,255,255,0.9)',
                    titleColor: isDark ? '#fff' : '#000',
                    bodyColor: isDark ? '#fff' : '#000',
                    borderColor: 'rgba(0,0,0,0.1)',
                    borderWidth: 1,
                    padding: 10,
                    displayColors: false,
                    callbacks: {
                        label: function (context) {
                            return 'S/ ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: gridColor, drawBorder: false },
                    ticks: {
                        callback: function (value) { return 'S/ ' + value; }
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // --- Gráfico Doughnut (Top Productos) ---
    const ctxProd = document.getElementById('productosChart').getContext('2d');
    let labelsProd = [];
    let dataProd = [];

    if (topProductosData && topProductosData.length > 0) {
        topProductosData.forEach(item => {
            labelsProd.push(item.nombre);
            dataProd.push(parseInt(item.ventas));
        });
    } else {
        labelsProd = ["Sin datos"];
        dataProd = [1];
    }

    const colors = ['#e94560', '#ffb300', '#43a047'];

    new Chart(ctxProd, {
        type: 'doughnut',
        data: {
            labels: labelsProd,
            datasets: [{
                data: dataProd,
                backgroundColor: colors,
                borderWidth: 2,
                borderColor: isDark ? '#2a2d3e' : '#fff',
                hoverOffset: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: isDark ? 'rgba(0,0,0,0.8)' : 'rgba(255,255,255,0.9)',
                    titleColor: isDark ? '#fff' : '#000',
                    bodyColor: isDark ? '#fff' : '#000',
                    borderColor: 'rgba(0,0,0,0.1)',
                    borderWidth: 1,
                    displayColors: false,
                    callbacks: {
                        label: function (context) {
                            return context.parsed + ' ventas';
                        }
                    }
                }
            }
        }
    });
})();
</script>