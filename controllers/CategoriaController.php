<?php
require_once (__DIR__ . '/../models/CategoriaModel.php');

class CategoriaController {

    private $categoriaModel;

    public function __construct() {
        $this->categoriaModel = new CategoriaModel();
    }

    public function obtenerCategoria($id) {
        header("Content-Type: application/json");
        echo json_encode($this->categoriaModel->obtenerPorId($id));
        exit;
    }

    public function guardarCategoria($data) {
        $id = !empty($data["id"]) ? intval($data["id"]) : null;
        $nombre = trim($data["nombre"]);
        $descripcion = trim($data["descripcion"]);

        if ($id) {
            $this->categoriaModel->actualizar($id, $nombre, $descripcion);
        } else {
            $this->categoriaModel->crear($nombre, $descripcion);
        }

        echo "OK";
        exit;
    }

    public function eliminarCategoria($id) {
        $this->categoriaModel->eliminar($id);
        echo "OK";
        exit;
    }

    public function cambiarEstado($id, $estado) {
        $this->categoriaModel->cambiarEstado($id, $estado);
        echo "OK";
        exit;
    }

    public function restaurarCategoria($id) {
        $this->categoriaModel->restaurar($id);
        echo "OK";
        exit;
    }

    public function eliminarCategoriaDefinitiva($id) {
        $this->categoriaModel->eliminarDefinitivamente($id);
        echo "OK";
        exit;
    }
}
?>