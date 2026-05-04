<?php
require_once (__DIR__ . '/../models/ReporteModel.php');

class ReporteController {

    private $reporteModel;

    public function __construct() {
        $this->reporteModel = new ReporteModel();
    }

    
    public function obtenerBajoStock() {
        header('Content-Type: application/json');
        echo json_encode($this->reporteModel->obtenerBajoStock());
        exit;
    }

    public function obtenerTopVendidos() {
        header('Content-Type: application/json');
        echo json_encode($this->reporteModel->topProductosVendidos());
        exit;
    }

    public function exportTopPDF() {
        $data = $this->reporteModel->topProductosVendidos();

        header("Content-Type: text/html");
        header("Content-Disposition: inline; filename=top_vendidos.pdf");

        echo "
        <html>
        <head>
        <style>
            body { font-family: Arial; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border:1px solid #000; padding:6px; }
        </style>
        </head>
        <body>
        <h2>Top 5 Productos Más Vendidos</h2>
        <table>
        <tr>
            <th>ID</th><th>Producto</th><th>Cantidad</th><th>Ingresos</th>
        </tr>";

        foreach ($data as $d) {
            echo "
            <tr>
            <td>{$d['id']}</td>
            <td>{$d['nombre']}</td>
            <td>{$d['cantidad_vendida']}</td>
            <td>{$d['ingresos']}</td>
           </tr>";
        }

        echo "
        </table>

        <script>
            window.print();
        </script>
        </body>
        </html>";

        exit;
    }

    public function exportTopExcel() {
        $data = $this->reporteModel->topProductosVendidos();
 
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=top_vendidos.xls");

        echo "
            <table border='1'>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Cantidad Vendida</th>
                <th>Ingresos</th>
            </tr>
        ";

        foreach ($data as $d) {
        echo "
            <tr>
                <td>{$d['id']}</td>
                <td>{$d['nombre']}</td>
                <td>{$d['cantidad_vendida']}</td>
                <td>{$d['ingresos']}</td>
            </tr>
            ";
        }

        echo "</table>";
        exit;
    }


    public function export_bajo_excel() {
        $data = $this->reporteModel->obtenerBajoStock();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=bajo_stock.xls");

        echo "
            <table border='1'>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Stock Actual</th>
                <th>Stock Mínimo</th>
                <th>Categoría</th>
            </tr>
        ";

        foreach ($data as $d) {
            echo "
            <tr>
                <td>{$d['id']}</td>
                <td>{$d['nombre']}</td>
                <td>{$d['stock']}</td>
                <td>{$d['stock_minimo']}</td>
                <td>{$d['categoria_nombre']}</td>
            </tr>
            ";
        }

        echo "</table>";
        exit;
    }

    public function export_bajo_pdf() {
        $data = $this->reporteModel->obtenerBajoStock();

        header("Content-Type: text/html");
        header("Content-Disposition: inline; filename=bajo_stock.pdf");

        echo "
            <html>
            <head>
            <style>
                body { font-family: Arial; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border:1px solid #000; padding:6px; }
            </style>
            </head>
            <body>
            <h2>Productos con Bajo Stock</h2>

            <table>
            <tr>
                <th>ID</th><th>Producto</th><th>Stock Actual</th><th>Stock Mínimo</th><th>Categoría</th>
            </tr>";

        foreach ($data as $d) {
             echo "
            <tr>
                <td>{$d['id']}</td>
                <td>{$d['nombre']}</td>
                <td>{$d['stock']}</td>
                <td>{$d['stock_minimo']}</td>
                <td>{$d['categoria_nombre']}</td>
            </tr>";
        }

        echo "
            </table>

            <script>
            window.print();
            </script>

         </body>
         </html>";

         exit;
    }



}