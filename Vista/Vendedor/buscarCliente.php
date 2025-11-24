<?php
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Cliente.php");
include_once("../../Modelo/Vehiculo.php");
BD::crearInstancia();
$id=$_POST['id'];
$cliente=Vehiculo::buscaridVehiculo($id);
if (!empty($cliente)) {
		//$countNegocio=count($negocio);
	$json = json_encode($cliente,JSON_UNESCAPED_UNICODE);
	echo $json;

}else{
	echo "NO";
}
?>