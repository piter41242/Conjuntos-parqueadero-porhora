<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Usuario.php");
//print_r($_POST);
if (isset($_POST['id'])) {
	$id=$_POST['id'];
	$usuario = Usuario::buscarId($id);
	
	if (!empty($usuario)) {
		//$countNegocio=count($negocio);
		$json = json_encode($usuario,JSON_UNESCAPED_UNICODE);
		echo $json;
		
	}else{
		echo "NO";
	}
	
}
?>