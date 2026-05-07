<?php
require_once(__DIR__ . '/../conexion.php');

class ProveedorModel {

    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar();
    }

    // Obtener todos los proveedores 
    public function obtenerTodos() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT *
                FROM proveedor
                WHERE estado != 2
                ORDER BY id_proveedor ASC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Error al obtener proveedores: " . $e->getMessage());
        }
    }

    // Obtener proveedores activos
    public function obtenerActivos() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id_proveedor, nombre_proveedor, ruc
                FROM proveedor
                WHERE estado = 1
                ORDER BY nombre_proveedor ASC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error al obtener proveedores activos: " . $e->getMessage());
            return [];
        }
    }

    // Obtener
    public function obtenerPorId($id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT *
                FROM proveedor
                WHERE id_proveedor = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Error al obtener proveedor: " . $e->getMessage());
        }
    }

    // Crear 
    public function crear($nombre, $ruc, $representante, $telefono, $correo, $direccion) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO proveedor (nombre_proveedor, ruc, representante, telefono, correo, direccion)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            return $stmt->execute([$nombre, $ruc, $representante, $telefono, $correo, $direccion]);

        } catch (PDOException $e) {
            die("Error al crear proveedor: " . $e->getMessage());
        }
    }

    // Actualizar 
    public function actualizar($id, $nombre, $ruc, $representante, $telefono, $correo, $direccion) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE proveedor
                SET nombre_proveedor=?, ruc=?, representante=?, telefono=?, correo=?, direccion=?
                WHERE id_proveedor=?
            ");
            return $stmt->execute([$nombre, $ruc, $representante, $telefono, $correo, $direccion, $id]);

        } catch (PDOException $e) {
            die("Error al actualizar proveedor: " . $e->getMessage());
        }
    }

    // Eliminar
    public function eliminar($id) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE proveedor SET estado = 2 WHERE id_proveedor = ?
            ");
            return $stmt->execute([$id]);

        } catch (PDOException $e) {
            die("Error al eliminar proveedor: " . $e->getMessage());
        }
    }

    // Cambiar estado 
    public function cambiarEstado($id, $estado) {
        try {
            $stmt = $this->pdo->prepare("UPDATE proveedor SET estado = ? WHERE id_proveedor = ?");
            return $stmt->execute([$estado, $id]);

        } catch (PDOException $e) {
            die("Error al cambiar estado del proveedor: " . $e->getMessage());
        }
    }

}
?>