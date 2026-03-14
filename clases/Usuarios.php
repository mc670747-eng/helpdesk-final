<?php

session_start();

include "Conexion.php";

class Usuarios extends Conexion{

    public function loginUsuario($usuario, $password){

        $conexion = Conexion::conectar();

        $sql  = "SELECT * FROM t_usuarios 
                WHERE usuario = '$usuario' 
                AND password = '$password'";

        $respuesta = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($respuesta) > 0){

            $datosUsuarios = mysqli_fetch_array($respuesta);

            $_SESSION['usuario']['nombre'] = $datosUsuarios['usuario'];
            $_SESSION['usuario']['id'] = $datosUsuarios['id_usuario'];
            $_SESSION['usuario']['rol'] = $datosUsuarios['id_rol'];

            return 1;

        }else{

            return 0;

        }

    }

}

?>

