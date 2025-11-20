$('#agregar_add').on('submit', function (event) {
    event.preventDefault();
    $('#btnAgregar').prop('disabled', true);
    var formData = new FormData($(this)[0]);
    $.ajax({
        url: '../controllers/TablaProductoController.php?op=agregar',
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
            $('#btnAgregar').removeAttr('disabled');
        },
        error: function (xhr, textStatus, errorThrown) {
            alert('Error al registrar la informacion: ' + errorThrown);
            $('#btnAgregar').removeAttr('disabled');
        }
    });
});