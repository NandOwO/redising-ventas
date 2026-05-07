<?php

require_once (__DIR__ . '/../models/PerfilModel.php');
require_once (__DIR__ . '/../models/PermisoModel.php');
require_once (__DIR__ . '/../models/OpcionModel.php');
class PerfilController {
    private $perfilModel;
    private $permisoModel;
    private $opcionModel;

    public function __construct() {
        $this->perfilModel = new PerfilModel();
        $this->permisoModel = new PermisoModel();
        $this->opcionModel = new OpcionModel();
    }
    
    public function listarPerfilesAdmin() {
        return $this->perfilModel->obtenerTodos(); 
    }
    
    public function guardarPerfil($data) {
        if (($_SESSION['id_perfil'] ?? 0) != 1) {
            echo json_encode(['status' => 'ERROR', 'msg' => 'No tiene permisos para realizar esta acción.']);
            exit;
        }
        $idGuardado = $this->perfilModel->guardar($data);
        if ($idGuardado) {
            // Guardar permisos en el mismo paso
            $opcionesMarcadas = $data['opciones_seleccionadas'] ?? [];
            $this->permisoModel->guardarPermisos($idGuardado, $opcionesMarcadas);
            
            // Refrescar sidebar (para si se editó el perfil actual)
            ob_start();
            include __DIR__ . '/../views/partials/sidebar.php';
            $sidebarHTML = ob_get_clean();

            header("Content-Type: application/json");
            echo json_encode(["status" => "OK", "sidebar" => $sidebarHTML]);
            exit;
        } else {
            header("Content-Type: application/json");
            echo json_encode(["status" => "ERROR"]);
            exit;
        }
    }

    public function obtenerPerfil($id) {
        $perfil = $this->perfilModel->obtenerPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($perfil, JSON_UNESCAPED_UNICODE);
        exit; 
    }
    
    public function obtenerPermisosPerfil($idPerfil) {

       $opciones = $this->opcionModel->obtenerTodas();
       $permisosActuales = $this->permisoModel->obtenerPermisosPorPerfil($idPerfil);
       $perfilData = $this->perfilModel->obtenerPorId($idPerfil);

       $data = [
           "idPerfil" => $idPerfil,
           "nombrePerfil" => $perfilData["nombre_perfil"],
           "descripcion" => $perfilData["descripcion"],
           "opciones" => $opciones,
           "permisosActuales" => $permisosActuales
        ];

        header("Content-Type: application/json");
        echo json_encode($data);
        exit;
    }

    public function guardarPermisos($data) {
        $idPerfil = intval($data['id_perfil'] ?? 0);
        $opcionesMarcadas = $data['opciones_seleccionadas'] ?? []; 

        if ($idPerfil > 0) {
            $isSuccess = $this->permisoModel->guardarPermisos($idPerfil, $opcionesMarcadas);
            
        }

        ob_start();
        include __DIR__ . '/../views/partials/sidebar.php';
        $sidebarHTML = ob_get_clean();

        echo json_encode([
            "status" => "OK",
            "sidebar" => $sidebarHTML
        ]);
        
        exit;
    }

    
    public function activar($id) {
        if (($_SESSION['id_perfil'] ?? 0) != 1) {
            echo "ERROR_PERMISOS";
            exit;
        }
        $this->perfilModel->cambiarEstado(intval($id), 1);
        echo "OK";
        exit;
    }

    //funcion para no permitir el inactivar al administrador
    public function anular($id) {
        if (($_SESSION['id_perfil'] ?? 0) != 1) {
            echo "ERROR_PERMISOS";
            exit;
        }

        $perfil = $this->perfilModel->obtenerPorId($id);

        if ($perfil && strtolower($perfil['nombre_perfil']) === 'administrador') {
            
            $_SESSION['alerta_perfil'] = 'perfil_admin_no_desactivar';
            echo "OK";
            exit;
        }

        // Verificar si hay usuarios activos con este perfil
        if ($this->perfilModel->contarUsuariosActivos($id) > 0) {
            echo "CON_USUARIOS";
            exit;
        }

        $this->perfilModel->cambiarEstado(intval($id), 0);
        echo "OK";
        exit;
    }


    //función para no permitir que el administrador sea eliminado
    public function eliminar($id) {
        if (($_SESSION['id_perfil'] ?? 0) != 1) {
            echo "ERROR_PERMISOS";
            exit;
        }

        $perfil = $this->perfilModel->obtenerPorId($id);

        if ($perfil && strtolower($perfil['nombre_perfil']) === 'administrador') {
            
            $_SESSION['alerta_perfil'] = 'perfil_admin_no_delete';
            echo "OK";
            exit;
        }

        // Verificar si hay usuarios activos con este perfil
        if ($this->perfilModel->contarUsuariosActivos($id) > 0) {
            echo "CON_USUARIOS";
            exit;
        }

        
        $this->perfilModel->cambiarEstado(intval($id), 2);
        echo "OK";
        exit;
    }
    public function restaurar($id) {
        $this->perfilModel->cambiarEstado(intval($id), 1);
        echo "OK";
        exit;
    }

    public function eliminarDefinitivo($id) {
        $this->perfilModel->eliminarDefinitivo(intval($id));
        echo "OK";
        exit;
    }
}
?>