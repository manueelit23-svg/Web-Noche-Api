<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Usuarios</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Inicio</a></li>
          <li class="breadcrumb-item active">Paguina Usuario</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<!-- Main content -->

<section class="content">

  <?php
  if (isset($routesArray[3])) {
    if ($routesArray[3] == "nuevo" || $routesArray[3] == "editar") {
      include "acciones/" . $routesArray[3] . ".php";
    }
  } else {
    include "acciones/listar.php";
  }
  ?>

</section>