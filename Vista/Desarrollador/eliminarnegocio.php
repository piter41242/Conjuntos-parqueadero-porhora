<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Negocio.php");
//print_r($_POST);
if (isset($_POST['id'])) {
	$id=$_POST['id'];
	$negocio = Negocio::buscarId($id);
	
	if (!empty($negocio)) {
		//$countNegocio=count($negocio);
		$json = json_encode($negocio,JSON_UNESCAPED_UNICODE);
		echo $json;
		
	}else{
		echo "NO";
	}
	
}
?>