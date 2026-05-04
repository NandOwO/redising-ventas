<?php

ob_start(); 
session_start();

    define('LOGIN_VIEW', '/views/login.php');

require_once '../models/UsuarioModel.php'; 
require_once '../models/PerfilModel.php';


class LoginController {
    
    private $usuarioModel;
    
    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
    }

    public function login($usuario, $clave) {
        
        // Verificar si la cuenta está bloqueada temporalmente
        if (isset($_SESSION['lockout_time'])) {
            if (time() < $_SESSION['lockout_time']) {
                $restante = ceil(($_SESSION['lockout_time'] - time()) / 60);
                $_SESSION['flash_error'] = "Demasiados intentos fallidos. Por seguridad, intente nuevamente en $restante minuto(s).";
                header("Location: " . LOGIN_VIEW . "?error=1");
                exit();
            } else {
                unset($_SESSION['lockout_time']);
                unset($_SESSION['login_attempts']);
            }
        }

        $usuarioData = $this->usuarioModel->obtenerPorUsuario($usuario);

        if ($usuarioData) {

            // Validar estado del usuario
            if ($usuarioData['estado'] != 1) {
                $_SESSION['flash_error'] = 'Usuario inactivo o perfil inactivo. Consulte con el administrador.';
                header("Location: " . LOGIN_VIEW . "?error=1");
                exit();
            }

            //validamos estado de perfil
            require_once '../models/PerfilModel.php';
            $perfilModel = new PerfilModel();
            $perfilData = $perfilModel->obtenerEstadoPerfil($usuarioData['id_perfil']);

            if (!$perfilData || $perfilData['estado'] != 1) {
                $_SESSION['flash_error'] = 'Perfil inactivo. Acceso denegado.';
                header("Location: " . LOGIN_VIEW . "?error=1");
                exit();
            }
            
            $claveGuardada = $usuarioData['clave'] ?? '';
            $accesoValido = false;

            if ($claveGuardada !== '' && password_verify($clave, $claveGuardada)) {
                $accesoValido = true;
            } elseif ($clave === $claveGuardada) {
                // Compatibilidad temporal: si estaba en texto plano, actualiza a hash.
                $accesoValido = true;
                $this->usuarioModel->actualizarHashClave($usuarioData['id_usuario'], $clave);
            }

            if ($accesoValido) {
                
                // Resetear intentos al tener éxito
                unset($_SESSION['login_attempts']);
                unset($_SESSION['lockout_time']);

                // Lógica de "Recordarme"
                if (isset($_POST['recordarme'])) {
                    setcookie('remember_user', $usuario, time() + (86400 * 30), "/"); // Guardar por 30 días
                } else {
                    if (isset($_COOKIE['remember_user'])) {
                        setcookie('remember_user', '', time() - 3600, "/"); // Eliminar cookie
                    }
                }

                $_SESSION['id_usuario'] = $usuarioData['id_usuario'];
                $_SESSION['usuario'] = $usuario; 
                $_SESSION['nombre'] = $usuarioData['nombre'];
                $_SESSION['id_perfil'] = $usuarioData['id_perfil'];

                $perfilModel = new PerfilModel();
                $perfil = $perfilModel->obtenerPorId($usuarioData['id_perfil']);

                $_SESSION['rol'] = $perfil['nombre_perfil'] ?? 'Sin rol';
                
                header("Location: /admin.php"); 
                exit();
            }
        }
        
        // Credenciales incorrectas o usuario inactivo
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = 1;
        } else {
            $_SESSION['login_attempts']++;
        }

        if ($_SESSION['login_attempts'] >= 3) {
            $_SESSION['lockout_time'] = time() + (3 * 60); // Bloqueo de 3 minutos
            $_SESSION['flash_error'] = 'Ha excedido el número de intentos permitidos. Su cuenta ha sido bloqueada por 3 minutos.';
        } else {
            $intentosRestantes = 3 - $_SESSION['login_attempts'];
            $_SESSION['flash_error'] = "Usuario o contraseña incorrectos. Le quedan $intentosRestantes intento(s).";
        }

        header("Location: " . LOGIN_VIEW . "?error=1");
        exit();
    }
}

    //manejo de la solicitud 
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
        if (isset($_POST['usuario']) && isset($_POST['clave'])) {
            $controller = new LoginController();
            $controller->login($_POST['usuario'], $_POST['clave']);
        } else {
        
            header("Location: " . LOGIN_VIEW);
            exit();
        }
    }

ob_end_flush();
