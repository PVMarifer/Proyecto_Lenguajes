$('#Empleado_eliminar').on('submit', function (event) {
    event.preventDefault();
    $('#btnEliminar').prop('disabled', true);
    var formData = new FormData($(this)[0]);
    $.ajax({
        url: '../controllers/empleadoController.php?op=eliminar',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            var datos = JSON.parse(response);
            if (datos.status === 'success') {
                console.log(datos.message);
                window.location.href = '../views/TablaEmpleados.php';
            } else {
                console.log(datos.message);
            }
            $('#btnEliminar').removeAttr('disabled');
        },
        error: function (xhr, textStatus, errorThrown) {
            alert('Error al registrar la información: ' + errorThrown);
            $('#btnEliminar').removeAttr('disabled');
        }
    });
});