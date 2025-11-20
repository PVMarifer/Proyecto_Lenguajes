<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BricksMasters Costa Rica</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="../views/Pluggins/lte/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="./assets/StyleSheets/csslte/adminlte.min.css">
  <!-- Link para la fuente de google -->
  <link href='https://fonts.googleapis.com/css?family=Barlow' rel='stylesheet'>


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
    <!-- Navbar -->
    
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?php include '../views/assets/Fragments/Sidebar.php' ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-12">
              <h1 class="m-0"  style="font-size: 50px; text-align: center;">BricksMasters  Centro de control</h1>
            </div><!-- /.col -->
            
          </div><!-- /.row -->
          <div class="row">



        </div><!-- /.container-fluid -->
      </div><!-- /.content-header -->


    <!-- Sobre nosotros inicio -->

    <div class="row">
  <div class="col-md-3">
    <div class="card">
      <img src="./assets/imglte/LegoProductos.gif" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Añadir Producto</h5>
        <p class="card-text" style= "Color: #0B2154;">¡Utiliza este atajo rápido para agregar un producto!</p>
        <a href="agregarProducto.php" class="btn btn-primary">Añadir</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card">
      <img src="./assets/imglte/LegoVentas.gif" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Añadir Venta</h5>
        <p class="card-text"  style= "Color: #0B2154;">¡Utiliza este atajo rápido para agregar una venta!</p>
        <a href="agregarVenta.php" class="btn btn-primary">Añadir</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card">
      <img src="./assets/imglte/Lego2.gif" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Añadir Proveedores</h5>
        <p class="card-text"  style= "Color: #0B2154;">¡Utiliza este atajo rápido para agregar un proveedor!</p>
        <a href="agregarProveedores.php" class="btn btn-primary">Añadir</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card">
      <img src="./assets/imglte/Juego1.gif" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Añadir Empleado</h5>
        <p class="card-text" style= "Color: #0B2154;">¡Utiliza este atajo rápido para agregar un empleado!</p>
        <a href="agregarEmpleado.php" class="btn btn-primary">Añadir</a>
      </div>
    </div>
  </div>
</div>

     <br></br>
     <br></br>
     <br></br>

    </div>
    <br></br>
     <br></br>
     <br></br>
    <footer class="main-footer">
      <!-- To the right -->
      <div class="float-right d-none d-sm-inline">
        San José, Costa Rica
      </div>
      <!-- Default to the left -->
      <strong>Copyright BricksMasters &copy; 2024.</strong>
      All rights reserved.
    </footer>
  </div>
  <!-- ./wrapper -->

  <!-- REQUIRED SCRIPTS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
  <!-- jQuery -->
  <script src="../views/Pluggins/lte/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="../views/Pluggins/lte/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="./assets/JavaScript/jslte/adminlte.min.js"></script>

  <!-- Your custom scripts -->
  <script src="../views/assets/JavaScript/grafico.js"></script>
  <script src="../views/assets/JavaScript/jslte/prod.js"></script>
  <script src="../views/assets/JavaScript/jslte/usucant.js"></script>
</body>

</html>
