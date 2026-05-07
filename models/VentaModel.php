<?php
require_once(__DIR__ . '/../conexion.php');
class VentaModel
{

    private $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::conectar();
    }

    public function obtenerClientePorId($id)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error obtener cliente: " . $e->getMessage());
        }
    }

    public function buscarClientePorDocumento($documento)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE documento = ?");
            $stmt->execute([$documento]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error buscar cliente: " . $e->getMessage());
        }
    }

    public function obtenerCorrelativo($tipo)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM series_comprobantes WHERE tipo_comprobante = ?");
            $stmt->execute([$tipo]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error obtener correlativo: " . $e->getMessage());
        }
    }

    public function actualizarCorrelativo($id, $nuevo)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE series_comprobantes SET correlativo_actual = ? WHERE id = ?");
            return $stmt->execute([$nuevo, $id]);
        } catch (PDOException $e) {
            die("Error actualizar correlativo: " . $e->getMessage());
        }
    }

    public function registrarVenta($data)
    {
        try {
            $this->pdo->beginTransaction();

            // Asegurar que el cliente existe (especialmente para Público en General ID:1)
            if ($data['id_cliente'] == 1) {
                $checkCl = $this->pdo->prepare("SELECT id FROM clientes WHERE id = 1");
                $checkCl->execute();
                if ($checkCl->rowCount() === 0) {
                    $this->pdo->prepare("INSERT INTO clientes (id, documento, nombre, estado) VALUES (1, '00000000', 'PÚBLICO EN GENERAL', 1)")->execute();
                }
            }


            $productos = is_string($data['productos'])
                ? json_decode($data['productos'], true)
                : $data['productos'];

            $cuotas = is_string($data['cuotas'])
                ? json_decode($data['cuotas'], true)
                : $data['cuotas'];

            if (! is_array($productos) || count($productos) == 0) {
                echo json_encode([
                    "exito"   => false,
                    "mensaje" => "No hay productos",
                ]);
                exit;
            }

            $serieData    = $this->obtenerCorrelativo($data['tipo_comprobante']);
            $nSerie       = $serieData['serie'];
            $nCorrelativo = $serieData['correlativo_actual'] + 1;

            $nDocumento = $nSerie . '-' . str_pad($nCorrelativo, 8, '0', STR_PAD_LEFT);

            $formaPago = strtoupper(trim($data['forma_pago'] ?? ''));

            $formaPago = str_replace(
                ['Á', 'É', 'Í', 'Ó', 'Ú'],
                ['A', 'E', 'I', 'O', 'U'],
                $formaPago
            );

            if ($formaPago === 'CREDITO') {
                $progresoInicial = "0/" . intval($data['num_cuotas']);
            } else {
                $progresoInicial = "0/0";
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO ventas (
                    id_cliente,
                    id_usuario,
                    tipo_comprobante,
                    serie,
                    correlativo,
                    nro_documento,
                    fecha,
                    forma_pago,
                    total,
                    pago_inicial,
                    deuda_total,
                    num_cuotas,
                    periodicidad,
                    progreso_credito,
                    estado_credito
                    ) VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->execute([
                $data['id_cliente'],
                $data['id_usuario'],
                $data['tipo_comprobante'],
                $nSerie,
                $nCorrelativo,
                $nDocumento,
                $formaPago,
                $data['total'],
                $data['pago_inicial'],
                $data['deuda_total'],
                $data['num_cuotas'],
                $data['periodicidad'],
                $progresoInicial,
                $data['estado_credito'],
            ]);

            $idVenta = $this->pdo->lastInsertId();

            $updStock = $this->pdo->prepare("
                UPDATE productos
                SET stock = stock - ?
                WHERE id = ? AND stock >= ?
            ");

            foreach ($productos as $p) {
                $cantidad = intval($p['cantidad'] ?? 0);

                if ($cantidad <= 0) {
                    throw new PDOException("Cantidad inválida para el producto ID: " . ($p['id_producto'] ?? 'N/A'));
                }

                $stmt2 = $this->pdo->prepare("
                    INSERT INTO ventas_detalle (id_venta, id_producto, nombre_producto, cantidad, precio_unitario, descuento, subtotal)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt2->execute([
                    $idVenta,
                    $p['id_producto'],
                    $p['nombre_producto'],
                    $p['cantidad'],
                    $p['precio_unitario'],
                    $p['descuento'],
                    $p['subtotal'],
                ]);

                $updStock->execute([
                    $cantidad,
                    $p['id_producto'],
                    $cantidad,
                ]);

                if ($updStock->rowCount() === 0) {
                    throw new PDOException("Stock insuficiente para el producto ID: " . $p['id_producto']);
                }
            }

            if ($data['forma_pago'] == 'CREDITO') {

                foreach ($cuotas as $c) {
                    $stmt3 = $this->pdo->prepare("
                        INSERT INTO ventas_cuotas (
                        id_venta,
                        numero_cuota,
                        fecha_programada,
                        monto_cuota, estado,
                        monto_pagado,
                        saldo)
                        VALUES (?, ?, ?, ?, 'PENDIENTE', 0, ?)
                    ");
                    $stmt3->execute([
                        $idVenta,
                        $c['numero_cuota'],
                        $c['fecha'],
                        $c['monto'],
                        $c['monto'],
                    ]);
                }
            }

            $totalCuotas   = count($cuotas);
            $progresoTexto = "0/$totalCuotas";

            $upd = $this->pdo->prepare("
                UPDATE ventas
                SET progreso_credito = ?, estado_credito = 'PENDIENTE'
                WHERE id_venta = ?
            ");
            $upd->execute([$progresoTexto, $idVenta]);

            $this->actualizarCorrelativo($serieData['id'], $nCorrelativo);

            $this->pdo->commit();
            return $idVenta;

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            echo json_encode(["exito" => false, "mensaje" => "Error registrar venta: " . $e->getMessage()]);
            exit;
        }
    }

    public function listarVentas()
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT
                    v.id_venta,
                    v.nro_documento,
                    c.nombre AS cliente,
                    u.nombre AS vendedor,
                    v.fecha,
                    v.total,
                    v.forma_pago,
                    v.deuda_total,
                    v.estado_credito,
                    v.progreso_credito,
                    v.num_cuotas
                FROM ventas v
                INNER JOIN clientes c ON v.id_cliente = c.id
                INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
                ORDER BY v.id_venta ASC
            ");
            $stmt->execute();

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $k => $v) {

                $forma = strtoupper(trim($v['forma_pago']));

                if ($forma !== 'CREDITO') {
                    $v['progreso_credito_text']       = "-";
                    $v['progreso_credito_porcentaje'] = 0;
                    $result[$k]                       = $v;
                    continue;
                }

                if (empty($v['progreso_credito'])) {
                    $v['progreso_credito_text']       = "0/" . $v['num_cuotas'];
                    $v['progreso_credito_porcentaje'] = 0;
                    $result[$k]                       = $v;
                    continue;
                }

                $partes = explode('/', $v['progreso_credito']);

                $pagadas = intval($partes[0] ?? 0);
                $total   = intval($partes[1] ?? 0);

                $porcentaje = ($total > 0)
                    ? round(($pagadas / $total) * 100)
                    : 0;

                $v['progreso_credito_text']       = $v['progreso_credito'];
                $v['progreso_credito_porcentaje'] = $porcentaje;

                $result[$k] = $v;
            }

            return $result;

        } catch (PDOException $e) {

            die("Error listar ventas: " . $e->getMessage());
        }
    }

    public function obtenerDetalleVenta($id)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT v.*, c.nombre AS cliente, u.nombre AS vendedor
                FROM ventas v
                INNER JOIN clientes c ON v.id_cliente = c.id
                INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
                WHERE v.id_venta = ?
            ");
            $stmt->execute([$id]);
            $venta = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt2 = $this->pdo->prepare("SELECT * FROM ventas_detalle WHERE id_venta = ?");
            $stmt2->execute([$id]);
            $detalle = $stmt2->fetchAll(PDO::FETCH_ASSOC);

            $stmt3 = $this->pdo->prepare("SELECT * FROM ventas_cuotas WHERE id_venta = ?");
            $stmt3->execute([$id]);
            $cuotas = $stmt3->fetchAll(PDO::FETCH_ASSOC);

            return [
                "venta"   => $venta,
                "detalle" => $detalle,
                "cuotas"  => $cuotas,
            ];

        } catch (PDOException $e) {
            die("Error detalle venta: " . $e->getMessage());
        }
    }

    public function actualizarProgresoYDeuda($idVenta)
    {

        try {

            $stmt = $this->pdo->prepare("
               SELECT COUNT(*) as total
               FROM ventas_cuotas
               WHERE id_venta = ?
            ");
            $stmt->execute([$idVenta]);
            $total = $stmt->fetchColumn();

            $stmt2 = $this->pdo->prepare("
               SELECT COUNT(*) as pagadas
               FROM ventas_cuotas
               WHERE id_venta = ? AND estado = 'PAGADA'
            ");
            $stmt2->execute([$idVenta]);
            $pagadas = $stmt2->fetchColumn();

            $stmt3 = $this->pdo->prepare("
               SELECT SUM(saldo) as deuda
               FROM ventas_cuotas
               WHERE id_venta = ?
            ");
            $stmt3->execute([$idVenta]);
            $deuda = $stmt3->fetchColumn() ?? 0;

            if ($pagadas == 0) {
                $estadoCredito = "PENDIENTE";
            } elseif ($pagadas < $total) {
                $estadoCredito = "PARCIAL";
            } else {
                $estadoCredito = "PAGADO";
            }

            $stmt4 = $this->pdo->prepare("
               UPDATE ventas
               SET progreso_credito = ?, deuda_total = ?, estado_credito = ?
               WHERE id_venta = ?
            ");
            $stmt4->execute([
                "$pagadas/$total",
                $deuda,
                $estadoCredito,
                $idVenta,
            ]);

        } catch (PDOException $e) {
            die("Error actualizar progreso: " . $e->getMessage());
        }
    }

    public function pagarCuota($id_cuota)
    {
        try {

            $stmtVenta = $this->pdo->prepare("
            SELECT v.estado_credito
            FROM ventas_cuotas c
            INNER JOIN ventas v ON v.id_venta = c.id_venta
            WHERE c.id_cuota = ?
        ");
            $stmtVenta->execute([$id_cuota]);
            $estadoVenta = $stmtVenta->fetchColumn();

            if ($estadoVenta === "ANULADA") {
                return [
                    "exito"   => false,
                    "mensaje" => "No se puede pagar una cuota de una venta anulada",
                ];
            }

            $stmt = $this->pdo->prepare("
            SELECT id_venta, monto_cuota, numero_cuota
            FROM ventas_cuotas
            WHERE id_cuota = ?
        ");
            $stmt->execute([$id_cuota]);
            $cuota = $stmt->fetch(PDO::FETCH_ASSOC);

            if (! $cuota) {
                return ["exito" => false, "mensaje" => "Cuota no encontrada"];
            }

            $montoCuota = $cuota['monto_cuota'];
            $idVenta    = $cuota['id_venta'];
            $numCuota   = $cuota['numero_cuota'];

            if ($numCuota > 1) {

                $stmtPrev = $this->pdo->prepare("
                SELECT estado
                FROM ventas_cuotas
                WHERE id_venta = ? AND numero_cuota = ?
            ");
                $stmtPrev->execute([$idVenta, $numCuota - 1]);

                $estadoAnterior = $stmtPrev->fetchColumn();

                if ($estadoAnterior !== 'PAGADA') {
                    return [
                        "exito"   => false,
                        "mensaje" => "Debe pagar primero la cuota anterior",
                    ];
                }
            }

            $upd = $this->pdo->prepare("
            UPDATE ventas_cuotas
            SET monto_pagado = ?,
                saldo = 0,
                estado = 'PAGADA',
                fecha_pago = NOW()
            WHERE id_cuota = ?
        ");
            $upd->execute([$montoCuota, $id_cuota]);

            $this->actualizarProgresoYDeuda($idVenta);

            return ["exito" => true, "mensaje" => "Cuota pagada correctamente"];

        } catch (PDOException $e) {
            return ["exito" => false, "mensaje" => "Error pagar cuota: " . $e->getMessage()];
        }
    }



    public function validarClaveSupervisor($claveIngresada)
    {
        try {
            $stmt      = $this->pdo->query("SELECT clave FROM autenticacion_editar LIMIT 1");
            $claveReal = $stmt->fetchColumn();

            if (! $claveReal) {
                return false;
            }

            if (password_verify($claveIngresada, $claveReal)) {
                return true;
            }

            // Compatibilidad con claves antiguas en texto plano.
            return hash_equals((string) $claveReal, (string) $claveIngresada);

        } catch (PDOException $e) {
            return false;
        }
    }

    public function obtenerVentaCompleta($idVenta)
    {

        $stmt = $this->pdo->prepare("
        SELECT v.*, c.nombre AS cliente, c.documento, u.nombre AS vendedor
        FROM ventas v
        LEFT JOIN clientes c ON v.id_cliente = c.id
        LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
        WHERE v.id_venta = ?
    ");
        $stmt->execute([$idVenta]);
        $venta = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $this->pdo->prepare("
        SELECT vd.*, p.stock
        FROM ventas_detalle vd
        LEFT JOIN productos p ON p.id = vd.id_producto
        WHERE vd.id_venta = ?
    ");
        $stmt->execute([$idVenta]);
        $detalle = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->pdo->prepare("
        SELECT *
        FROM ventas_cuotas
        WHERE id_venta = ?
        ORDER BY numero_cuota ASC
    ");
        $stmt->execute([$idVenta]);
        $cuotas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            "venta"   => $venta,
            "detalle" => $detalle,
            "cuotas"  => $cuotas,
        ];
    }

    public function guardarEdicion($data)
    {
        try {
            $this->pdo->beginTransaction();

            $idVenta     = $data["id_venta"];
            $formaPago   = $data["forma_pago"];
            $total       = $data["total"];
            $pagoInicial = $data["pago_inicial"];

            $productos = json_decode($data["productos"], true);
            $cuotas    = json_decode($data["cuotas"], true);

            $updVenta = $this->pdo->prepare("
            UPDATE ventas
            SET forma_pago = ?,
                total = ?,
                pago_inicial = ?,
                deuda_total = ?
            WHERE id_venta = ?
        ");

            $deuda = $total - $pagoInicial;

            $updVenta->execute([
                $formaPago,
                $total,
                $pagoInicial,
                $deuda,
                $idVenta,
            ]);

            // 2. Sincronizar productos (Borrar y volver a insertar para simplicidad en edición)
            $delDet = $this->pdo->prepare("DELETE FROM ventas_detalle WHERE id_venta = ?");
            $delDet->execute([$idVenta]);

            foreach ($productos as $p) {
                $descuento = floatval($p["descuento"] ?? 0);
                $subtotal = max(($p["cantidad"] * $p["precio_unitario"]) - $descuento, 0);

                $insDet = $this->pdo->prepare("
                    INSERT INTO ventas_detalle (id_venta, id_producto, nombre_producto, cantidad, precio_unitario, descuento, subtotal)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");

                $insDet->execute([
                    $idVenta,
                    $p["id_producto"],
                    $p["nombre_producto"],
                    $p["cantidad"],
                    $p["precio_unitario"],
                    $descuento,
                    $subtotal,
                ]);
            }

            if ($formaPago === "CREDITO") {

                foreach ($cuotas as $c) {

                    $q = $this->pdo->prepare("
                    SELECT estado
                    FROM ventas_cuotas
                    WHERE id_cuota = ?
                ");
                    $q->execute([$c["id_cuota"]]);
                    $estado = $q->fetchColumn();

                    if ($estado === "PAGADA") {
                        continue;
                    }

                    $updC = $this->pdo->prepare("
                    UPDATE ventas_cuotas
                    SET fecha_programada = ?,
                        monto_cuota = ?,
                        saldo = ?
                    WHERE id_cuota = ?
                ");

                    $updC->execute([
                        $c["fecha"],
                        $c["monto"],
                        $c["monto"],
                        $c["id_cuota"],
                    ]);
                }
            }

            $this->pdo->commit();

            return ["exito" => true];

        } catch (PDOException $e) {

            $this->pdo->rollBack();
            return [
                "exito"   => false,
                "mensaje" => "Error al actualizar: " . $e->getMessage(),
            ];
        }
    }

    public function obtenerVentaPorId($id)
    {
        try {
            $sql = "SELECT
                    v.id_venta,
                    v.fecha,
                    v.total,
                    c.nombre AS cliente,
                    u.nombre AS vendedor
                FROM ventas v
                LEFT JOIN clientes c ON c.id = v.id_cliente
                LEFT JOIN usuarios u ON u.id_usuario = v.id_usuario
                WHERE v.id_venta = ?";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Error obtener venta por ID: " . $e->getMessage());
        }
    }

    public function obtenerDetalleVenta2($id)
    {
        try {
            $sql = "SELECT
                    d.cantidad,
                    d.precio_unitario,
                    d.subtotal,
                    d.nombre_producto
                FROM ventas_detalle d
                WHERE d.id_venta = ?";

            $stm = $this->pdo->prepare($sql);
            $stm->execute([$id]);
            return $stm->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die('Error obtener detalles: ' . $e->getMessage());
        }
    }



    public function anularVenta($id)
    {
        try {
            $this->pdo->beginTransaction();


            
            // 1. Cambiar estado de la venta
            $stmt = $this->pdo->prepare("UPDATE ventas SET estado_credito = 'ANULADA', deuda_total = 0 WHERE id_venta = ?");
            $stmt->execute([$id]);

            // 2. Devolver stock de productos
            $stmt2 = $this->pdo->prepare("SELECT id_producto, cantidad FROM ventas_detalle WHERE id_venta = ?");
            $stmt2->execute([$id]);
            $productos = $stmt2->fetchAll(PDO::FETCH_ASSOC);

            foreach ($productos as $p) {
                $stmt3 = $this->pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
                $stmt3->execute([$p['cantidad'], $p['id_producto']]);
            }

            // 3. Anular cuotas si existen
            $stmt4 = $this->pdo->prepare("UPDATE ventas_cuotas SET estado = 'ANULADA', saldo = 0 WHERE id_venta = ?");
            $stmt4->execute([$id]);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}
