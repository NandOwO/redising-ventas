<?php
require_once (__DIR__ . '/../models/ProveedorModel.php');

class ProveedorController {

    private $model;

    public function __construct() {
        $this->model = new ProveedorModel();
    }

    // Obtener proveedor
    public function obtenerProveedor($id) {
        header('Content-Type: application/json');
        echo json_encode($this->model->obtenerPorId($id));
        exit;
    }

    // Guardar 
    public function guardarProveedor($data) {

        $id = !empty($data['id']) ? intval($data['id']) : null;

        $nombre = trim($data['nombre_proveedor']);
        $ruc = trim($data['ruc']);
        $representante = trim($data['representante']);
        $telefono = trim($data['telefono']);
        $correo = trim($data['correo']);
        $direccion = trim($data['direccion']);

        if ($id) {
           
            $this->model->actualizar($id, $nombre, $ruc, $representante, $telefono, $correo, $direccion);
        } else {
            
            $this->model->crear($nombre, $ruc, $representante, $telefono, $correo, $direccion);
        }

        echo "OK";
        exit;
    }

    
    public function eliminarProveedor($id) {
        $this->model->eliminar($id);
        echo "OK";
        exit;
    }

    public function cambiarEstadoProveedor($id, $estado) {
        $this->model->cambiarEstado($id, $estado);
        echo "OK";
        exit;
    }
}
?>