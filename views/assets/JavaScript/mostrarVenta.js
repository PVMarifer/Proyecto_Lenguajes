function listarVentasTodos() {
    tabla = $('#tbllistado').dataTable({
        "processing": true,
        "serverSide": true,
        "paging": false,
        "searching": false,
        "info": false,
        "ajax": {
            "url": '../controllers/ventaController.php?op=listar',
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
    listarVentasTodos();
});