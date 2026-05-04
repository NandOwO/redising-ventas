<?php
require_once(__DIR__ . '/../conexion.php');

class ReporteModel
{

    private $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::conectar();
    }

    // Productos con bajo stock
    public function obtenerBajoStock()
    {
        try {
            $sql = "
                SELECT p.id, p.nombre, p.stock, p.stock_minimo, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.id_categoria
                WHERE p.stock < p.stock_minimo AND p.estado = 1
                ORDER BY p.stock ASC
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Error reporte bajo stock: " . $e->getMessage());
        }
    }

    // Top 5 productos más vendidos
    public function topProductosVendidos()
    {
        try {
            $sql = "
                 SELECT
                d.id_producto AS id,
                d.nombre_producto AS nombre,
                SUM(d.cantidad) AS cantidad_vendida,
                SUM(d.subtotal) AS ingresos
            FROM ventas_detalle d
            GROUP BY d.id_producto, d.nombre_producto
            ORDER BY cantidad_vendida DESC
            LIMIT 5
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Error top vendidos: " . $e->getMessage());
        }
    }

    public function vendedorTop()
    {
        try {
            $sql = "SELECT
                    u.nombre AS vendedor,
                    SUM(d.cantidad) AS total_productos,
                    SUM(v.total) AS total_ventas
                FROM ventas v
                INNER JOIN usuarios u ON u.id_usuario = v.id_usuario
                INNER JOIN ventas_detalle d ON d.id_venta = v.id_venta
                GROUP BY u.id_usuario
                ORDER BY total_ventas DESC
                LIMIT 1";

            $query = $this->pdo->prepare($sql);
            $query->execute();
            return $query->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function obtenerVentasPorMes()
    {
        $sql = "SELECT MONTH(fecha) AS mes, SUM(total) AS total_ventas
            FROM ventas
            WHERE YEAR(fecha) = YEAR(CURRENT_DATE)
            GROUP BY MONTH(fecha)
            ORDER BY mes";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function top3ProductosVendidos()
    {
        try {
            $sql = "
            SELECT
                p.id AS id,
                p.nombre AS nombre,
                c.nombre AS categoria_nombre,
                SUM(d.cantidad) AS ventas,
                SUM(d.subtotal) AS ingresos
            FROM ventas_detalle d
            INNER JOIN productos p ON p.id = d.id_producto
            LEFT JOIN categorias c ON c.id = p.id_categoria
            GROUP BY p.id, p.nombre, c.nombre
            ORDER BY ventas DESC
            LIMIT 3
        ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Error top 3 vendidos: " . $e->getMessage());
        }
    }

    public function ventasDelDia()
    {
        $sql = "SELECT SUM(total) AS ventas_hoy
            FROM ventas
            WHERE DATE(fecha) = CURDATE()";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cantidadVentasHoy()
    {
        $sql = "SELECT COUNT(*) AS cantidad_hoy
            FROM ventas
            WHERE DATE(fecha) = CURDATE()";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function productosVendidosHoy()
    {
        $sql = "SELECT SUM(d.cantidad) AS productos_hoy
            FROM ventas_detalle d
            INNER JOIN ventas v ON v.id_venta = d.id_venta
            WHERE DATE(v.fecha) = CURDATE()";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function vendedorTopHoy()
    {
        $sql = "SELECT
                u.nombre AS vendedor,
                SUM(v.total) AS total_ventas
            FROM ventas v
            INNER JOIN usuarios u ON u.id_usuario = v.id_usuario
            WHERE DATE(v.fecha) = CURDATE()
            GROUP BY u.id_usuario
            ORDER BY total_ventas DESC
            LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
