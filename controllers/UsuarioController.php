<?php

require_once (__DIR__ . '/../models/UsuarioModel.php');
require_once (__DIR__ . '/../models/PerfilModel.php');

class UsuarioController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
    }

    public function listarUsuariosAdmin() {
        $perfilModel = new PerfilModel();
        $usuarios = $this->usuarioModel->obtenerUsuarios();
        $perfiles = $perfilModel->obtenerActivos();
        require_once __DIR__ . '/../views/admin.php';
    }

    public function obtenerUsuario($id) {
        header('Content-Type: application/json');
        $usuario = $this->usuarioModel->obtenerPorId($id);
        unset($usuario['clave']);
        echo json_encode($usuario);
    }

    public function guardarUsuario($data) {
        $id = !empty($data['id_usuario']) ? intval($data['id_usuario']) : null;

        // Recopilar TODOS los campos, incluyendo los nuevos
        $datosUsuario = [
            'id_usuario'            => $id,
            'usuario'               => trim($data['usuario']               ?? ''),
            'nombre'                => trim($data['nombre']                ?? ''),
            'apellidos'             => trim($data['apellidos']             ?? ''),
            'dni'                   => trim($data['dni']                   ?? ''),
            'correo'                => trim($data['correo']                ?? ''),
            'clave'                 => trim($data['clave']                 ?? ''),
            'id_perfil'             => trim($data['id_perfil']             ?? ''),
            'cargo'                 => trim($data['cargo']                 ?? ''),
            'telefono'              => trim($data['telefono']              ?? ''),
            'fecha_inicio_contrato' => trim($data['fecha_inicio_contrato'] ?? ''),
            'fecha_fin_contrato'    => trim($data['fecha_fin_contrato']    ?? ''),
        ];

        // Validaciones obligatorias
        if ($datosUsuario['usuario'] === '' || $datosUsuario['nombre'] === '' || $datosUsuario['id_perfil'] === '') {
            echo "Error: Los campos usuario, nombre y perfil son obligatorios.";
            exit;
        }
        if (!$id && $datosUsuario['clave'] === '') {
            echo "Error: La contraseña es obligatoria al crear un usuario.";
            exit;
        }

        $ok = $this->usuarioModel->guardar($datosUsuario, $id !== null);
        
        if ($ok === "EXISTE") {
            echo "EXISTE";
            exit;
        }
        
        if (!$ok) {
            echo "Error al guardar en la base de datos.";
            exit;
        }

        // Respuesta "OK" (texto plano, compatible con el JS existente)
        echo "OK";
        exit;
    }

    public function cambiarEstadoUsuario($id, $estadoNuevo) {
        $id          = intval($id);
        $estadoNuevo = intval($estadoNuevo);
        $usuario     = $this->usuarioModel->obtenerPorId($id);

        if ($usuario && $estadoNuevo === 0 && strtolower($usuario['nombre_perfil'] ?? '') === 'administrador') {
            echo "NO_CHANGE";
            exit;
        }

        $this->usuarioModel->cambiarEstado($id, $estadoNuevo);
        echo "OK";
        exit;
    }

    public function eliminarUsuario($id) {
        $usuario = $this->usuarioModel->obtenerPorId($id);

        if ($usuario && strtolower($usuario['nombre_perfil'] ?? '') === 'administrador') {
            echo "NO_ADMIN";
            exit;
        }

        $this->usuarioModel->eliminar($id);
        echo "OK";
        exit;
    }

    public function restaurarUsuario($id) {
        $this->usuarioModel->restaurar($id);
        echo "OK";
        exit;
    }

    public function eliminarUsuarioDefinitivo($id) {
        $this->usuarioModel->eliminarDefinitivamente($id);
        echo "OK";
        exit;
    }
}
?>