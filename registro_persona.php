<?php
include "modelo/conexion.php";
if (!empty($_POST['btnregistrar'])) {

    if (!empty($_POST['nombre']) && !empty($_POST['apellido']) && !empty($_POST['dni']) && !empty($_POST['fecha']) && !empty($_POST['correo'])) {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $dni = $_POST['dni'];
        $fecha = $_POST['fecha'];
        $correo = $_POST['correo'];
        
//     en esta parte inserta los datos en la base de datos
        $sql= $conexion->query(" insert into persona (nombre, apellido, dni, fecha_nac, correo) values ('$nombre', '$apellido', '$dni', '$fecha', '$correo');");
        if ($sql==1) {
            echo '<div class="alert alert-success">Persona registrado correctamente</div>';
        } else {
            echo '<div class="alert alert-danger">Error al registrar la persona</div>';
        }


    }else {
        echo '<div class="alert alert-warning">Se necesita llenar todos los campos</div>';    
    }
}

?>