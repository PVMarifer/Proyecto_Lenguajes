<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BricksMasters | Proveedores</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="../views/Pluggins/lte/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="./assets/StyleSheets/csslte/adminlte.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <style>
        body {
            background-color: #ffffff;
            color: #D81324;
            font-family: "Barlow", sans-serif;
            font-weight: 700;
            line-height: 1.2;
        }

        .content-wrapper {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
        }

        .card {
            background-color: #ffffff;
            border-radius: 10px;
        }

        .center {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content-center {
            display: flex;
            justify-content: center;
        }
    </style>

</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <?php include '../views/assets/Fragments/Sidebar.php' ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <h1 class="m-0" style="font-size: 50px; text-align: center;">Proveedores</h1>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>

            <div class="row justify-content-center mt-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header text-red">
                            Listado de Proveedores
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="tbllistadoProveedores" class="table table-dark">
                                    <thead class="thead">
                                        <tr class="table-active">
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Producto</th>
                                            <th>Direccion</th>
                                            <th>Correo</th>
                                            <th>Telefono</th>
                                            <th>Precio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Aquí se mostrarán los datos de los productos -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a class="btn btn-success" href="../views/AgregarProveedores.php">
                                Agregar Proveedor <i class="fa fa-plus"></i>
                            </a>
                            <a class="btn btn-warning" href="../views/editarProveedor.php">
                                Editar Proveedor <i class="fa fa-edit"></i>
                            </a>
                            <a class="btn btn-danger" href="../views/eliminarProveedor.php">
                                Eliminar Proveedor <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- /.content-header -->
        </div>
        <!-- Main Footer -->
        <br></br>
        <br></br>
        <br></br>
        <footer class="main-footer">

            <!-- Default to the left -->
            <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">BricksMasters</a>.</strong> All rights reserved.
        </footer>
    </div>
    <!-- ./wrapper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="./Pluggins/jquery/jquery.min.js"></script>
    <script src="./Pluggins/DataTables/datatables.min.js"></script>
    <script src="./assets/JavaScript/mostrarProveedor.js"></script>
</body>

</html>