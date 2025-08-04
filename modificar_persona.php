<?php
//en esta parte se valida si el boton su esta pecionando
 if (!empty($_POST["btnregistrar"])) {
    //recolectamos las datos de nombre, apellido, dni, fecha y correo envariables
    if (!empty($_POST["nombre"]) && !empty($_POST["apellido"]) && !empty($_POST["dni"]) && !empty($_POST["fecha"]) && !empty($_POST["correo"])) {
         $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $dni = $_POST["dni"];
        $fecha = $_POST["fecha"];
        $correo = $_POST["correo"];
   //conectamos y modificamops los datos en la base de datos
        $sql = $conexion->query("UPDATE persona SET nombre='$nombre', apellido='$apellido', dni='$dni', fecha_nac='$fecha', correo='$correo' WHERE id_persona=$id");

        if ($sql==1){
            header("location: index.php");

        }else{
             echo '<div class="alert alert-danger">Error al modificar producto</div>';


        }


       
    } else {
        echo '<div class="alert alert-warning">Todos los campos son obligatorios</div>';
    }
    
 }

?>