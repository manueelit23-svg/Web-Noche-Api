<!-- Main content -->
<section class="content">


  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Agregar Usuario</h3>
    </div>

    <form method="post" class="needs-validation" novalidate enctype="multipart/form-data">

      <div class="card-body">

        <div class="form-group row">
          <div class="col-xs-6 col-sm-12">
            <!-- ENTRADA PARA EL NOMBRE -->
            <div class="input-group mb-3">
              <span class="input-group-text" id="basic-addon1">Descripción</span>
              <input type="text" class="form-control" placeholder="Descripción de usuario"
                pattern="[A-Za-zñÑáéíóúÁÉÍÓÚ ]{1,}" aria-label="Descripción" aria-describedby="basic-addon1"
                name="des_usuario" id="des_usuario" required>
              <div class="valid-feedback"></div>
              <div class="invalid-feedback">El nombre o Descripción del Usuario es obligatorio</div>
            </div>

          </div>
        </div>

        <div class="form-group row">
          <div class="col-xs-6 col-sm-6">
            <!-- usuario y contraseña -->
            <div class="input-group mb-3">
              <span class="input-group-text" id="basic-addon1"><i class="fa fa-user"></i></span>
              <input type="text" class="form-control" pattern="[A-Za-z0-9]{1,}" placeholder="Usuario"
                aria-label="Usuario" aria-describedby="basic-addon1" name="usuario" id="usuario" required>
              <div class="valid-feedback"></div>
              <div class="invalid-feedback">El usuario es obligatorio</div>

            </div>

          </div>

          <div class="col-xs-6 col-sm-6">
            <div class="input-group mb-3">
              <span class="input-group-text" id="basic-addon1"><i class="fa fa-lock"></i></span>
              <input type="password" class="form-control"
                pattern="[#\\=\\$\\;\\*\\_\\?\\¿\\!\\¡\\:\\.\\,\\0-9a-zA-Z]{1,}" placeholder="Contraseña"
                aria-label="Contraseña" aria-describedby="basic-addon1" name="password" id="password" required>
              <div class="valid-feedback"></div>
              <div class="invalid-feedback">La contraseña es obligatoria</div>

            </div>

          </div>
        </div>

        <div class="form-group mt-2 mb-5">

          <label>Imagén</label>

          <label for="customFile" class="d-flex justify-content-center">

            <figure class="text-center py-3">

              <img src="views/assets/img/users/default/userdefault.png" class="img-fluid rounded-circle changePicture"
                style="width:150px">

            </figure>

          </label>

          <div class="custom-file">

            <input type="file" id="customFile" class="custom-file-input" accept="image/*"
              onchange="validateImageJS(event,'changePicture')" name="picture" required>

            <div class="valid-feedback">Archivo seleccionado</div>
            <div class="invalid-feedback">Por favor, rellene este campo.</div>

            <label for="customFile" class="custom-file-label">Elegir archivo</label>

          </div>

        </div>
      </div>

      <div class="card-footer">
        <div class="form-group mt-3">
          <a href="usuarios" class="btn btn-light btn-sm border text-left">Regresar</a>
          <button type="submit" class="btn bg-primary btn-sm float-right">Guardar</button>
        </div>
      </div>

    </form>

  </div>

</section>