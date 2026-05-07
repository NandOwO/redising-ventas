<?php
require_once(__DIR__ . '/../conexion.php');

class ClienteModel {

    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar();
    }

    // Obtener todos los clientes
    public function obtenerTodos() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE estado != 2 ORDER BY id ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener clientes: " . $e->getMessage());
        }
    }

    // Obtener un cliente por ID
    public function obtenerPorId($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener cliente: " . $e->getMessage());
        }
    }

    // Crear nuevo cliente
    public function crear($documento, $nombre, $telefono, $correo) {
        try {
            // Verificar si el documento ya existe
            $stmtCheck = $this->pdo->prepare("SELECT id FROM clientes WHERE documento = ?");
            $stmtCheck->execute([$documento]);
            if ($stmtCheck->rowCount() > 0) {
                return "EXISTE";
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO clientes (documento, nombre, telefono, correo, estado)
                VALUES (?, ?, ?, ?, 1)
            ");
            return $stmt->execute([$documento, $nombre, $telefono, $correo]);
        } catch (PDOException $e) {
            die("Error al crear cliente: " . $e->getMessage());
        }
    }

    // Actualizar cliente existente
    public function actualizar($id, $documento, $nombre, $telefono, $correo) {
        try {
            // Verificar si el documento ya existe en OTRO cliente
            $stmtCheck = $this->pdo->prepare("SELECT id FROM clientes WHERE documento = ? AND id != ?");
            $stmtCheck->execute([$documento, $id]);
            if ($stmtCheck->rowCount() > 0) {
                return "EXISTE";
            }

            $stmt = $this->pdo->prepare("
                UPDATE clientes
                SET documento = ?, nombre = ?, telefono = ?, correo = ?
                WHERE id = ?
            ");
            return $stmt->execute([$documento, $nombre, $telefono, $correo, $id]);
        } catch (PDOException $e) {
            die("Error al actualizar cliente: " . $e->getMessage());
        }
    }

    // Eliminar 
    public function eliminar($id) {
        try {
            $stmt = $this->pdo->prepare("UPDATE clientes SET estado = 2 WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error al eliminar cliente: " . $e->getMessage());
        }
    }

    // Restaurar
    public function restaurar($id) {
        try {
            $stmt = $this->pdo->prepare("UPDATE clientes SET estado = 1 WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error al restaurar cliente: " . $e->getMessage());
        }
    }

    // Eliminar definitivamente
    public function eliminarDefinitivamente($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM clientes WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error al eliminar definitivamente: " . $e->getMessage());
        }
    }

    public function obtenerEliminados() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE estado = 2 ORDER BY id ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener eliminados: " . $e->getMessage());
        }
    }

    // Cambiar estado 
    public function cambiarEstado($id, $estadoNuevo) {
        try {
            $stmt = $this->pdo->prepare("UPDATE clientes SET estado = ? WHERE id = ?");
            return $stmt->execute([$estadoNuevo, $id]);
        } catch (PDOException $e) {
            die("Error al cambiar estado: " . $e->getMessage());
        }
    }

    // Contador para dashboard
    public function contarClientes() {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) AS total FROM clientes WHERE estado = 1");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function buscarPorDocumento($documento) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE documento = ?");
            $stmt->execute([$documento]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error buscar documento: " . $e->getMessage());
        }
    }


    public function crearClienteAutomatico($documento, $nombre, $direccion = null, $telefono = null, $correo = null) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO clientes (documento, nombre, direccion, telefono, correo, estado)
                VALUES (?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([$documento, $nombre, $direccion, $telefono, $correo]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            // Si la columna 'direccion' no existe, lo intentamos sin ella
            try {
                $stmt = $this->pdo->prepare("
                    INSERT INTO clientes (documento, nombre, telefono, correo, estado)
                    VALUES (?, ?, ?, ?, 1)
                ");
                $stmt->execute([$documento, $nombre, $telefono, $correo]);
                return $this->pdo->lastInsertId();
            } catch (PDOException $e2) {
                die("Error crear cliente auto: " . $e2->getMessage());
            }
        }
    }
}
?>
