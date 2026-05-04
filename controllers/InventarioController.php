<?php
require_once (__DIR__ . '/../models/InventarioModel.php');

class InventarioController
{

    private $model;

    public function __construct()
    {
        $this->model = new InventarioModel();
    }
    
    public function registrarAjuste()
    {
        $json = json_decode(file_get_contents("php://input"), true);

        $ok = $this->model->registrarAjuste($json);

        echo json_encode([
            "success" => $ok,
            "message" => $ok ? "Ajuste registrado" : "Error al registrar ajuste",
        ]);
    }

   
    public function historial()
    {
        $id   = $_GET['id'];
        $data = $this->model->historialPorProducto($id);

        include __DIR__ . '/../views/inventario/historial_producto.php';
    }

   
    public function ventas()
    {
        $id   = $_GET['id'];
        $data = $this->model->ventasPorProducto($id);

        include __DIR__ . '/../views/inventario/ventas_producto.php';
    }
}
