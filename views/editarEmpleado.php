<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BricksMasters | Eliminar Empleado</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="../views/Pluggins/lte/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="./assets/StyleSheets/csslte/adminlte.min.css">

    <!-- Bootstrap CSS -->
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
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <h1 class="m-0" style="font-size: 50px; text-align: center;">Editar Empleado</h1>
                        </div><!-- /.col -->
                        
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                           Editar Empleado
                        </div>
                        <div class="card-body">
                            <form id="usuarioEmpleado_edit" method="POST" name="usuarioEmpleado_edit">
                            <div class="form-outline form-white mb-4">
                                    <input type="text" id="idEmpleado" class="form-control form-control-lg" name="idEmpleado" placeholder="ID" style="background-color: gray; border: gray; color: white;" required>
                                </div>
                                <div class="form-outline form-white mb-4">
                                    <input type="text" id="nombreEmpleado" class="form-control form-control-lg" name="nombreEmpleado" placeholder="Nombre" style="background-color: gray; border: gray; color: white;" required>
                                </div>
                                <div class="form-outline form-white mb-4">
                                    <input type="text" id="apellidoEmpleado1" class="form-control form-control-lg" name="apellidoEmpleado1" placeholder="Primer apellido" style="background-color: gray; border: gray; color: white;" required>
                                </div>
                                <div class="form-outline form-white mb-4">
                                    <input type="text" id="apellidoEmpleado2" class="form-control form-control-lg" name="apellidoEmpleado2" placeholder="Segundo apellido" style="background-color: gray; border: gray; color: white;" required>
                                </div>
                                <div class="form-outline form-white mb-4">
                                    <input type="mail" id="correoEmpleado" class="form-control form-control-lg" name="correoEmpleado" placeholder="Correo electrónico" style="background-color: gray; border: gray; color: white;" required>
                                </div>
                                <div class="form-outline form-white mb-4">
                                    <input type="number" id="telefonoEmpleado" class="form-control form-control-lg" name="telefonoEmpleado" placeholder="Teléfono" style="background-color: gray; border: gray; color: white;" required>
                                </div>
                                <div class="form-outline form-white mb-4">
                                    <input type="text" id="direccionEmpleado" class="form-control form-control-lg" name="direccionEmpleado" placeholder="Dirección" style="background-color: gray; border: gray; color: white;" required>
                                </div>
                                
                                <div class="form-group text-center">
                                    <button href="./TablaEmpleados.php" id="btnRegistar" name="btnRegistar" class="btn btn-success mr-2" type="submit">Guardar</button>
                                    <a href="./TablaEmpleados.php" class="btn btn-warning">Volver</a>
                                </div>
                            
                                
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br></br>
     <br></br>
     <br></br>
        <footer class="main-footer">
            <!-- Default to the left -->
            <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">BricksMasters</a>.</strong> All rights reserved.
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="./Pluggins/jquery/jquery.min.js"></script>
    <script src="./Pluggins/DataTables/datatables.min.js"></script>
    <script src="./assets/JavaScript/editarEmpleados.js"></script>
</body>

</html>