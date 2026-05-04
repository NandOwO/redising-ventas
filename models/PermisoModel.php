<?php
// models/PermisoModel.php

require_once(__DIR__ . '/../conexion.php');

class PermisoModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar();
    }


    public function guardarPermisos(int $idPerfil, array $opcionesMarcadas) {
        if ($idPerfil <= 0) {
            return false;
        }
        
        try {
            $this->pdo->beginTransaction();

            $stmtDelete = $this->pdo->prepare("DELETE FROM perfil_opcion WHERE id_perfil = ?");
            $stmtDelete->execute([$idPerfil]);

            if (!empty($opcionesMarcadas)) {
                $sqlInsert = "INSERT INTO perfil_opcion (id_perfil, id_opcion) VALUES (?, ?)";
                $stmtInsert = $this->pdo->prepare($sqlInsert);
                
                foreach ($opcionesMarcadas as $idOpcion) {
                    $stmtInsert->execute([$idPerfil, intval($idOpcion)]);
                }
            }

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error al guardar permisos: " . $e->getMessage());
            return false;
        }
    }


    

    public function obtenerPermisosPorPerfil(int $idPerfil) {
        try {
            $sql = "SELECT id_opcion FROM perfil_opcion WHERE id_perfil = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$idPerfil]);

            return $stmt->fetchAll(PDO::FETCH_COLUMN); 
            
        } catch (PDOException $e) {
            error_log("Error al obtener los id de permisos por perfil: " . $e->getMessage());
            return [];
        }
    }
}
?>