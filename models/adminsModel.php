<?php
    require_once("conexion.php");
    class AdminsModel
    {
        static public function Login($datos)
        {
            $stmt = Conexion::Connect()->prepare("SELECT * FROM usuarios WHERE usuario = :usuario");
            $stmt->bindParam(":usuario", $datos["usuario"], PDO:: PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->close();
            $stmt = null;
            
        }
    }
    
?>