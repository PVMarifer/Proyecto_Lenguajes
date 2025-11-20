<?php
require_once '../config/Conexion.php';
//Clase Model

class TablaVenta extends Conexion
{
    protected static $cnx;
    private $ID_VENTA;
    private $ID_CLIENTE;
    private $DESCRIPCION_VENTA;
    private $CANTIDADPRODUCTO;
    private $ID_EMPLEADO;
    private $ID_PRODUCTO;
    private $PRECIO_PRODUCTO;
    private $FECHA_VENTA;

    public function __construct()
    {
    }

    public function getIdVenta()
    {
        return $this->ID_VENTA;
    }

    public function setIdVenta($ID_VENTA)
    {
        $this->ID_VENTA = $ID_VENTA;
    }

    public function getIdCliente()
    {
        return $this->ID_CLIENTE;
    }

    public function setIdCliente($ID_CLIENTE)
    {
        $this->ID_CLIENTE = $ID_CLIENTE;
    }

    public function getDescripcionVenta()
    {
        return $this->DESCRIPCION_VENTA;
    }

    public function setDescripcionVenta($DESCRIPCION_VENTA)
    {
        $this->DESCRIPCION_VENTA = $DESCRIPCION_VENTA;
    }

    public function getCantidadProducto()
    {
        return $this->CANTIDADPRODUCTO;
    }

    public function setCantidadProducto($CANTIDADPRODUCTO)
    {
        $this->CANTIDADPRODUCTO = $CANTIDADPRODUCTO;
    }

    public function getIdEmpleado()
    {
        return $this->ID_EMPLEADO;
    }

    public function setIdEmpleado($ID_EMPLEADO)
    {
        $this->ID_EMPLEADO = $ID_EMPLEADO;
    }

    public function getIdProducto()
    {
        return $this->ID_PRODUCTO;
    }

    public function setIdProducto($ID_PRODUCTO)
    {
        $this->ID_PRODUCTO = $ID_PRODUCTO;
    }

    public function getPrecioProducto()
    {
        return $this->PRECIO_PRODUCTO;
    }

    public function setPrecioProducto($PRECIO_PRODUCTO)
    {
        $this->PRECIO_PRODUCTO = $PRECIO_PRODUCTO;
    }

    public function getFechaVenta()
    {
        return $this->FECHA_VENTA;
    }

    public function setFechaVenta($FECHA_VENTA)
    {
        $this->FECHA_VENTA = $FECHA_VENTA;
    }

    public static function getConexion()
    {
        self::$cnx = Conexion::conectar();
    }

    public static function desconectar()
    {
        self::$cnx = null;
    }

    public function listar()
    {
        $query = "SELECT * FROM Ventas";

        try {
            self::getConexion();
            $resultado = self::$cnx->prepare($query);
            $resultado->execute();
            $filas = $resultado->fetchAll();

            $data = array();
            foreach ($filas as $fila) {
                $tabla = new self();
                $tabla->setIdVenta($fila['ID_VENTA']);
                $tabla->setIdCliente($fila['ID_CLIENTE']);
                $tabla->setDescripcionVenta($fila['DESCRIPCION_VENTA']);
                $tabla->setCantidadProducto($fila['CANTIDADPRODUCTO']);
                $tabla->setIdEmpleado($fila['ID_EMPLEADO']);
                $tabla->setIdProducto($fila['ID_PRODUCTO']);
                $tabla->setPrecioProducto($fila['PRECIO_PRODUCTO']);
                $tabla->setFechaVenta($fila['FECHA_VENTA']);
                $data[] = $tabla;
            }

            return $data;
        } catch (PDOException $e) {
            throw new Exception("Error al obtener los registros: " . $e->getMessage());
        }
    }

    
    
    
    public function agregar($ID_VENTA, $ID_CLIENTE, $DESCRIPCION_VENTA, $CANTIDADPRODUCTO, $ID_EMPLEADO, $ID_PRODUCTO, $PRECIO_PRODUCTO, $FECHA_VENTA)
    {
        $query = "BEGIN agregar_venta(:ID_VENTA, :ID_CLIENTE, :DESCRIPCION_VENTA, :CANTIDADPRODUCTO, :ID_EMPLEADO, :ID_PRODUCTO, :PRECIO_PRODUCTO, TO_DATE(:FECHA_VENTA, 'YYYY-MM-DD')); END;";

        try {
            self::getConexion();
            $resultado = self::$cnx->prepare($query);
            $resultado->bindParam(":ID_VENTA", $ID_VENTA, PDO::PARAM_STR);
            $resultado->bindParam(":ID_CLIENTE", $ID_CLIENTE, PDO::PARAM_STR);
            $resultado->bindParam(":DESCRIPCION_VENTA", $DESCRIPCION_VENTA, PDO::PARAM_STR);
            $resultado->bindParam(":CANTIDADPRODUCTO", $CANTIDADPRODUCTO, PDO::PARAM_INT);
            $resultado->bindParam(":ID_EMPLEADO", $ID_EMPLEADO, PDO::PARAM_STR);
            $resultado->bindParam(":ID_PRODUCTO", $ID_PRODUCTO, PDO::PARAM_STR);
            $resultado->bindParam(":PRECIO_PRODUCTO", $PRECIO_PRODUCTO, PDO::PARAM_STR);
            $resultado->bindParam(":FECHA_VENTA", $FECHA_VENTA, PDO::PARAM_STR);
            $resultado->execute();

            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al agregar un nuevo registro: " . $e->getMessage());
        }
    }

    public function eliminar($ID_VENTA)
    {
        $query = "BEGIN eliminar_venta(:ID_VENTA); END;";

        try {
            self::getConexion();
            $resultado = self::$cnx->prepare($query);
            $resultado->bindParam(":ID_VENTA", $ID_VENTA);
            $resultado->execute();

            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al eliminar un registro: " . $e->getMessage());
        }
    }

    public function editar($ID_VENTA, $ID_CLIENTE, $DESCRIPCION_VENTA, $CANTIDADPRODUCTO, $ID_EMPLEADO, $ID_PRODUCTO, $PRECIO_PRODUCTO, $FECHA_VENTA)
    {
        $query = "BEGIN editar_venta(:ID_VENTA, :ID_CLIENTE, :DESCRIPCION_VENTA, :CANTIDADPRODUCTO, :ID_EMPLEADO, :ID_PRODUCTO, :PRECIO_PRODUCTO, TO_DATE(:FECHA_VENTA, 'YYYY-MM-DD')); END;";

        try {
            self::getConexion();
            $resultado = self::$cnx->prepare($query);
            $resultado->bindParam(":ID_VENTA", $ID_VENTA, PDO::PARAM_STR);
            $resultado->bindParam(":ID_CLIENTE", $ID_CLIENTE, PDO::PARAM_STR);
            $resultado->bindParam(":DESCRIPCION_VENTA", $DESCRIPCION_VENTA, PDO::PARAM_STR);
            $resultado->bindParam(":CANTIDADPRODUCTO", $CANTIDADPRODUCTO, PDO::PARAM_INT);
            $resultado->bindParam(":ID_EMPLEADO", $ID_EMPLEADO, PDO::PARAM_STR);
            $resultado->bindParam(":ID_PRODUCTO", $ID_PRODUCTO, PDO::PARAM_STR);
            $resultado->bindParam(":PRECIO_PRODUCTO", $PRECIO_PRODUCTO, PDO::PARAM_STR);
            $resultado->bindParam(":FECHA_VENTA", $FECHA_VENTA, PDO::PARAM_STR);
            $resultado->execute();

            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al editar un registro: " . $e->getMessage());
        }
    }
    
}