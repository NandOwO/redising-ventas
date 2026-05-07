<?php
require_once (__DIR__ . '/../models/ClienteModel.php');

class ClienteController {

    private $clienteModel;

    public function __construct() {
        $this->clienteModel = new ClienteModel();
    }

    // Mostrar listado de clientes en el panel
    public function listarClientesAdmin() {
        $clientes = $this->clienteModel->obtenerTodos();
        require_once __DIR__ . '/../views/admin.php';
    }

    // Obtener un cliente por ID (JSON para AJAX)
    public function obtenerClientes($id) {
        header('Content-Type: application/json');
        echo json_encode($this->clienteModel->obtenerPorId($id));
        exit;
    }

    // Crear o actualizar cliente
    public function guardarClientes($data) {

        $id = !empty($data['id']) ? intval($data['id']) : null;

        $documento = trim($data['documento'] ?? '');
        $nombre    = trim($data['nombre'] ?? '');
        $telefono  = trim($data['telefono'] ?? '');
        $correo    = trim($data['correo'] ?? '');

        // Validación básica
        if ($documento === '' || $nombre === '') {
            echo "Error: Documento y nombre son obligatorios.";
            exit;
        }

        // Verificación de duplicados delegada al modelo
        if ($id) {
            $ok = $this->clienteModel->actualizar($id, $documento, $nombre, $telefono, $correo);
        } else {
            $ok = $this->clienteModel->crear($documento, $nombre, $telefono, $correo);
        }

        if ($ok === "EXISTE") {
            echo "EXISTE";
            exit;
        }

        echo "OK";
        exit;
    }

    // Eliminar cliente (Soft delete)
    public function eliminarClientes($id) {
        $this->clienteModel->eliminar($id);
        echo "OK";
        exit;
    }

    // Cambiar estado
    public function cambiarEstadoCliente($id, $estado) {
        $this->clienteModel->cambiarEstado($id, $estado);
        echo "OK";
        exit;
    }

    public function restaurarCliente($id) {
        $this->clienteModel->restaurar($id);
        echo "OK";
        exit;
    }

    public function eliminarClienteDefinitivo($id) {
        $this->clienteModel->eliminarDefinitivamente($id);
        echo "OK";
        exit;
    }

    public function consultarDocumento($documento) {
        $documentoLimpio = preg_replace('/\D+/', '', (string) $documento);

        if (strlen($documentoLimpio) !== 8 && strlen($documentoLimpio) !== 11) {
            echo json_encode(['exito' => false, 'mensaje' => 'Documento inválido']);
            exit;
        }

        $tokenApi = $this->obtenerTokenApi();
        if ($tokenApi === '') {
            echo json_encode(['exito' => false, 'mensaje' => 'Token API no configurado (DECOLECTA_TOKEN)']);
            exit;
        }

        // Decolecta API: query-param style
        if (strlen($documentoLimpio) === 8) {
            $url = "https://api.decolecta.com/v1/reniec/dni?numero={$documentoLimpio}";
        } else {
            $url = "https://api.decolecta.com/v1/sunat/ruc?numero={$documentoLimpio}";
        }

        $respuesta = $this->consumirDecolecta($url, $tokenApi);

        if ($respuesta === false) {
            echo json_encode(['exito' => false, 'mensaje' => 'No se pudo consultar Decolecta API']);
            exit;
        }

        $json = json_decode($respuesta, true);

        // Decolecta devuelve { "error": "..." } en caso de fallo
        if (!is_array($json) || isset($json['error'])) {
            $mensaje = is_array($json) ? ($json['error'] ?? $json['message'] ?? 'Documento no encontrado') : 'Documento no encontrado';
            echo json_encode(['exito' => false, 'mensaje' => $mensaje]);
            exit;
        }

        if (strlen($documentoLimpio) === 8) {
            // RENIEC DNI
            $apellidoPaterno = trim($json['first_last_name']  ?? '');
            $apellidoMaterno = trim($json['second_last_name'] ?? '');
            $nombres         = trim($json['first_name']       ?? '');
            $nombreCompleto  = trim($json['full_name'] ?? "$apellidoPaterno $apellidoMaterno $nombres");

            // Verificar si es empleado
            $esEmpleado = false;
            try {
                $db = Conexion::conectar();
                $st = $db->prepare("SELECT id_usuario FROM usuarios WHERE dni = ? AND estado = 1");
                $st->execute([$documentoLimpio]);
                if ($st->rowCount() > 0) $esEmpleado = true;
            } catch (Exception $e) {}

            echo json_encode([
                'exito'       => true,
                'documento'   => $documentoLimpio,
                'nombre'      => $nombreCompleto,
                'nombres'     => $nombres,
                'apellidos'   => trim("$apellidoPaterno $apellidoMaterno"),
                'tipo'        => 'DNI',
                'es_empleado' => $esEmpleado
            ]);
            exit;
        }

        // SUNAT RUC: devuelve razon_social, estado, condicion, etc.
        echo json_encode([
            'exito'     => true,
            'documento' => $documentoLimpio,
            'nombre'    => $json['razon_social'] ?? '',
            'tipo'      => 'RUC',
        ]);
        exit;
    }

    private function obtenerTokenApi(): string
    {
        // Variable de entorno principal para Decolecta
        $token = getenv('DECOLECTA_TOKEN');
        if (!empty($token)) {
            return trim((string) $token);
        }

        if (!empty($_ENV['DECOLECTA_TOKEN'])) {
            return trim((string) $_ENV['DECOLECTA_TOKEN']);
        }

        if (!empty($_SERVER['DECOLECTA_TOKEN'])) {
            return trim((string) $_SERVER['DECOLECTA_TOKEN']);
        }

        if (defined('DECOLECTA_TOKEN') && DECOLECTA_TOKEN !== '') {
            return trim((string) DECOLECTA_TOKEN);
        }

        return '';
    }

    private function consumirDecolecta(string $url, string $tokenApi)
    {
        $cabeceras = [
            "Authorization: Bearer {$tokenApi}",
            "Accept: application/json",
            "Content-Type: application/json",
        ];

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_HTTPHEADER     => $cabeceras,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ]);

            $respuesta   = curl_exec($ch);
            $errorCurl   = curl_error($ch);
            $codigoHttp  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

            // Reintento sin verificación SSL solo si es error de certificado local
            if ($respuesta === false && $errorCurl !== '' && stripos($errorCurl, 'SSL') !== false) {
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                $respuesta  = curl_exec($ch);
                $errorCurl  = curl_error($ch);
                $codigoHttp = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                error_log("Decolecta API: reintento sin verificacion SSL por error local");
            }

            curl_close($ch);

            if ($respuesta === false || $codigoHttp < 200 || $codigoHttp >= 300) {
                error_log("Decolecta API error cURL: {$errorCurl} HTTP {$codigoHttp}");
                return false;
            }

            return $respuesta;
        }

        // Fallback con file_get_contents si cURL no está disponible
        $opciones = [
            'http' => [
                'method'  => 'GET',
                'header'  => "Authorization: Bearer {$tokenApi}\r\nAccept: application/json\r\n",
                'timeout' => 20,
            ],
        ];

        $contexto = stream_context_create($opciones);
        return @file_get_contents($url, false, $contexto);
    }
}
?>
