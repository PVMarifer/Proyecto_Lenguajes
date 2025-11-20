
$('#usuarioEmpleado_edit').on('submit', function (event) {
    event.preventDefault();
    $('#btnRegistar').prop('disabled', true);
    var formData = new FormData($('#usuarioEmpleado_edit')[0]);
    $.ajax({
        url: '../controllers/empleadoController.php?op=editar',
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
            $('#btnRegistar').removeAttr('disabled');
        },
        error: function (xhr, textStatus, errorThrown) {
            alert('Error al registrar la información: ' + errorThrown);
            $('#btnRegistar').removeAttr('disabled');
        }
    });
});