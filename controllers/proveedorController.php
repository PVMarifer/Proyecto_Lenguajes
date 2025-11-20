<?php
require_once '../models/proveedores.php';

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
        $tablaProveedor = new UsuarioProveedor();

        // Get the data from the list of users
        $datos = $tablaProveedor->listar();

        // Check if data was obtained
        if ($datos !== null) {
            $data = array();
            foreach ($datos as $fila) {
                $data[] = array(
                    "0" => $fila->getIdProveedor(),
                    "1" => $fila->getNombreProveedor(),
                    "2" => $fila->getProductoProveedor(),
                    "3" => $fila->getDireccionProveedor(),
                    "4" => $fila->getCorreoProveedor(),
                    "5" => $fila->getTelefonoProveedor(),
                    "6" => $fila->getPrecioProveedor()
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
    $ID_PROVEEDOR = isset($_POST["idProveedor"]) ? trim($_POST["idProveedor"]) : "";
    $NOMBREPROVEEDOR = isset($_POST["nombreProveedor"]) ? trim($_POST["nombreProveedor"]) : "";
    $PRODUTOPROVEEDOR = isset($_POST["productoProveedor"]) ? trim($_POST["productoProveedor"]) : "";
    $DIRECCIONPROVEEDOR = isset($_POST["direccionProveedor"]) ? trim($_POST["direccionProveedor"]) : "";
    $CORREO_PROVEEDOR = isset($_POST["correoProveedor"]) ? trim($_POST["correoProveedor"]) : "";
    $TELEFONO_PROVEEDOR = isset($_POST["telefonoProveedor"]) ? trim($_POST["telefonoProveedor"]) : "";
    $PRECIO_PROVEEDOR = isset($_POST["precioProveedor"]) ? trim($_POST["precioProveedor"]) : "";

    $tablaProveedor = new UsuarioProveedor();
    $tablaProveedor->setIdProveedor($ID_PROVEEDOR);
    $tablaProveedor->setNombreProveedor($NOMBREPROVEEDOR);
    $tablaProveedor->setProductoProveedor($PRODUTOPROVEEDOR);
    $tablaProveedor->setDireccionProveedor($DIRECCIONPROVEEDOR);
    $tablaProveedor->setCorreoProveedor($CORREO_PROVEEDOR);
    $tablaProveedor->setTelefonoProveedor($TELEFONO_PROVEEDOR);
    $tablaProveedor->setPrecioProveedor($PRECIO_PROVEEDOR);

    $resultado = $tablaProveedor->agregar($ID_PROVEEDOR, $NOMBREPROVEEDOR, $PRODUTOPROVEEDOR, $DIRECCIONPROVEEDOR, $CORREO_PROVEEDOR, $TELEFONO_PROVEEDOR, $PRECIO_PROVEEDOR);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Empleado registrado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al registrar empleado"]);
    }
}

function editar()
{
    $ID_PROVEEDOR = isset($_POST["idProveedor"]) ? trim($_POST["idProveedor"]) : "";
    $NOMBREPROVEEDOR = isset($_POST["nombreProveedor"]) ? trim($_POST["nombreProveedor"]) : "";
    $PRODUTOPROVEEDOR = isset($_POST["productoProveedor"]) ? trim($_POST["productoProveedor"]) : "";
    $DIRECCIONPROVEEDOR = isset($_POST["direccionProveedor"]) ? trim($_POST["direccionProveedor"]) : "";
    $CORREO_PROVEEDOR = isset($_POST["correoProveedor"]) ? trim($_POST["correoProveedor"]) : "";
    $TELEFONO_PROVEEDOR = isset($_POST["telefonoProveedor"]) ? trim($_POST["telefonoProveedor"]) : "";
    $PRECIO_PROVEEDOR = isset($_POST["precioProveedor"]) ? trim($_POST["precioProveedor"]) : "";

    $tablaProveedor = new UsuarioProveedor();
    $tablaProveedor->setIdProveedor($ID_PROVEEDOR);
    $tablaProveedor->setNombreProveedor($NOMBREPROVEEDOR);
    $tablaProveedor->setProductoProveedor($PRODUTOPROVEEDOR);
    $tablaProveedor->setDireccionProveedor($DIRECCIONPROVEEDOR);
    $tablaProveedor->setCorreoProveedor($CORREO_PROVEEDOR);
    $tablaProveedor->setTelefonoProveedor($TELEFONO_PROVEEDOR);
    $tablaProveedor->setPrecioProveedor($PRECIO_PROVEEDOR);

    $resultado = $tablaProveedor->editar($ID_PROVEEDOR, $NOMBREPROVEEDOR, $PRODUTOPROVEEDOR, $DIRECCIONPROVEEDOR, $CORREO_PROVEEDOR, $TELEFONO_PROVEEDOR, $PRECIO_PROVEEDOR);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Empleado actualizado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al actualizar empleado"]);
    }
}

function eliminar()
{
    $ID_PROVEEDOR = isset($_POST["idProveedor"]) ? trim($_POST["idProveedor"]) : "";

    $tablaProveedor = new UsuarioProveedor();
    $tablaProveedor->setIdProveedor($ID_PROVEEDOR);

    $resultado = $tablaProveedor->eliminar($ID_PROVEEDOR);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Empleado eliminado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al eliminar empleado"]);
    }
}

