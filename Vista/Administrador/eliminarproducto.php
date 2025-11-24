<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Producto.php");
//print_r($_POST);
if ($_POST) {
	$id=$_POST['id'];
	//print_r($id);
	$productox = Producto::buscarId($id);
	//print_r($productox);
	if (!empty($productox)) {
		//$countNegocio=count($negocio);
		$json = json_encode($productox,JSON_UNESCAPED_UNICODE);
		echo $json;
		
	}else{
		echo "NO";
	}
	
}
?>