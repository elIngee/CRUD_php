<?php
$conexion = new mysqli( "10.100.12.58","Adib","Ayelet2014**","crud_php");
$conexion->set_charset("utf8");
?>
<?php
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}?>