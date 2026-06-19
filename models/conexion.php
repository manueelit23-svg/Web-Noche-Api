<?php
class Conexion
{
    static public function Connect()
    {
        try {

            $link = new PDO("mysql:host=localhost;dbname=sysacademico", "root", "");

            $link->exec("set names utf8");

        } catch (PDOException $e) {

            die("Error: " . $e->getMessage());

        }

        return $link;
    }
}