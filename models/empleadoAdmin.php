<?php
require_once '../config/Conexion.php';

//Clase Model 

class UsuarioEmpleado extends Conexion
{
    protected static $cnx;
    private $id_Empleado = null;
    private $nombreEmpleado = null;
    private $apellidoEmpleado1 = null;
    private $apellidoEmpleado2 = null;
    private $correo_empleado = null;
    private $telefono_empleado = null;
    private $direccionEmpleado = null;


    public function __construct()
    {
    }

    public function setId_Empleado($id_Empleado)
    {
        $this->id_Empleado = $id_Empleado;
    }

    public function getId_Empleado()
    {
        return $this->id_Empleado;
    }

    public function setNombreEmpleado($nombreEmpleado)
    {
        $this->nombreEmpleado = $nombreEmpleado;
    }

    public function getNombreEmpleado()
    {
        return $this->nombreEmpleado;
    }

    public function setApellidoEmpleado1($apellidoEmpleado1)
    {
        $this->apellidoEmpleado1 = $apellidoEmpleado1;
    }

    public function getApellidoEmpleado1()
    {
        return $this->apellidoEmpleado1;
    }

    public function setApellidoEmpleado2($apellidoEmpleado2)
    {
        $this->apellidoEmpleado2 = $apellidoEmpleado2;
    }

    public function getApellidoEmpleado2()
    {
        return $this->apellidoEmpleado2;
    }

    public function setCorreoEmpleado($correo_empleado)
    {
        $this->correo_empleado = $correo_empleado;
    }

    public function getCorreoEmpleado()
    {
        return $this->correo_empleado;
    }

    public function setTelefonoEmpleado($telefono_empleado)
    {
        $this->telefono_empleado = $telefono_empleado;
    }

    public function getTelefonoEmpleado()
    {
        return $this->telefono_empleado;
    }

    public function setDireccionEmpleado($direccionEmpleado)
    {
        $this->direccionEmpleado = $direccionEmpleado;
    }

    public function getDireccionEmpleado()
    {
        return $this->direccionEmpleado;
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
            $query = "SELECT * FROM empleado";
            $statement = $conexion->prepare($query);
            $statement->execute();
            $filas = $statement->fetchAll();

            $data = array();
            foreach ($filas as $fila) {
                $tabla = new self();
                $tabla->setId_Empleado($fila['ID_EMPLEADO']);
                $tabla->setNombreEmpleado($fila['NOMBREEMPLEADO']);
                $tabla->setApellidoEmpleado1($fila['APELLIDOEMPLEADO1']);
                $tabla->setApellidoEmpleado2($fila['APELLIDOEMPLEADO2']);
                $tabla->setCorreoEmpleado($fila['CORREO_EMPLEADO']);
                $tabla->setTelefonoEmpleado($fila['TELEFONO_EMPLEADO']);
                $tabla->setDireccionEmpleado($fila['DIRECCIONEMPLEADO']);
               
                $data[] = $tabla;
            }

            return $data;
        } catch (PDOException $e) {
            throw new Exception("Error al obtener los registros: " . $e->getMessage());
        }
    }
    
    public function agregar($id_Empleado, $nombreEmpleado, $apellidoEmpleado1, $apellidoEmpleado2, $correo_empleado, $telefono_empleado, $direccionEmpleado)
    {
        try {
            $conexion = $this->conectar();
            $query = "BEGIN AgregarEmpleado(:id_Empleado, :nombreEmpleado, :apellidoEmpleado1, :apellidoEmpleado2, :correoEmpleado, :telefonoEmpleado, :direccionEmpleado); END;";
            $statement = $conexion->prepare($query);
            $statement->bindParam(":id_Empleado", $id_Empleado, PDO::PARAM_STR);
            $statement->bindParam(":nombreEmpleado", $nombreEmpleado, PDO::PARAM_STR);
            $statement->bindParam(":apellidoEmpleado1", $apellidoEmpleado1, PDO::PARAM_STR);
            $statement->bindParam(":apellidoEmpleado2", $apellidoEmpleado2, PDO::PARAM_STR);
            $statement->bindParam(":correoEmpleado", $correo_empleado, PDO::PARAM_STR);
            $statement->bindParam(":telefonoEmpleado", $telefono_empleado, PDO::PARAM_STR);
            $statement->bindParam(":direccionEmpleado", $direccionEmpleado, PDO::PARAM_STR);
            $statement->execute();

            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al agregar un empleado: " . $e->getMessage());
        }
    }

    public function editar($id_Empleado, $nombreEmpleado, $apellidoEmpleado1, $apellidoEmpleado2, $correo_empleado, $telefono_empleado, $direccionEmpleado)
    {
        try {
            $conexion = $this->conectar();
            $query = "BEGIN EditarEmpleado(:idEmpleado, :nombreEmpleado, :apellidoEmpleado1, :apellidoEmpleado2, :correoEmpleado, :telefonoEmpleado, :direccionEmpleado); END;";
            $statement = $conexion->prepare($query);
            $statement->bindParam(":idEmpleado", $id_Empleado, PDO::PARAM_STR);
            $statement->bindParam(":nombreEmpleado", $nombreEmpleado, PDO::PARAM_STR);
            $statement->bindParam(":apellidoEmpleado1", $apellidoEmpleado1, PDO::PARAM_STR);
            $statement->bindParam(":apellidoEmpleado2", $apellidoEmpleado2, PDO::PARAM_STR);
            $statement->bindParam(":correoEmpleado", $correo_empleado, PDO::PARAM_STR);
            $statement->bindParam(":telefonoEmpleado", $telefono_empleado, PDO::PARAM_STR);
            $statement->bindParam(":direccionEmpleado", $direccionEmpleado, PDO::PARAM_STR);
            $statement->execute();

            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al editar un empleado: " . $e->getMessage());
        }
    }

    public function eliminar($id_Empleado)
    {
        try {
            $conexion = $this->conectar();
            $query = "BEGIN eliminar_empleado(:id_Empleado); END;";
            $statement = $conexion->prepare($query);
            $statement->bindParam(":id_Empleado", $id_Empleado, PDO::PARAM_STR);
            $statement->execute();

            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al eliminar un empleado: " . $e->getMessage());
        }
    }
}
