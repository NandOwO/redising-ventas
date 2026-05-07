<?php 
// models/PerfilModel.php

require_once(__DIR__ . '/../conexion.php');

class PerfilModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar();
    }

    //obtener los perfiles
    public function obtenerTodos() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id_perfil, nombre_perfil, descripcion, estado 
                FROM perfiles 
                WHERE estado IN (0,1)
                ORDER BY nombre_perfil
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener todos los perfiles: " . $e->getMessage());
            return [];
        }
    }


    //obtener perfiles activos
    public function obtenerActivos() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id_perfil, nombre_perfil 
                FROM perfiles 
                WHERE estado = 1
                ORDER BY nombre_perfil
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener perfiles activos: " . $e->getMessage());
            return [];
        }
    }

    //obtner perfil por id
    public function obtenerPorId($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT id_perfil, nombre_perfil, descripcion FROM perfiles WHERE id_perfil = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener perfil por ID: " . $e->getMessage());
            return false;
        }
    }

    //guardar perfil
    public function guardar($data) {
        $nombre = $data['nombre_perfil'];
        $descripcion = $data['descripcion'] ?? null;
        $id = intval($data['id_perfil'] ?? 0);

        try {
            if ($id > 0) {
                $sql = "UPDATE perfiles SET nombre_perfil = ?, descripcion = ? WHERE id_perfil = ?";
                $stmt = $this->pdo->prepare($sql);
                if($stmt->execute([$nombre, $descripcion, $id])) {
                    return $id;
                }
                return false;
            } else {
                $sql = "INSERT INTO perfiles (nombre_perfil, descripcion, estado) VALUES (?, ?, 1)";
                $stmt = $this->pdo->prepare($sql);
                if($stmt->execute([$nombre, $descripcion])) {
                    return $this->pdo->lastInsertId();
                }
                return false;
            }
        } catch (PDOException $e) {
            error_log("Error al guardar perfil: " . $e->getMessage());
            return false;
        }
    }

    //cambiar estado d perfil
    public function cambiarEstado($id, $estado) {
        if (!in_array($estado, [0, 1, 2])) {
            error_log("Intento de cambiar estado a valor inválido: " . $estado);
            return false;
        }
        try {
            $sql = "UPDATE perfiles SET estado = ? WHERE id_perfil = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$estado, $id]);
        } catch (PDOException $e) {
            error_log("Error al cambiar estado de perfil (ID: {$id}, Estado: {$estado}): " . $e->getMessage());
            return false;
        }
    }

    //obtener estado de perfil
    public function obtenerEstadoPerfil($idPerfil) {
        $sql = "SELECT estado FROM perfiles WHERE id_perfil = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$idPerfil]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }



    // Obtener eliminados
    public function obtenerEliminados() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id_perfil, nombre_perfil, descripcion, estado 
                FROM perfiles 
                WHERE estado = 2
                ORDER BY nombre_perfil
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener perfiles eliminados: " . $e->getMessage());
            return [];
        }
    }

    // Eliminar definitivo
    public function eliminarDefinitivo($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM perfiles WHERE id_perfil = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar perfil definitivamente: " . $e->getMessage());
            return false;
        }
    }
    // Contar usuarios activos vinculados a un perfil
    public function contarUsuariosActivos($idPerfil) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE id_perfil = ? AND estado = 1");
            $stmt->execute([$idPerfil]);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error al contar usuarios activos del perfil: " . $e->getMessage());
            return 0;
        }
    }
}
?>