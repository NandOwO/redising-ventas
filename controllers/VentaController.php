<?php
require_once(__DIR__ . '/../models/VentaModel.php');
require_once(__DIR__ . '/../models/ClienteModel.php');

class VentaController
{

    private $ventaModel;
    private $clienteModel;

    public function __construct()
    {
        $this->ventaModel = new VentaModel();
        $this->clienteModel = new ClienteModel();
    }

    public function listarVentas()
    {
        $ventas = $this->ventaModel->listarVentas();
        require_once __DIR__ . '/../views/ventas.php';
    }

    public function obtenerCorrelativo($tipo)
    {
        header('Content-Type: application/json');
        $data = $this->ventaModel->obtenerCorrelativo($tipo);

        if ($data) {
            $siguiente = $data['correlativo_actual'] + 1;
            $nro = $data['serie'] . '-' . str_pad($siguiente, 8, '0', STR_PAD_LEFT);
            echo json_encode([
                'exito' => true,
                'serie' => $data['serie'],
                'correlativo' => $siguiente,
                'nro_documento' => $nro,
            ]);
        } else {
            echo json_encode(['exito' => false]);
        }

        exit;
    }

    public function buscarClientePorDocumento($documento)
    {
        header('Content-Type: application/json');

        $cliente = $this->clienteModel->buscarPorDocumento($documento);

        if ($cliente) {
            // Verificar si es empleado
            $esEmpleado = false;
            try {
                $db = Conexion::conectar();
                $st = $db->prepare("SELECT id_usuario FROM usuarios WHERE dni = ? AND estado = 1");
                $st->execute([$documento]);
                if ($st->rowCount() > 0) $esEmpleado = true;
            } catch (Exception $e) {}

            $cliente['es_empleado'] = $esEmpleado;

            echo json_encode([
                'exito' => true,
                'nuevo' => false,
                'cliente' => $cliente,
            ]);
            exit;
        }

        echo json_encode([
            'exito' => false,
            'mensaje' => 'NO_EXISTE_EN_BD',
        ]);
        exit;
    }

    public function guardarVenta($data)
    {

        if (ob_get_length()) {
            ob_clean();
        }

        header('Content-Type: application/json; charset=utf-8');

        $productos = json_decode($data['productos'], true);
        $cuotas = json_decode($data['cuotas'], true);

        if (!is_array($productos) || count($productos) == 0) {

            echo json_encode([
                'exito' => false,
                'mensaje' => 'No hay productos',
            ]);
            exit;
        }

        $idCliente = isset($data['id_cliente']) && is_numeric($data['id_cliente'])
            ? intval($data['id_cliente'])
            : 0;

        if ($idCliente <= 0) {
            $idCliente = 1; // Default a Público en General
        }

        $venta = [
            'id_cliente' => $idCliente,
            'id_usuario' => $_SESSION['id_usuario'],
            'tipo_comprobante' => $data['tipo_comprobante'],
            'forma_pago' => $data['forma_pago'],
            'total' => $data['total'],
            'pago_inicial' => $data['pago_inicial'],
            'deuda_total' => $data['deuda_total'],
            'num_cuotas' => $data['num_cuotas'],
            'periodicidad' => $data['periodicidad'],
            'estado_credito' => ($data['forma_pago'] === 'CREDITO') ? 'PENDIENTE' : 'PAGADO',
            'productos' => $data['productos'],
            'cuotas' => $data['cuotas'],
        ];

        $idVenta = $this->ventaModel->registrarVenta($venta);

        echo json_encode([
            'exito' => true,
            'mensaje' => 'Venta registrada',
            'id_venta' => $idVenta,
        ]);

        exit;
    }

    public function obtenerDetalleVenta($id)
    {
        header('Content-Type: application/json');
        $detalle = $this->ventaModel->obtenerDetalleVenta($id);
        echo json_encode($detalle);
        exit;
    }

    public function pagarCuota($id_cuota)
    {
        if (ob_get_length()) {
            ob_clean();
        }

        header('Content-Type: application/json; charset=utf-8');

        $resp = $this->ventaModel->pagarCuota($id_cuota);

        echo json_encode($resp);
        exit;
    }

    public function crearClienteAuto($doc, $nombre, $direccion = null, $telefono = null, $correo = null)
    {
        $id = $this->clienteModel->crearClienteAutomatico($doc, $nombre, $direccion, $telefono, $correo);
        echo json_encode(["id" => $id]);
        exit;
    }

    public function buscarClienteBD($documento)
    {
        header('Content-Type: application/json');

        $cliente = $this->clienteModel->buscarPorDocumento($documento);

        if ($cliente) {
            echo json_encode([
                'exito' => true,
                'cliente' => [
                    'id_cliente' => $cliente['id'],
                    'documento' => $cliente['documento'],
                    'nombre_completo' => $cliente['nombre'],
                ],
            ]);
        } else {
            echo json_encode(['exito' => false]);
        }
        exit;
    }

    public function getVentas()
    {
        return $this->ventaModel->listarVentas();
    }

    public function anularVenta($idVenta)
    {

        if (ob_get_length()) {
            ob_clean();
        }

        header('Content-Type: application/json');

        $this->ventaModel->anularVenta($idVenta);

        echo json_encode(["exito" => true, "mensaje" => "Venta anulada correctamente"]);
        exit;
    }

    public function validarSupervisor($clave)
    {
        header('Content-Type: application/json');

        $valido = $this->ventaModel->validarClaveSupervisor($clave);

        echo json_encode([
            "exito" => $valido,
        ]);

        exit;
    }

    public function obtenerVenta($id)
    {
        $data = $this->ventaModel->obtenerVentaCompleta($id);
        echo json_encode($data);
        exit;
    }

    public function guardarEdicion($data)
    {
        header('Content-Type: application/json');

        $resp = $this->ventaModel->guardarEdicion($data);

        echo json_encode($resp);
        exit;
    }

}
