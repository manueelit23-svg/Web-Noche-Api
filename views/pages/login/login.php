<div class="hold-transition login-page">
  <div class="login-box">
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <a href="../../index2.html" class="h1">SYS Academico</a>
      </div>
      <div class="card-body">
        <p class="login-box-msg">Iniciar sesion para comenzar</p>

        <form method="post" class="needs-validation" novalidate>
          <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Usuario" name="login_usuario" id="login_usuario"
              required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
            <!-- https://www.w3schools.com/bootstrap4/bootstrap_forms.asp -->
            <div class="valid-feedback"></div>
            <div class="invalid-feedback">El campo es obligatorio.</div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Contraseña" name="login_password"
              id="login_passwrod" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
            <div class="valid-feedback"></div>
            <div class="invalid-feedback">El campo es obligatorio.</div>
          </div>
          <?php
         
          require_once("controller/adminsController.php");
          $login = new AdminsController();
          $login->Login();
          ?>
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block">Iniciar sesion</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--<script src="views/assets/custom/formularios/formularios.js"></script>