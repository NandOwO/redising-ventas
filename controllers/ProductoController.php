<?php
// Incluye el archivo del modelo para poder interactuar con la base de datos.
require_once (__DIR__ . '/../models/ProductoModel.php');

class ProductoController {

    private $productoModel;

    public function __construct() {
        $this->productoModel = new ProductoModel();
    }

    
    public function obtenerProducto($id) {
        header('Content-Type: application/json');
        echo json_encode($this->productoModel->obtenerPorId($id));
        exit;
    }

    //crear y editar producto
    public function guardarProducto($data, $file) {

        $id = !empty($data['id']) ? intval($data['id']) : null;

        $nombre = trim($data['nombre']);
        $descripcion = trim($data['descripcion']);
        $precio = floatval($data['precio']);
        $id_categoria = intval($data['id_categoria']);
        $id_proveedor = !empty($data['id_proveedor']) ? intval($data['id_proveedor']) : null;

        $stock = intval($data['stock_actual']);
        $stock_minimo = intval($data['stock_minimo']);

        $imagen_actual = $data['imagen_actual'] ?? '';
        $imagen_url = $imagen_actual;

        $tipo_imagen = $data['tipo_imagen'] ?? 'local';
        if ($tipo_imagen === 'web' && !empty($data['imagen_url_web'])) {
            $imagen_url = trim($data['imagen_url_web']);
        }

        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $rutaUploadReal = realpath($uploadDir);

        
        if (isset($file['imagen']) && $file['imagen']['error'] === UPLOAD_ERR_OK) {
            $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            $tipoMime = mime_content_type($file['imagen']['tmp_name']) ?: '';
            if (!in_array($tipoMime, $tiposPermitidos, true)) {
                http_response_code(400);
                echo "Tipo de imagen no permitido";
                exit;
            }

            $fileName = uniqid() . '-' . basename($file['imagen']['name']);
            $targetFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($file['imagen']['tmp_name'], $targetFilePath)) {

                
                $imagen_url = 'uploads/' . $fileName;

                
                if ($id && !empty($imagen_actual)) {
                    $rutaAnterior = realpath(__DIR__ . '/../' . ltrim($imagen_actual, '/\\'));
                    if ($rutaAnterior !== false && $rutaUploadReal !== false) {
                        $basePermitida = rtrim(str_replace('\\', '/', $rutaUploadReal), '/') . '/';
                        $rutaNormalizada = str_replace('\\', '/', $rutaAnterior);
                        if (strpos($rutaNormalizada, $basePermitida) === 0 && file_exists($rutaAnterior)) {
                            unlink($rutaAnterior);
                        }
                    }
                }
            }
        }

        
        if ($id) {
            
            $this->productoModel->actualizar(
                $id,
                $nombre,
                $descripcion,
                $precio,
                $imagen_url,
                $id_categoria,
                $stock,
                $stock_minimo,
                $id_proveedor
            );
        } else {
            
            $this->productoModel->crear(
                $nombre,
                $descripcion,
                $precio,
                $imagen_url,
                $id_categoria,
                $stock,
                $stock_minimo,
                $id_proveedor
            );
        }

        echo "OK";
        exit;
    }

    
    public function eliminarProducto($id) {
        $this->productoModel->eliminar($id);
        echo "OK";
        exit;
    }

    public function cambiarEstadoProducto($id, $estado) {
        $this->productoModel->cambiarEstado($id, $estado);
        echo "OK";
        exit;
    }

    public function restaurarProducto($id) {
        $this->productoModel->restaurar($id);
        echo "OK";
        exit;
    }

    public function eliminarProductoDefinitivo($id) {
        $this->productoModel->eliminarDefinitivamente($id);
        echo "OK";
        exit;
    }
}
?>
