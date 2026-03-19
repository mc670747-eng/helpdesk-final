<?php
    class Conexion {
        public function conectar() {
            $servidor = "localhost";
            $usuario = "helpdesk";
            $password = "1234";
            $db = "helpdesk";
            $conexion = mysqli_connect($servidor, $usuario, $password, $db);
            return $conexion;
        }
    }