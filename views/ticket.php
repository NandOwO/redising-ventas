<?php
require_once __DIR__ . '/../controllers/VentaController.php';
require_once __DIR__ . '/../models/VentaModel.php';

$id = $_GET['id'] ?? 0;
if (!$id) die("Venta no encontrada");

$ventaModel = new VentaModel();
$data = $ventaModel->obtenerDetalleVenta($id);

if (!$data || !$data['venta']) die("Venta no encontrada");

$v = $data['venta'];
$detalle = $data['detalle'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ticket - <?= $v['nro_documento'] ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 12px; margin: 0; padding: 10px; width: 80mm; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .header { margin-bottom: 10px; border-bottom: 1px dashed #000; padding-bottom: 5px; }
        .footer { margin-top: 10px; border-top: 1px dashed #000; padding-top: 5px; text-align: center; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th { text-align: left; border-bottom: 1px solid #000; }
        .total-box { margin-top: 10px; font-weight: bold; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">Imprimir Ticket</button>
        <button onclick="window.close()">Cerrar</button>
    </div>

    <div class="text-center header">
        <h3 style="margin:0;">PERFUMERÍA LUXE</h3>
        <p style="margin:5px 0;">RUC: 20123456789<br>Av. Las Fragancias 123 - Lima</p>
    </div>

    <div class="info">
        <p><strong><?= $v['tipo_comprobante'] ?>:</strong> <?= $v['nro_documento'] ?></p>
        <p><strong>Fecha:</strong> <?= $v['fecha'] ?></p>
        <p><strong>Cliente:</strong> <?= $v['cliente'] ?></p>
        <p><strong>Vendedor:</strong> <?= $v['vendedor'] ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Desc.</th>
                <th class="text-center">Cant</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detalle as $d): ?>
                <tr>
                    <td><?= $d['nombre_producto'] ?></td>
                    <td class="text-center"><?= $d['cantidad'] ?></td>
                    <td class="text-right">S/ <?= number_format($d['subtotal'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-right total-box">
        <p>SUBTOTAL: S/ <?= number_format($v['total'] / 1.18, 2) ?></p>
        <p>IGV (18%): S/ <?= number_format($v['total'] - ($v['total'] / 1.18), 2) ?></p>
        <h2 style="margin:0;">TOTAL: S/ <?= number_format($v['total'], 2) ?></h2>
    </div>

    <div class="footer">
        <p>¡Gracias por su compra!<br>Vuelva pronto.</ p>
        <p>Este documento no tiene valor tributario en entorno de prueba.</p>
    </div>
</body>
</html>
