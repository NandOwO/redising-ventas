<?php
// models/UsuarioModel.php
require_once(__DIR__ . '/../conexion.php');

class UsuarioModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar();
    }

    public function guardar($datos, $isUpdate = false) {
        $claveHash = null;
        if (!empty($datos['clave'])) {
            $claveHash = password_hash($datos['clave'], PASSWORD_DEFAULT);
        }

        try {
            // Verificar duplicidad de usuario o DNI
            $usuarioQuery = trim($datos['usuario'] ?? '');
            $dniQuery = trim($datos['dni'] ?? '');
            
            $sqlCheck = "SELECT id_usuario FROM usuarios WHERE (usuario = ? OR (dni = ? AND dni IS NOT NULL AND dni != ''))";
            $paramsCheck = [$usuarioQuery, $dniQuery];
            
            if ($isUpdate) {
                $sqlCheck .= " AND id_usuario != ?";
                $paramsCheck[] = $datos['id_usuario'];
            }
            
            $stmtCheck = $this->pdo->prepare($sqlCheck);
            $stmtCheck->execute($paramsCheck);
            if ($stmtCheck->rowCount() > 0) {
                return "EXISTE";
            }

            if ($isUpdate) {
                $sql = "UPDATE usuarios SET 
                            nombre = ?, dni = ?, apellidos = ?, usuario = ?, 
                            correo = ?, id_perfil = ?, cargo = ?, telefono = ?,
                            fecha_inicio_contrato = ?, fecha_fin_contrato = ?";
                $params = [
                    trim($datos['nombre']     ?? ''),
                    trim($datos['dni']        ?? '') ?: null,
                    trim($datos['apellidos']  ?? '') ?: null,
                    trim($datos['usuario']    ?? ''),
                    ($datos['correo'] === '' ? null : ($datos['correo'] ?? null)),
                    $datos['id_perfil'],
                    trim($datos['cargo']      ?? '') ?: null,
                    trim($datos['telefono']   ?? '') ?: null,
                    ($datos['fecha_inicio_contrato'] ?? '') ?: null,
                    ($datos['fecha_fin_contrato']    ?? '') ?: null,
                ];

                if ($claveHash !== null) {
                    $sql .= ", clave = ?";
                    $params[] = $claveHash;
                }

                $sql .= " WHERE id_usuario = ?";
                $params[] = $datos['id_usuario'];

            } else {
                if ($claveHash === null) {
                    throw new Exception("La clave es obligatoria para crear un nuevo usuario.");
                }
                $sql = "INSERT INTO usuarios 
                            (nombre, dni, apellidos, usuario, clave, correo, id_perfil, 
                             cargo, telefono, fecha_inicio_contrato, fecha_fin_contrato, estado)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
                $params = [
                    trim($datos['nombre']     ?? ''),
                    trim($datos['dni']        ?? '') ?: null,
                    trim($datos['apellidos']  ?? '') ?: null,
                    trim($datos['usuario']    ?? ''),
                    $claveHash,
                    ($datos['correo'] === '' ? null : ($datos['correo'] ?? null)),
                    $datos['id_perfil'],
                    trim($datos['cargo']      ?? '') ?: null,
                    trim($datos['telefono']   ?? '') ?: null,
                    ($datos['fecha_inicio_contrato'] ?? '') ?: null,
                    ($datos['fecha_fin_contrato']    ?? '') ?: null,
                ];
            }

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);

        } catch (PDOException $e) {
            die("Error al guardar/actualizar usuario: " . $e->getMessage());
        } catch (Exception $e) {
            die("Error de validación: " . $e->getMessage());
        }
    }

    public function obtenerUsuarios() {
        try {
            $sql = "SELECT u.id_usuario, u.usuario, u.nombre, u.dni, u.apellidos, 
                           u.correo, u.estado, u.id_perfil, p.nombre_perfil,
                           u.cargo, u.telefono, u.fecha_inicio_contrato, u.fecha_fin_contrato
                    FROM usuarios u
                    JOIN perfiles p ON u.id_perfil = p.id_perfil
                    WHERE u.estado IN (0,1)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener usuarios: " . $e->getMessage());
        }
    }

    public function obtenerEliminados() {
        try {
            $sql = "SELECT u.id_usuario, u.usuario, u.nombre, u.dni, u.apellidos, 
                           u.correo, u.estado, u.id_perfil, p.nombre_perfil,
                           u.cargo, u.telefono, u.fecha_inicio_contrato, u.fecha_fin_contrato
                    FROM usuarios u
                    JOIN perfiles p ON u.id_perfil = p.id_perfil
                    WHERE u.estado = 2";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener usuarios eliminados: " . $e->getMessage());
        }
    }

    public function obtenerPorId($id) {
        try {
            $sql = "SELECT u.id_usuario, u.usuario, u.nombre, u.dni, u.apellidos,
                           u.correo, u.estado, u.id_perfil, p.nombre_perfil,
                           u.cargo, u.telefono, u.fecha_inicio_contrato, u.fecha_fin_contrato
                    FROM usuarios u
                    JOIN perfiles p ON u.id_perfil = p.id_perfil
                    WHERE u.id_usuario = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener el usuario por ID: " . $e->getMessage());
        }
    }

    public function obtenerPorUsuario($usuario) {
        try {
            $sql = "SELECT id_usuario, clave, nombre, id_perfil, estado FROM usuarios WHERE usuario = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$usuario]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener el usuario por nombre de usuario: " . $e->getMessage());
        }
    }

    public function actualizarHashClave($idUsuario, $clavePlana) {
        try {
            $hash = password_hash($clavePlana, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE usuarios SET clave = ? WHERE id_usuario = ?");
            return $stmt->execute([$hash, $idUsuario]);
        } catch (PDOException $e) {
            error_log("Error al actualizar hash de clave: " . $e->getMessage());
            return false;
        }
    }

    public function eliminar($id) {
        try {
            $stmt = $this->pdo->prepare("UPDATE usuarios SET estado = 2 WHERE id_usuario = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error al eliminar el usuario: " . $e->getMessage());
        }
    }

    public function cambiarEstado($id, $estado) {
        try {
            $stmt = $this->pdo->prepare("UPDATE usuarios SET estado = ? WHERE id_usuario = ?");
            $stmt->execute([$estado, $id]);
            return true;
        } catch (PDOException $e) {
           die("Error al cambiar estado: " . $e->getMessage());
        }
    }

    public function restaurar($id) {
        try {
            // Restore means setting state back to 1 (Activo)
            $stmt = $this->pdo->prepare("UPDATE usuarios SET estado = 1 WHERE id_usuario = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error al restaurar el usuario: " . $e->getMessage());
        }
    }

    public function eliminarDefinitivamente($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error al eliminar definitivamente: " . $e->getMessage());
        }
    }

    public function contarUsuariosActivos() {
       try {
           $stmt = $this->pdo->prepare("SELECT COUNT(*) AS total FROM usuarios WHERE estado = 1");
           $stmt->execute();
           $result = $stmt->fetch(PDO::FETCH_ASSOC);
           return $result['total'];
        } catch (PDOException $e) {
           error_log("Error al contar usuarios activos: " . $e->getMessage());
           return 0;
        }
    }
}
?>
