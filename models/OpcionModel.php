<?php 
// models/OpcionModel.php 

require_once(__DIR__ . '/../conexion.php');

class OpcionModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar(); 
    }

    
    //obtenemos todas las opciones
    public function obtenerTodas() {
        try {
          
            $stmt = $this->pdo->prepare("SELECT id AS id_opcion, nombre, ruta, icono FROM opciones WHERE estado = 1 ORDER BY id");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error al obtener todas las opciones: " . $e->getMessage());
            return [];
        }
    }

    //Obtiene solo las opciones a las que un perfil tiene acceso
    public function obtenerOpcionesPorPerfil(int $idPerfil) {
        try {
            $sql = "SELECT 
                        t2.id AS id_opcion, 
                        t2.nombre, 
                        t2.ruta, 
                        t2.icono 
                    FROM perfil_opcion t1
                    INNER JOIN opciones t2 ON t1.id_opcion = t2.id
                    WHERE t1.id_perfil = ? AND t2.estado = 1 
                    ORDER BY t2.id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$idPerfil]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener opciones por perfil: " . $e->getMessage());
            return [];
        }
    }
}
?>