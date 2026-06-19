<?php
session_start();
$routesArray = explode("/", $_SERVER["REQUEST_URI"]);
$routesArray = array_filter($routesArray);
//print_r($routesArray);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SysRegistro Manuee</title>
 
<base href="<?php echo plantillaController::path(); ?>">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="views/assets/plugins/fontawesome-free/css/all.min.css">

  
  <!-- Material Preloader -->
  <link rel="stylesheet" href="views/assets/plugins/material-preloader/material-preloader.css">
  <!-- Notie Alert -->
  <link rel="stylesheet" href="views/assets/plugins/notie/notie.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="views/assets/plugins/adminlte/css/adminlte.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="views/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="views/assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="views/assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <!-- stylos personalizados -->
  <link rel="stylesheet" href="views/assets/custom/plantilla/plantilla.css">
    <!-- jQuery -->
  <script src="views/assets/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="views/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- DataTables  & Plugins -->
  <script src="views/assets/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="views/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="views/assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="views/assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="views/assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="views/assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
  <script src="views/assets/plugins/jszip/jszip.min.js"></script>
  <script src="views/assets/plugins/pdfmake/pdfmake.min.js"></script>
  <script src="views/assets/plugins/pdfmake/vfs_fonts.js"></script>
  <script src="views/assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
  <script src="views/assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
  <script src="views/assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

  <!-- Material Preloader -->
      <!-- https://www.jqueryscript.net/loading/Google-Inbox-Style-Linear-Preloader-Plugin-with-jQuery-CSS3.html -->
      <script src="views/assets/plugins/material-preloader/material-preloader.js"></script>
      <!-- Notie Alert -->
      <!-- https://jaredreich.com/notie/ -->
      <!-- https://github.com/jaredreich/notie -->
      <script src="views/assets/plugins/notie/notie.min.js"></script>
      <!-- Sweet Alert -->
      <!-- https://sweetalert2.github.io/ -->
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

      <!--vincular alertas-->
      <script src="views/assets/custom/alerts/alerts.js"></script>

</head>

<body class="hold-transition sidebar-mini">


  <?php
  if (!isset($_SESSION["iniciarSesion"])) {
    include "views/pages/login/login.php";
    echo '</body></html>';

  }

  ?>


  <?php if (isset($_SESSION["iniciarSesion"])): ?>
    <!-- Site wrapper -->
    <div class="wrapper">

      <?php
      include("views/modulos/navbar.php");
      include("views/modulos/menu.php");
      ?>

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <?php
        //cuando no estaa vacio
        if (!empty($routesArray[2])) {
          if (
            $routesArray[2] == "inicio" ||
            $routesArray[2] == "estudiantes" ||
            $routesArray[2] == "usuarios" ||
            $routesArray[2] == "docentes" ||
            $routesArray[2] == "carga-horaria" ||
            $routesArray[2] == "registro-matricula" ||
            $routesArray[2] == "unidadesdidacticas" ||
            $routesArray[2] == "logout"
          ) {
            include "views/pages/" . $routesArray[2] . "/" . $routesArray[2] . ".php";
          } else {
            include "views/pages/404/404.php";
          }

        } else {
          include "views/pages/inicio/inicio.php";

        }

        ?>
      </div>

      <?php
      include("views/modulos/footer.php");

      ?>

      <!-- /.content-wrapper -->
      <!-- Control Sidebar -->
      <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
      </aside>
      <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
  <?php endif ?>
<script src="views/assets/custom/formularios/formularios.js"></script>

</body>

</html>