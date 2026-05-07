<?php
require_once(__DIR__ . '/../conexion.php');

class ProductoModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar();
    }

    public function obtenerTodos() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.nombre AS categoria_nombre,
                       pr.nombre_proveedor, pr.id_proveedor
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.id_categoria
                LEFT JOIN proveedor pr ON pr.id_proveedor = p.id_proveedor
                WHERE p.estado != 2
                ORDER BY p.id ASC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener productos: " . $e->getMessage());
        }
    }

    public function obtenerActivos() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.nombre AS categoria_nombre,
                       pr.nombre_proveedor, pr.id_proveedor
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.id_categoria
                LEFT JOIN proveedor pr ON pr.id_proveedor = p.id_proveedor
                WHERE p.estado = 1
                ORDER BY p.nombre ASC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener productos activos: " . $e->getMessage());
            return [];
        }
    }

    public function obtenerPorId($id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.nombre AS categoria_nombre,
                       pr.nombre_proveedor, pr.id_proveedor
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.id_categoria
                LEFT JOIN proveedor pr ON pr.id_proveedor = p.id_proveedor
                WHERE p.id = ?
           ");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener producto: " . $e->getMessage());
        }
    }

    public function crear($nombre, $descripcion, $precio, $imagen_url, $id_categoria, $stock, $stock_minimo, $id_proveedor = null) {
        try {
            $stmt = $this->pdo->prepare("
            INSERT INTO productos (nombre, descripcion, precio, imagen_url, id_categoria, stock, stock_minimo, id_proveedor)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            return $stmt->execute([$nombre, $descripcion, $precio, $imagen_url, $id_categoria, $stock, $stock_minimo, $id_proveedor ?: null]);
        } catch (PDOException $e) {
            die("Error al crear producto: " . $e->getMessage());
        }
    }

    public function actualizar($id, $nombre, $descripcion, $precio, $imagen_url, $id_categoria, $stock, $stock_minimo, $id_proveedor = null) {
        try {
            $stmt = $this->pdo->prepare("
            UPDATE productos 
            SET nombre=?, descripcion=?, precio=?, imagen_url=?, id_categoria=?, stock=?, stock_minimo=?, id_proveedor=?
            WHERE id=?
            ");
            return $stmt->execute([$nombre, $descripcion, $precio, $imagen_url, $id_categoria, $stock, $stock_minimo, $id_proveedor ?: null, $id]);
        } catch (PDOException $e) {
            die("Error al actualizar producto: " . $e->getMessage());
        }
    }

    public function eliminar($id) {
        try {
            $stmt = $this->pdo->prepare("UPDATE productos SET estado = 2 WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error al eliminar el producto: " . $e->getMessage());
        }
    }

    public function cambiarEstado($id, $estado) {
        try {
            $stmt = $this->pdo->prepare("UPDATE productos SET estado = ? WHERE id = ?");
            return $stmt->execute([$estado, $id]);
        } catch (PDOException $e) {
            error_log("Error al cambiar estado del producto: " . $e->getMessage());
            return false;
        }
    }

    public function contarProductosActivos() {
       try {
           $stmt = $this->pdo->prepare("SELECT COUNT(*) AS total FROM productos WHERE estado = 1");
           $stmt->execute();
           $result = $stmt->fetch(PDO::FETCH_ASSOC);
           return $result['total'];
        } catch (PDOException $e) {
           error_log("Error al contar productos activos: " . $e->getMessage());
           return 0;
        }
    }

    public function obtenerBajoStock() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.id_categoria
                WHERE p.stock < p.stock_minimo AND p.estado = 1
                ORDER BY p.stock DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener productos con bajo stock: " . $e->getMessage());
        }  
    }

    public function obtenerCategorias() {
        try {
            $stmt = $this->pdo->prepare("SELECT id, nombre FROM categorias WHERE estado = 1 ORDER BY nombre ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
             die("Error al obtener categorías: " . $e->getMessage());
        }
    }

    public function obtenerEliminados() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.nombre AS categoria_nombre 
                FROM productos p 
                LEFT JOIN categorias c ON p.id_categoria = c.id
                WHERE p.estado = 2 
                ORDER BY p.id DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener productos eliminados: " . $e->getMessage());
            return [];
        }
    }

    public function restaurar($id) {
        try {
            $stmt = $this->pdo->prepare("UPDATE productos SET estado = 1 WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error al restaurar producto: " . $e->getMessage());
            return false;
        }
    }

    public function eliminarDefinitivamente($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM productos WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar definitivamente producto: " . $e->getMessage());
            return false;
        }
    }
}
?>