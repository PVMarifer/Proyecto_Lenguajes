<?php
require_once '../models/empleadoAdmin.php';

// Verificar si se ha enviado la operación deseada
switch ($_GET["op"]) {
    case 'listar':
        listar();
        break;

    case 'agregar':
        agregar();
        break;
    case 'editar':
        editar();
        break;
    case 'eliminar':
        eliminar();
        break;
}


function listar()
{
    try {
        // Create an instance of the TablaUsuarios model
        $tablaEmpleados = new UsuarioEmpleado();

        // Get the data from the list of users
        $datos = $tablaEmpleados->listar();

        // Check if data was obtained
        if ($datos !== null) {
            $data = array();
            foreach ($datos as $fila) {
                $data[] = array(
                    "0" => $fila->getId_Empleado(),
                    "1" => $fila->getNombreEmpleado(),
                    "2" => $fila->getApellidoEmpleado1(),
                    "3" => $fila->getApellidoEmpleado2(),
                    "4" => $fila->getCorreoEmpleado(),
                    "5" => $fila->getTelefonoEmpleado(),
                    "6" => $fila->getDireccionEmpleado()
                );
            }

            // Prepare the results for the JSON response
            $resultados = array(
                "success" => true,
                "data" => $data
            );

            // Send the JSON response
            echo json_encode($resultados);
        } else {
            // Send error message if no data was found
            echo json_encode(["error" => "No hay datos."]);
        }
    } catch (Exception $e) {
        // Send error message if an exception occurred
        echo json_encode(["error" => $e->getMessage()]);
    }
}

function agregar()
{
    $id_Empleado = isset($_POST["idEmpleado"]) ? trim($_POST["idEmpleado"]) : "";
    $nombreEmpleado = isset($_POST["nombreEmpleado"]) ? trim($_POST["nombreEmpleado"]) : "";
    $apellidoEmpleado1 = isset($_POST["apellidoEmpleado1"]) ? trim($_POST["apellidoEmpleado1"]) : "";
    $apellidoEmpleado2 = isset($_POST["apellidoEmpleado2"]) ? trim($_POST["apellidoEmpleado2"]) : "";
    $correo_empleado = isset($_POST["correoEmpleado"]) ? trim($_POST["correoEmpleado"]) : "";
    $telefono_empleado = isset($_POST["telefonoEmpleado"]) ? trim($_POST["telefonoEmpleado"]) : "";
    $direccionEmpleado = isset($_POST["direccionEmpleado"]) ? trim($_POST["direccionEmpleado"]) : "";

    $usuarioEmpleado = new UsuarioEmpleado();
    $usuarioEmpleado->setId_Empleado($id_Empleado);
    $usuarioEmpleado->setNombreEmpleado($nombreEmpleado);
    $usuarioEmpleado->setApellidoEmpleado1($apellidoEmpleado1);
    $usuarioEmpleado->setApellidoEmpleado2($apellidoEmpleado2);
    $usuarioEmpleado->setCorreoEmpleado($correo_empleado);
    $usuarioEmpleado->setTelefonoEmpleado($telefono_empleado);
    $usuarioEmpleado->setDireccionEmpleado($direccionEmpleado);
  

    $resultado = $usuarioEmpleado->agregar($id_Empleado, $nombreEmpleado, $apellidoEmpleado1, $apellidoEmpleado2, $correo_empleado, $telefono_empleado, $direccionEmpleado);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Empleado registrado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al registrar empleado"]);
    }
}

function editar()
{
    $id_Empleado = isset($_POST["idEmpleado"]) ? trim($_POST["idEmpleado"]) : "";
    $nombreEmpleado = isset($_POST["nombreEmpleado"]) ? trim($_POST["nombreEmpleado"]) : "";
    $apellidoEmpleado1 = isset($_POST["apellidoEmpleado1"]) ? trim($_POST["apellidoEmpleado1"]) : "";
    $apellidoEmpleado2 = isset($_POST["apellidoEmpleado2"]) ? trim($_POST["apellidoEmpleado2"]) : "";
    $correo_empleado = isset($_POST["correoEmpleado"]) ? trim($_POST["correoEmpleado"]) : "";
    $telefono_empleado = isset($_POST["telefonoEmpleado"]) ? trim($_POST["telefonoEmpleado"]) : "";
    $direccionEmpleado = isset($_POST["direccionEmpleado"]) ? trim($_POST["direccionEmpleado"]) : "";
   
    $usuarioEmpleado = new UsuarioEmpleado();
    $usuarioEmpleado->setId_Empleado($id_Empleado);
    $usuarioEmpleado->setNombreEmpleado($nombreEmpleado);
    $usuarioEmpleado->setApellidoEmpleado1($apellidoEmpleado1);
    $usuarioEmpleado->setApellidoEmpleado2($apellidoEmpleado2);
    $usuarioEmpleado->setCorreoEmpleado($correo_empleado);
    $usuarioEmpleado->setTelefonoEmpleado($telefono_empleado);
    $usuarioEmpleado->setDireccionEmpleado($direccionEmpleado);

    $resultado = $usuarioEmpleado->editar($id_Empleado, $nombreEmpleado, $apellidoEmpleado1, $apellidoEmpleado2, $correo_empleado, $telefono_empleado, $direccionEmpleado);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Empleado actualizado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al actualizar el Empleado"]);
    }
}

function eliminar()
{
    $id_Empleado = isset($_POST["idEmpleado"]) ? trim($_POST["idEmpleado"]) : "";

    if (empty($id_Empleado)) {
        echo "Favor ingresar todos los datos";
        return;
    }

    $usuarioEmpleado = new UsuarioEmpleado();
    $usuarioEmpleado->setId_Empleado($id_Empleado);

    $resultado = $usuarioEmpleado->eliminar($id_Empleado);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Empleado eliminado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al eliminar empleado"]);
    }
}
