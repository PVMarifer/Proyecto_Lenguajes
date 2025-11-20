<?php
require_once '../config/Conexion.php';
 
class TablaProductos extends Conexion
{
    protected static $cnx;
    private $id_Producto;
    private $nombre_Producto;
    private $descripcion_Producto;
    private $precio_Producto;
    private $existencias_Producto;
 
    public function __construct()
    {
    }
 
    public function getId_Producto()
    {
        return $this->id_Producto;
    }
 
    public function setId_Producto($id_Producto)
    {
        $this->id_Producto = $id_Producto;
    }
 
    public function getNombre_Producto()
    {
        return $this->nombre_Producto;
    }
 
    public function setNombre_Producto($nombre_Producto)
    {
        $this->nombre_Producto = $nombre_Producto;
    }
 
    public function getDescripcion_Producto()
    {
        return $this->descripcion_Producto;
    }
 
    public function setDescripcion_Producto($descripcion_Producto)
    {
        $this->descripcion_Producto = $descripcion_Producto;
    }
 
    public function getPrecio_Producto()
    {
        return $this->precio_Producto;
    }
 
    public function setPrecio_Producto($precio_Producto)
    {
        $this->precio_Producto = $precio_Producto;
    }
 
    public function getExistencias_Producto()
    {
        return $this->existencias_Producto;
    }
 
    public function setExistencias_Producto($existencias_Producto)
    {
        $this->existencias_Producto = $existencias_Producto;
    }
 
    public static function getConexion()
    {
        self::$cnx = Conexion::conectar();
    }
 
    public static function desconectar()
    {
        self::$cnx = null;
    }
 
    public static function agregar($id_Producto, $nombre_Producto, $descripcion_Producto, $precio_Producto, $existencias_Producto)
    {
        try {
            $conexion = Conexion::conectar();

            // Preparar la llamada al procedimiento almacenado
            $query = "BEGIN AgregarProducto(:id_Producto, :nombre_Producto, :descripcion_Producto, :precio_Producto, :existencias_Producto); END;";
            $statement = $conexion->prepare($query);

            // Bind de los parámetros
            $statement->bindParam(":id_Producto", $id_Producto, PDO::PARAM_STR);
            $statement->bindParam(":nombre_Producto", $nombre_Producto, PDO::PARAM_STR);
            $statement->bindParam(":descripcion_Producto", $descripcion_Producto, PDO::PARAM_STR);
            $statement->bindParam(":precio_Producto", $precio_Producto, PDO::PARAM_INT);
            $statement->bindParam(":existencias_Producto", $existencias_Producto, PDO::PARAM_INT);

            // Ejecutar el procedimiento almacenado
            $statement->execute();

            // Retornar un mensaje de éxito
            return "Producto agregado exitosamente.";
        } catch (PDOException $e) {
            throw new Exception("Error al agregar producto: " . $e->getMessage());
        }
    }
 
    public static function editar($id_Producto, $nombre_Producto, $descripcion_Producto, $precio_Producto, $existencias_Producto)
    {
        try {
            $conexion = Conexion::conectar();
 
            // Preparar la llamada al procedimiento almacenado
            $query = "BEGIN EditarProducto(:id_Producto, :nombre_Producto, :descripcion_Producto, :precio_Producto, :existencias_Producto); END;";
            $statement = $conexion->prepare($query);
 
            // Bind de los parámetros
            $statement->bindParam(":id_Producto", $id_Producto, PDO::PARAM_STR);
            $statement->bindParam(":nombre_Producto", $nombre_Producto, PDO::PARAM_STR);
            $statement->bindParam(":descripcion_Producto", $descripcion_Producto, PDO::PARAM_STR);
            $statement->bindParam(":precio_Producto", $precio_Producto, PDO::PARAM_INT);
            $statement->bindParam(":existencias_Producto", $existencias_Producto, PDO::PARAM_INT);
 
            // Ejecutar el procedimiento almacenado
            $statement->execute();
 
            // Retornar un mensaje de éxito
            return "Producto editado exitosamente.";
        } catch (PDOException $e) {
            throw new Exception("Error al editar producto: " . $e->getMessage());
        }
    }
 
    public static function eliminar($id_Producto)
    {
        try {
            $conexion = Conexion::conectar();
 
            // Preparar la llamada al procedimiento almacenado
            $query = "BEGIN eliminar_producto(:id_Producto); END;";
            $statement = $conexion->prepare($query);
 
            // Bind de los parámetros
            $statement->bindParam(":id_Producto", $id_Producto, PDO::PARAM_STR);
 
            // Ejecutar el procedimiento almacenado
            $statement->execute();
 
            // Retornar un mensaje de éxito
            return "Producto eliminado exitosamente.";
        } catch (PDOException $e) {
            throw new Exception("Error al eliminar producto: " . $e->getMessage());
        }
    }
 
    
    public static function listar()
    {
        try {
            $conexion = Conexion::conectar();
            $query = "SELECT * FROM Producto";
            $statement = $conexion->prepare($query);

            // Execute the statement
            $statement->execute();

            $data = array();
            while ($fila = $statement->fetch(PDO::FETCH_ASSOC)) {
                $tabla = new self();
                $tabla->setid_Producto($fila['ID_PRODUCTO']);
                $tabla->setNombre_Producto($fila['NOMBRE_PRODUCTO']);
                $tabla->setDescripcion_Producto($fila['DESCRIPCION_PRODUCTO']);
                $tabla->setPrecio_Producto($fila['PRECIO_PRODUCTO']);
                $tabla->setExistencias_Producto($fila['EXISTENCIAS_PRODUCTO']);
                $data[] = $tabla;
            }

            return $data;
        } catch (PDOException $e) {
            throw new Exception("Error al obtener los registros: " . $e->getMessage());
        }
    }
    
}
?>