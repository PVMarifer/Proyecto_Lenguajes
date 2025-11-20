// Hacemos la petición AJAX utilizando jQuery
$.ajax({
    url: '../controllers/productosController.php?op=obtenerTotal',
    method: 'GET',
    dataType: 'text',
    success: function(response) {
        console.log(response);
        // Una vez que recibimos la respuesta, actualizamos el contenido del elemento HTML
        $('#totalProductos').text(response);
    },
    error: function(xhr, status, error) {
        // En caso de error en la petición AJAX
        console.error('Error en la petición AJAX: ' + error);
    }
});
