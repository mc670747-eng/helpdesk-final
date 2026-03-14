<?php

include "clases/Conexion.php";

$conexion = Conexion::conectar();

if($conexion){
    echo "Conexion exitosa con la base de datos";
}else{
    echo "Error de conexion";
}

?>
