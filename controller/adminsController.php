<?php
require_once("models/adminsModel.php");
class AdminsController
{
    public function Login()
    {
        if (isset($_POST["login_usuario"]) && isset($_POST["login_password"])) {

            if (
                preg_match('/^[a-zA-Z0-9]+$/', $_POST["login_usuario"]) &&
                preg_match('/^[a-zA-Z0-9]+$/', $_POST["login_password"])
            ) {
                echo '<script>
                                matPreloader("on");
                                fncSweetAlert("loading", "Espere un momento mientras se conecta", "");
                        
                            </script>';


                //$encriptar = $_POST["login_password"]; // crypt($_POST["login_password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
                $encriptar = crypt($_POST["login_password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
                $datos = array(
                    "tabla" => 'usuarios',
                    "usuario" => $_POST["login_usuario"],
                    "password_usuario" => $encriptar
                );
                $response = AdminsModel::Login($datos);
                if ($response["usuario"] == $_POST["login_usuario"] && $response["password_usuario"] == $encriptar) {
                    if ($response["estado"] == "ACTIVO") {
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
                    } else {
                        echo '<script>
                                                matPreloader("off");
                                                fncSweetAlert("error", "El usuario no se encuentra activo", "");
                
                                            </script>';

                        // echo '<div class="alert alert-danger">El usuario no se encuentra activo</div>';
                    }

                } else {
                    echo '<script>
                                        matPreloader("off");
                                        fncSweetAlert("error", "Usuario o Contraseña Incorrecta", "");
        
                                    </script>';
                    // echo '<div class="alert alert-danger">Usuario o Contraseña Incorrecta</div>';
                }
            } else {
                echo '<script>
                                        matPreloader("off");
                                        fncSweetAlert("error", "Datos no permitidos", "");
        
                                    </script>';
                // echo '<div class="alert alert-danger">Datos no permitidos</div>';
            }

        }
    }

    public function CrearUsuario()
    {
        if (isset($_POST["usuario"]) && isset($_POST["password"])) {
            if (
                preg_match('/^[A-Za-zñÑáéíóúÁÉÍÓÚ ]{1,}$/', $_POST["des_usuario"]) &&
                preg_match('/^[A-Za-z0-9]{1,}$/', $_POST["usuario"]) &&
                preg_match('/^[#\\=\\$\\;\\*\\_\\?\\¿\\!\\¡\\:\\.\\,\\0-9a-zA-Z]{1,}$/', $_POST["password"])
            ) {
                //REGISTRAR FECHA DE LOGIN
                date_default_timezone_set('America/Lima');
                $fecha = date('Y-m-d');
                $hora = date('H:i:s');

                $fechaActual = $fecha . ' ' . $hora;

                //ENCRIPTAR PASSWORR
                $encriptar = crypt($_POST["password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

                $data = array(
                    "nombre_usuario" => $_POST["des_usuario"],
                    "usuario" => $_POST["usuario"],
                    "password_usuario" => $encriptar,
                    "id_rol" => 1,
                    "foto" => "views/assets/img/users/default/userdefault.png",
                    "fecha_login" => $fechaActual,
                    "opcion" => 1

                );

                //verificar si el usuario existe
                $response = AdminsModel::SelectUsuarios($data);

                if (!$response) {
                    //insertar usuario
                    $response = AdminsModel::CrearUsuario($data);
                    if (isset($response['status']) == true) {
                        //guardar la imagen
                        $id = $response['id'];

                        if (isset($_FILES["picture"]["tmp_name"]) && !empty($_FILES["picture"]["tmp_name"])) {

                            $camposImagen = array(

                                "file" => $_FILES["picture"]["tmp_name"],
                                "type" => $_FILES["picture"]["type"],
                                "folder" => "users/" . $id,
                                "name" => $id,
                                "width" => 215,
                                "height" => 215
                            );

                            //validacion de imagen
                            $resultadoFoto = procesarImagen($camposImagen);

                            if ($resultadoFoto['success']) {
                                //hasta aqui! la imagen se guardo en el servidor

                                //prepar para actualizar la imagen en la BD
                                $datosUpdate = array(
                                    "id_usuario" => $id,
                                    "foto" => "views/assets/img/" . $resultadoFoto['ruta'],
                                    "opcion" => 1
                                );
                                $responseUpdate = AdminsModel::UpdateUsuario($datosUpdate);
                                if (isset($responseUpdate["status"]) == true) {

                                    echo '<div class="alert alert-warning">Registro satisfario</div>';
                                }
                            } else {
                                echo '<div class="alert alert-danger">Aun falta registra la Imagen</div>';
                            }
                        }



                    } else {
                        echo '<div class="alert alert-warning">' . $response['message'] . '</div>';
                    }


                } else {
                    echo '<div class="alert alert-danger">Ya existe</div>';
                }
                echo '<pre>';
                print_r($data);
                echo '</pre>';


            }
        }
    }
}



function procesarImagen($datos)
{
    // Validar datos requeridos
    if (!isset($datos['file']) || !file_exists($datos['file'])) {
        return ['success' => false, 'error' => 'Archivo no válido'];
    }

    if (!isset($datos['folder']) || !isset($datos['name'])) {
        return ['success' => false, 'error' => 'Faltan datos de destino'];
    }

    // Crear carpeta si no existe
    //$carpetaDestino = $_SERVER['DOCUMENT_ROOT'] . '/' . $datos['folder'];
    $carpetaDestino = "views/assets/img/" . $datos['folder'];
    if (!is_dir($carpetaDestino)) {
        if (!mkdir($carpetaDestino, 0755, true)) {
            return ['success' => false, 'error' => 'No se pudo crear la carpeta'];
        }
    }

    // Obtener dimensiones originales
    $info = getimagesize($datos['file']);
    if (!$info) {
        return ['success' => false, 'error' => 'No es una imagen válida'];
    }

    list($anchoOriginal, $altoOriginal, $tipo) = $info;

    // Crear imagen según tipo
    switch ($tipo) {
        case IMAGETYPE_JPEG:
            $imagenOriginal = imagecreatefromjpeg($datos['file']);
            break;
        case IMAGETYPE_PNG:
            $imagenOriginal = imagecreatefrompng($datos['file']);
            break;
        case IMAGETYPE_GIF:
            $imagenOriginal = imagecreatefromgif($datos['file']);
            break;
        default:
            return ['success' => false, 'error' => 'Formato no soportado'];
    }

    // Crear imagen redimensionada
    $anchoDestino = $datos['width'] ?? $anchoOriginal;
    $altoDestino = $datos['height'] ?? $altoOriginal;

    $imagenDestino = imagecreatetruecolor($anchoDestino, $altoDestino);

    // Preservar transparencia para PNG y GIF
    if ($tipo == IMAGETYPE_PNG || $tipo == IMAGETYPE_GIF) {
        imagecolortransparent($imagenDestino, imagecolorallocatealpha($imagenDestino, 0, 0, 0, 127));
        imagealphablending($imagenDestino, false);
        imagesavealpha($imagenDestino, true);
    }

    // Redimensionar
    imagecopyresampled(
        $imagenDestino,
        $imagenOriginal,
        0,
        0,
        0,
        0,
        $anchoDestino,
        $altoDestino,
        $anchoOriginal,
        $altoOriginal
    );

    // Generar nombre de archivo
    $extension = image_type_to_extension($tipo);
    $rutaFinal = $carpetaDestino . '/' . $datos['name'] . $extension;

    // Guardar imagen
    $guardado = false;
    switch ($tipo) {
        case IMAGETYPE_JPEG:
            $guardado = imagejpeg($imagenDestino, $rutaFinal, 90);
            break;
        case IMAGETYPE_PNG:
            $guardado = imagepng($imagenDestino, $rutaFinal, 9);
            break;
        case IMAGETYPE_GIF:
            $guardado = imagegif($imagenDestino, $rutaFinal);
            break;
    }

    // Liberar memoria
    imagedestroy($imagenOriginal);
    imagedestroy($imagenDestino);

    // Eliminar archivo temporal
    @unlink($datos['file']);

    if ($guardado) {
        return [
            'success' => true,
            'ruta' => $datos['folder'] . '/' . $datos['name'] . $extension
        ];
    }

    return ['success' => false, 'error' => 'Error al guardar la imagen'];
}