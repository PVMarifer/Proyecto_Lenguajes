$('#editar_producto').on('submit', function (event) {
    event.preventDefault();
    $('#btnEditar').prop('disabled', false);
    var formData = new FormData($(this)[0]);
    $.ajax({
        url: '../controllers/TablaProductoController.php?op=editar',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            var datos = JSON.parse(response);
            if (datos.status === 'success') {
                console.log(datos.message);
                window.location.href = '../views/productosAdmin.php';
            } else {
                console.log(datos.message);
            }
            $('#btnEditar').removeAttr('disabled');
        },
        error: function (xhr, textStatus, errorThrown) {
            alert('Error al registrar la informacion: ' + errorThrown);
            $('#btnEditar').removeAttr('disabled');
        }
    });
});