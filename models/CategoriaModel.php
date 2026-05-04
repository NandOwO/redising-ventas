<?php
require_once(__DIR__ . '/../conexion.php');

class CategoriaModel {

    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar();
    }


    public function obtenerTodos() {
        try {
            $sql = "SELECT c.*, 
                    (SELECT COUNT(*) FROM productos p WHERE p.id_categoria = c.id AND p.estado != 2) AS cantidad_productos
                    FROM categorias c
                    WHERE c.estado != 2";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener categorias: " . $e->getMessage());
        }
    }



    public function obtenerPorId($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener categoria: " . $e->getMessage());
        }
    }



    public function crear($nombre, $descripcion) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO categorias (nombre, descripcion, estado) VALUES (?, ?, 1)");
            return $stmt->execute([$nombre, $descripcion]);
        } catch (PDOException $e) {
            die("Error al crear categoria: " . $e->getMessage());
        }
    }



    public function actualizar($id, $nombre, $descripcion) {
        try {
            $stmt = $this->pdo->prepare("UPDATE categorias SET nombre = ?, descripcion = ? WHERE id = ?");
            return $stmt->execute([$nombre, $descripcion, $id]);
        } catch (PDOException $e) {
            die("Error al actualizar categoria: " . $e->getMessage());
        }
    }



    public function eliminar($id) {
        try {
            $stmt = $this->pdo->prepare("UPDATE categorias SET estado = 2 WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error al eliminar categoria: " . $e->getMessage());
        }
    }

    

    public function cambiarEstado($id, $estado) {
        try {
            $stmt = $this->pdo->prepare("UPDATE categorias SET estado = ? WHERE id = ?");
            return $stmt->execute([$estado, $id]);
        } catch (PDOException $e) {
            die("Error al cambiar estado: " . $e->getMessage());
        }
    }

    public function obtenerEliminados() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE estado = 2 ORDER BY id DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener categorias eliminadas: " . $e->getMessage());
            return [];
        }
    }

    public function restaurar($id) {
        try {
            $stmt = $this->pdo->prepare("UPDATE categorias SET estado = 1 WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error al restaurar categoria: " . $e->getMessage());
            return false;
        }
    }

    public function eliminarDefinitivamente($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM categorias WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar definitivamente categoria: " . $e->getMessage());
            return false;
        }
    }
}
?>