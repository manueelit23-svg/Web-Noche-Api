<?php
    require_once("models/adminsModel.php");
    class AdminsController
    {
        public function Login()
        {
            if (isset($_POST["login_usuario"]) && isset($_POST["login_password"])){

                 if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["login_usuario"]) &&
                   preg_match('/^[a-zA-Z0-9]+$/', $_POST["login_password"]))
                   {
                        echo '<script>
                                matPreloader("on");
                                fncSweetAlert("loading", "Espere un momento mientras se conecta", "");
                        
                            </script>';
                        

                        $encriptar = $_POST["login_password"]; // crypt($_POST["login_password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
                        $datos = array(
                            "tabla"=>'usuarios',
                            "usuario"=>$_POST["login_usuario"],
                            "password_usuario"=>$encriptar
                        );
                        $response = AdminsModel::Login($datos);
                        if($response["usuario"] == $_POST["login_usuario"] && $response["password_usuario"]==$encriptar)
                            {
                                if($response["estado"] == "ACTIVO")
                                    {
                                        $_SESSION["iniciarSesion"] = "ok";
                                        $_SESSION["id"] = $response["id_usuario"];
                                        $_SESSION["nombres"] = $response["nombre_usuario"];
                                        $_SESSION["foto"] = $response["foto"];
                                        $_SESSION["id_rol"] = $response["id_rol"];

                                        echo '<div class="alert alert-warning">Acceso Correcto</div>';
                                        echo '<script>
                                                 matPreloader("off");
                                                 fncSweetAlert("close", "", "");
                                                window.location = "inicio";
                                             </script>';
                                    }else{
                                        echo '<script>
                                                matPreloader("off");
                                                fncSweetAlert("error", "Usuario o Contraseña Incorrecta", "");
                
                                            </script>';
                                        
                                        // echo '<div class="alert alert-danger">El usuario no se encuentra activo</div>';
                                    }

                            }else{
                                echo '<script>
                                        matPreloader("off");
                                        fncSweetAlert("error", "Usuario o Contraseña Incorrecta", "");
        
                                    </script>';
                              // echo '<div class="alert alert-danger">Usuario o Contraseña Incorrecta</div>';
                            }
                   }else{
                        echo '<script>
                                        matPreloader("off");
                                        fncSweetAlert("error", "Datos no permitidos", "");
        
                                    </script>';
                       // echo '<div class="alert alert-danger">Datos no permitidos</div>';
                   }
               
            }
        }
    }