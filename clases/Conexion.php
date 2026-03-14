<?php

class Conexion {

    public static function conectar(){

        $servidor = "localhost";
        $usuario = "helpdesk";
        $password = "1234";
        $bd = "helpdesk";

        $conexion = mysqli_connect($servidor,$usuario,$password,$bd);

        return $conexion;

    }


}
?>