<?php
require_once '../models/TablaProductos.php';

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
        $tablaProductos = new TablaProductos();

        // Obtener los datos de la lista de productos
        $datos = $tablaProductos->listar();
        //var_dump($datos);

        // Verificar si se obtuvieron datos
        if ($datos !== null) {
            $data = array();
            foreach ($datos as $fila) {
                $data[] = array(
                    "0" => $fila->getId_Producto(),
                    "1" => $fila->getNombre_Producto(),
                    "2" => $fila->getDescripcion_Producto(),
                    "3" => $fila->getPrecio_Producto(),
                    "4" => $fila->getExistencias_Producto()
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
    $id_Producto = isset($_POST["idProducto"]) ? trim($_POST["idProducto"]) : "";
    $nombre_Producto = isset($_POST["nombreProducto"]) ? trim($_POST["nombreProducto"]) : "";
    $descripcion_Producto = isset($_POST["descripcionProducto"]) ? trim($_POST["descripcionProducto"]) : "";
    $precio_Producto = isset($_POST["precioProducto"]) ? trim($_POST["precioProducto"]) : "";
    $existencias_Producto = isset($_POST["existenciasProducto"]) ? trim($_POST["existenciasProducto"]) : "";

    if (empty($nombre_Producto) || empty($descripcion_Producto) || empty($precio_Producto) || empty($existencias_Producto)) {
        echo "Favor ingresar todos los datos";
        return;
    }

    $producto = new TablaProductos();
    $producto->setId_Producto($id_Producto);
    $producto->setNombre_Producto($nombre_Producto);
    $producto->setDescripcion_Producto($descripcion_Producto);
    $producto->setPrecio_Producto($precio_Producto);
    $producto->setExistencias_Producto($existencias_Producto);

    $resultado = $producto->agregar($id_Producto, $nombre_Producto, $descripcion_Producto, $precio_Producto, $existencias_Producto);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Producto registrado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al registrar el Producto"]);
    }
}

function editar()
{
    $id_Producto = isset($_POST["idProducto"]) ? trim($_POST["idProducto"]) : "";
    $nombre_Producto = isset($_POST["nombreProducto"]) ? trim($_POST["nombreProducto"]) : "";
    $descripcion_Producto = isset($_POST["descripcionProducto"]) ? trim($_POST["descripcionProducto"]) : "";
    $precio_Producto = isset($_POST["precioProducto"]) ? trim($_POST["precioProducto"]) : "";
    $existencias_Producto = isset($_POST["existenciasProducto"]) ? trim($_POST["existenciasProducto"]) : "";

    if (empty($id_Producto) || empty($nombre_Producto) || empty($descripcion_Producto) || empty($precio_Producto) || empty($existencias_Producto)) {
        echo "Favor ingresar todos los datos";
        return;
    }

    $producto = new TablaProductos();
    $producto->setId_Producto($id_Producto);
    $producto->setNombre_Producto($nombre_Producto);
    $producto->setDescripcion_Producto($descripcion_Producto);
    $producto->setPrecio_Producto($precio_Producto);
    $producto->setExistencias_Producto($existencias_Producto);

    $resultado = $producto->editar($id_Producto, $nombre_Producto, $descripcion_Producto, $precio_Producto, $existencias_Producto);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Producto registrado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al registrar el Producto"]);
    }
}

function eliminar()
{
    $id_Producto = isset($_POST["idProducto"]) ? trim($_POST["idProducto"]) : "";

    if (empty($id_Producto)) {
        echo "Favor ingresar todos los datos";
        return;
    }

    $producto = new TablaProductos();
    $producto->setId_Producto($id_Producto);


    $resultado = $producto->eliminar($id_Producto);

    if ($resultado) {
        echo json_encode(["status" => "success", "message" => "Producto registrado correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al registrar el Producto"]);
    }
}
