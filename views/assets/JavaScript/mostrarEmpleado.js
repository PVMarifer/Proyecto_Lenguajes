function listarEmpleadosTodos() {
    tabla = $('#tbllistadoEmpleado').dataTable({
        "processing": true,
        "serverSide": true,
        "paging": false,
        "searching": false,
        "info": false,
        "ajax": {
            "url": '../controllers/empleadoController.php?op=listar',
            "type": 'get',
            "dataType": 'json',
            "error": function (e) {
                console.log(e.responseText);
            },
            "destroy": true,
            "iDisplayLength": 5,
        },
    });
}

$(function () {
    listarEmpleadosTodos();
});