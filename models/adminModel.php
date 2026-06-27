<?php
    require_once("conexion.php");
    class AdminsModel
    {
        static public function Login($datos)
        {
            $stmt = Conexion::Connect()->prepare("SELECT * FROM usuarios WHERE usuario = :usuario");
            $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->close();
            $stmt=null;

        }

        static public function SelectUsuarios($datos)
        {
            try {

                //buscar si el usuario existe
                if($datos["opcion"]==1)
                    {
                        $conexion = Conexion::Connect();
                        $stmt = $conexion->prepare("
                            SELECT * FROM usuarios WHERE usuario = :usuario and estado = 'ACTIVO'
                        ");
                        $stmt->bindParam(":usuario", $datos['usuario'], PDO::PARAM_STR);
                        $stmt->execute();
                        return $stmt->fetchAll();
                        $stmt->close();
                        $stmt=null;
                    }


            } catch(PDOException $e){

                return [
                    "status" => false,
                    "id" => null,
                    "error_code" =>"",
                    "error_number" => "",
                    "message" => $e->getMessage()
                ];
            }
        }


        static public function CrearUsuario($datos)
        {
            try{

                $conexion = Conexion::Connect();
                $stmt = $conexion->prepare("
                    INSERT INTO usuarios(
                        nombre_usuario, usuario, password_usuario, id_rol,
                        foto, fecha_login
                        ) VALUES (
                            :nombre_usuario, :usuario, :password_usuario, :id_rol,
                            :foto, :fecha_login
                        )
                ");
                $stmt->bindParam(":nombre_usuario", $datos['nombre_usuario'], PDO::PARAM_STR);
                $stmt->bindParam(":usuario", $datos['usuario'], PDO::PARAM_STR);
                $stmt->bindParam(":password_usuario", $datos['password_usuario'], PDO::PARAM_STR);
                $stmt->bindParam(":id_rol", $datos['id_rol'], PDO::PARAM_STR);
                $stmt->bindParam(":foto", $datos['foto'], PDO::PARAM_STR);
                $stmt->bindParam(":fecha_login", $datos['fecha_login'], PDO::PARAM_STR);

                if($stmt->execute()){
                    return [
                        "status"=> true,
                        "id"=>$conexion->lastInsertId(), //guardando el Id de la tabla
                        "message"=>"Registro Satisfactorio"
                    ];

                }else{

                    $error = $stmt->errorInfo();

                    return [
                        "status" => false,
                        "id" => null,
                        "error_code" => $error[0],
                        "error_number" => $error[1],
                        "message" => $error[2]
                    ];
                }



            } catch(PDOException $e){

                return [
                    "status" => false,
                    "id" => null,
                    "error_code" =>"",
                    "error_number" => "",
                    "message" => $e->getMessage()
                ];
            }

        }

        static public function UpdateUsuario($datos)
        {
            try{

                if($datos['opcion']==1){
                    $conexion = Conexion::Connect();
                    $stmt = $conexion->prepare("
                        UPDATE usuarios 
                        SET foto=:foto
                        WHERE id_usuario=:id_usuario
                    ");
                    $stmt->bindParam(":foto", $datos["foto"], PDO::PARAM_STR);
                    $stmt->bindParam(":id_usuario", $datos["id_usuario"], PDO::PARAM_STR);
                
                    if($stmt->execute()){
                        return [
                            "status" => true,
                            "message" => "Registro satisfactorio"
                        ];
                    }else{
                        $error = $stmt->errorInfo();
                        return [
                            "status" => false,
                            "error_code" => $error[0],
                            "error_number" => $error[1],
                            "message" => $error[2]
                        ];
                    }

                }

            
            } catch(PDOException $e){

                return [
                    "status" => false,
                    "id" => null,
                    "error_code" =>"",
                    "error_number" => "",
                    "message" => $e->getMessage()
                ];
            }
        }
    }