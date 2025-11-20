<?php
require_once '../config/Conexion.php';

//Clase Model 

class UsuarioProveedor extends Conexion
{
    protected static $cnx;
    private $ID_PROVEEDOR = null;
    private $NOMBREPROVEEDOR = null;
    private $PRODUTOPROVEEDOR = null;
    private $DIRECCIONPROVEEDOR = null;
    private $CORREO_PROVEEDOR = null;
    private $TELEFONO_PROVEEDOR = null;
    private $PRECIO_PROVEEDOR = null;
 

    public function __construct()
    {
    }

    public function setIdProveedor($ID_PROVEEDOR)
    {
        $this->ID_PROVEEDOR = $ID_PROVEEDOR;
    }

    public function setNombreProveedor($NOMBREPROVEEDOR)
    {
        $this->NOMBREPROVEEDOR = $NOMBREPROVEEDOR;
    }

    public function setProductoProveedor($PRODUTOPROVEEDOR)
    {
        $this->PRODUTOPROVEEDOR = $PRODUTOPROVEEDOR;
    }

    public function setDireccionProveedor($DIRECCIONPROVEEDOR)
    {
        $this->DIRECCIONPROVEEDOR = $DIRECCIONPROVEEDOR;
    }

    public function setCorreoProveedor($CORREO_PROVEEDOR)
    {
        $this->CORREO_PROVEEDOR = $CORREO_PROVEEDOR;
    }

    public function setTelefonoProveedor($TELEFONO_PROVEEDOR)
    {
        $this->TELEFONO_PROVEEDOR = $TELEFONO_PROVEEDOR;
    }

    public function setPrecioProveedor($PRECIO_PROVEEDOR)
    {
        $this->PRECIO_PROVEEDOR = $PRECIO_PROVEEDOR;
    }

    public function getIdProveedor()
    {
        return $this->ID_PROVEEDOR;
    }

    public function getNombreProveedor()
    {
        return $this->NOMBREPROVEEDOR;
    }

    public function getProductoProveedor()
    {
        return $this->PRODUTOPROVEEDOR;
    }

    public function getDireccionProveedor()
    {
        return $this->DIRECCIONPROVEEDOR;
    }

    public function getCorreoProveedor()
    {
        return $this->CORREO_PROVEEDOR;
    }

    public function getTelefonoProveedor()
    {
        return $this->TELEFONO_PROVEEDOR;
    }

    public function getPrecioProveedor()
    {
        return $this->PRECIO_PROVEEDOR;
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

        try {
            $conexion = $this->conectar();
            $query = "SELECT * FROM proveedores";
            $statement = $conexion->prepare($query);
            $statement->execute();
            $filas = $statement->fetchAll();

            $data = array();
            foreach ($filas as $fila) {
                $tabla = new self();
                $tabla->setIdProveedor($fila['ID_PROVEEDOR']);
                $tabla->setNombreProveedor($fila['NOMBREPROVEEDOR']);
                $tabla->setProductoProveedor($fila['PRODUTOPROVEEDOR']);
                $tabla->setDireccionProveedor($fila['DIRECCIONPROVEEDOR']);
                $tabla->setCorreoProveedor($fila['CORREO_PROVEEDOR']);
                $tabla->setTelefonoProveedor($fila['TELEFONO_PROVEEDOR']);
                $tabla->setPrecioProveedor($fila['PRECIO_PROVEEDOR']);
                $data[] = $tabla;
            }

            return $data;
        } catch (PDOException $e) {
            throw new Exception("Error al obtener los registros: " . $e->getMessage());
        }
    }

    public function agregar($ID_PROVEEDOR, $NOMBREPROVEEDOR, $PRODUTOPROVEEDOR, $DIRECCIONPROVEEDOR, $CORREO_PROVEEDOR, $TELEFONO_PROVEEDOR, $PRECIO_PROVEEDOR)
    {
        try {
            $conexion = $this->conectar();
            $query = "BEGIN AgregarProveedor(:ID_PROVEEDOR, :NOMBREPROVEEDOR, :PRODUTOPROVEEDOR, :DIRECCIONPROVEEDOR, :CORREO_PROVEEDOR, :TELEFONO_PROVEEDOR, :PRECIO_PROVEEDOR); END;";
            $statement = $conexion->prepare($query);
            $statement->bindParam(":ID_PROVEEDOR", $ID_PROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":NOMBREPROVEEDOR", $NOMBREPROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":PRODUTOPROVEEDOR", $PRODUTOPROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":DIRECCIONPROVEEDOR", $DIRECCIONPROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":CORREO_PROVEEDOR", $CORREO_PROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":TELEFONO_PROVEEDOR", $TELEFONO_PROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":PRECIO_PROVEEDOR", $PRECIO_PROVEEDOR, PDO::PARAM_STR);
            $statement->execute();
            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al agregar un proveedor: " . $e->getMessage());
        }
    }

    public function editar($ID_PROVEEDOR, $NOMBREPROVEEDOR, $PRODUTOPROVEEDOR, $DIRECCIONPROVEEDOR, $CORREO_PROVEEDOR, $TELEFONO_PROVEEDOR, $PRECIO_PROVEEDOR)
    {
        try {
            $conexion = $this->conectar();
            $query = "BEGIN EditarProveedor(:ID_PROVEEDOR, :NOMBREPROVEEDOR, :PRODUTOPROVEEDOR, :DIRECCIONPROVEEDOR, :CORREO_PROVEEDOR, :TELEFONO_PROVEEDOR, :PRECIO_PROVEEDOR); END;";
            $statement = $conexion->prepare($query);
            $statement->bindParam(":ID_PROVEEDOR", $ID_PROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":NOMBREPROVEEDOR", $NOMBREPROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":PRODUTOPROVEEDOR", $PRODUTOPROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":DIRECCIONPROVEEDOR", $DIRECCIONPROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":CORREO_PROVEEDOR", $CORREO_PROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":TELEFONO_PROVEEDOR", $TELEFONO_PROVEEDOR, PDO::PARAM_STR);
            $statement->bindParam(":PRECIO_PROVEEDOR", $PRECIO_PROVEEDOR, PDO::PARAM_STR);
            $statement->execute();
            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al editar un proveedor: " . $e->getMessage());
        }
    }

    public function eliminar($ID_PROVEEDOR)
    {
        try {
            $conexion = $this->conectar();
            $query = "BEGIN eliminarProveedor(:ID_PROVEEDOR); END;";
            $statement = $conexion->prepare($query);
            $statement->bindParam(":ID_PROVEEDOR", $ID_PROVEEDOR, PDO::PARAM_STR);
            $statement->execute();
            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al eliminar un proveedor: " . $e->getMessage());
        }
    }
    
    
}


