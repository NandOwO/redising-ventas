<?php
require_once(__DIR__ . '/../conexion.php');

class InventarioModel
{

    private $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::conectar();
    }

    
    public function obtenerProductos()
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON p.id_categoria = c.id
                WHERE p.estado = 1";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

   
    public function registrarAjuste($data)
    {
        $this->pdo->beginTransaction();

        try {
            
            $cantidad = intval($data['cantidad'] ?? 0);
            if ($cantidad <= 0) {
                throw new Exception('Cantidad invalida');
            }

            if ($data['tipo'] === 'ENTRADA') {
                $sql = "UPDATE productos SET stock = stock + ? WHERE id = ?";
                $params = [$cantidad, $data['id_producto']];
            } else {
                $sql = "UPDATE productos SET stock = stock - ? WHERE id = ? AND stock >= ?";
                $params = [$cantidad, $data['id_producto'], $cantidad];
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            if ($stmt->rowCount() === 0) {
                throw new Exception('Stock insuficiente');
            }

            $sql2 = "INSERT INTO inventario_historial
                    (id_producto, tipo_movimiento, cantidad, numero_documento, usuario)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt2 = $this->pdo->prepare($sql2);
            $stmt2->execute([
                $data['id_producto'],
                $data['tipo'],
                $cantidad,
                $data['documento'],
                $_SESSION['nombre'],
            ]);

            $this->pdo->commit();
            return true;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

   
    public function historialPorProducto($id)
    {
        $sql = "SELECT * FROM inventario_historial
                WHERE id_producto = ?
                ORDER BY fecha DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function ventasPorProducto($id)
    {

        $sql = "SELECT
                vd.cantidad,
                vd.subtotal,
                v.fecha,
                v.id_venta,
                c.nombre AS cliente
            FROM ventas_detalle vd
            INNER JOIN ventas v
                ON vd.id_venta = v.id_venta
            LEFT JOIN clientes c
                ON v.id_cliente = c.id
            WHERE vd.id_producto = ?
            ORDER BY v.fecha DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
