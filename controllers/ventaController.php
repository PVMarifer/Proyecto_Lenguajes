<?php
require_once '../models/venta.php';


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
        // Crear una instancia del modelo TablaProductos
        $tablaVenta = new TablaVenta();

        // Obtener los datos de la lista de productos
        $datos = $tablaVenta->listar();

        // Verificar si se obtuvieron datos
        if ($datos !== null) {
            $data = array();
            foreach ($datos as $fila) {
                $data[] = array(
                    "0" => $fila->getIdVenta(),
                    "1" => $fila->getIdCliente(),
                    "2" => $fila->getIdEmpleado(),
                    "3" => $fila->getDescripcionVenta(),
                    "4" => $fila->getIdProducto(),
                    "5" => $fila->getCantidadProducto(),
                    "6" => $fila->getPrecioProducto(),
                    "7" => $fila->getFechaVenta()
                );
            }

            // Preparar los resultados para la respuesta JSON
            $resultados = array(
                "success" => true,
                "data" => $data
            );

            // Enviar la respuesta JSON
            echo json_encode($resultados);
        } else {
            // Enviar mensaje de error si no se encontraron datos
            echo json_encode(["error" => "No hay datos."]);
        }
    } catch (Exception $e) {
        // Enviar mensaje de error si ocurrió una excepción
        echo json_encode(["error" => $e->getMessage()]);
    }
}

function agregar()
{
    $ID_VENTA = isset($_POST["idVenta"]) ? trim($_POST["idVenta"]) : "";
    $ID_CLIENTE = isset($_POST["idCliente"]) ? trim($_POST["idCliente"]) : "";
    $ID_EMPLEADO = isset($_POST["idEmpleado"]) ? trim($_POST["idEmpleado"]) : "";
    $DESCRIPCION_VENTA = isset($_POST["descripcionVenta"]) ? trim($_POST["descripcionVenta"]) : "";
    $ID_PRODUCTO = isset($_POST["idProducto"]) ? trim($_POST["idProducto"]) : "";
    $CANTIDADPRODUCTO = isset($_POST["cantidadProducto"]) ? trim($_POST["cantidadProducto"]) : "";
    $PRECIO_PRODUCTO = isset($_POST["precioProducto"]) ? trim($_POST["precioProducto"]) : "";
    $FECHA_VENTA = isset($_POST["fechaVenta"]) ? trim($_POST["fechaVenta"]) : "";




    if (empty($ID_VENTA) || empty($ID_CLIENTE) || empty($ID_EMPLEADO) || empty($DESCRIPCION_VENTA) || empty($ID_PRODUCTO) || empty($CANTIDADPRODUCTO) || empty($PRECIO_PRODUCTO) || empty($FECHA_VENTA)) {
        echo "Favor ingresar todos los datos";
        return;
    }

    $venta = new TablaVenta();
    $venta->setIdVenta($ID_VENTA);
    $venta->setIdCliente($ID_CLIENTE);
    $venta->setIdEmpleado($ID_EMPLEADO);
    $venta->setDescripcionVenta($DESCRIPCION_VENTA);
    $venta->setIdProducto($ID_PRODUCTO);
    $venta->setCantidadProducto($CANTIDADPRODUCTO);
    $venta->setPrecioProducto($PRECIO_PRODUCTO);
    $venta->setFechaVenta($FECHA_VENTA);


    $resultado = $venta->agregar($ID_VENTA, $ID_CLIENTE, $ID_EMPLEADO, $DESCRIPCION_VENTA, $ID_PRODUCTO, $CANTIDADPRODUCTO, $PRECIO_PRODUCTO, $FECHA_VENTA);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Producto registrado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al registrar el Producto"]);
    }
}

function editar()
{
    $ID_VENTA = isset($_POST["idVenta"]) ? trim($_POST["idVenta"]) : "";
    $ID_CLIENTE = isset($_POST["idCliente"]) ? trim($_POST["idCliente"]) : "";
    $ID_EMPLEADO = isset($_POST["idEmpleado"]) ? trim($_POST["idEmpleado"]) : "";
    $DESCRIPCION_VENTA = isset($_POST["descripcionVenta"]) ? trim($_POST["descripcionVenta"]) : "";
    $ID_PRODUCTO = isset($_POST["idProducto"]) ? trim($_POST["idProducto"]) : "";
    $CANTIDADPRODUCTO = isset($_POST["cantidadProducto"]) ? trim($_POST["cantidadProducto"]) : "";
    $PRECIO_PRODUCTO = isset($_POST["precioProducto"]) ? trim($_POST["precioProducto"]) : "";
    $FECHA_VENTA = isset($_POST["fechaVenta"]) ? trim($_POST["fechaVenta"]) : "";

    if (empty($ID_VENTA) || empty($ID_CLIENTE) || empty($ID_EMPLEADO) || empty($DESCRIPCION_VENTA) || empty($ID_PRODUCTO) || empty($CANTIDADPRODUCTO) || empty($PRECIO_PRODUCTO) || empty($FECHA_VENTA)) {
        echo "Favor ingresar todos los datos";
        return;
    }

    $venta = new TablaVenta();

    $venta->setIdVenta($ID_VENTA);
    $venta->setIdCliente($ID_CLIENTE);
    $venta->setIdEmpleado($ID_EMPLEADO);
    $venta->setDescripcionVenta($DESCRIPCION_VENTA);
    $venta->setIdProducto($ID_PRODUCTO);
    $venta->setCantidadProducto($CANTIDADPRODUCTO);
    $venta->setPrecioProducto($PRECIO_PRODUCTO);
    $venta->setFechaVenta($FECHA_VENTA);


    $resultado = $venta->editar($ID_VENTA, $ID_CLIENTE, $ID_EMPLEADO, $DESCRIPCION_VENTA, $ID_PRODUCTO, $CANTIDADPRODUCTO, $PRECIO_PRODUCTO, $FECHA_VENTA);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Producto registrado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al registrar el Producto"]);
    }
}

function eliminar()
{
    $ID_VENTA = isset($_POST["idVenta"]) ? trim($_POST["idVenta"]) : "";

    if (empty($ID_VENTA)) {
        echo "Favor ingresar todos los datos";
        return;
    }

    $venta = new TablaVenta();

    $venta->setIdVenta($ID_VENTA);

    $resultado = $venta->eliminar($ID_VENTA);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Producto eliminado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al eliminar el Producto"]);
    }
}
