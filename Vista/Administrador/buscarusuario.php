
<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Usuario.php");
session_start();
if (isset($_POST['id'])) {
	$id=$_POST['id'];
	$usuario=Usuario::buscarId($id);

	
	
	$json = json_encode($usuario,JSON_UNESCAPED_UNICODE);

	
	print_r($json);
}
if (isset($_POST['idEncriptado'])) {
	$id=$_POST['idEncriptado'];
	
	$usuario=Usuario::buscarId($id);
	//print_r($usuario->clave);
	@$_SESSION['desencriptar']=$usuario->clave;
	
	$json = json_encode($_SESSION['desencriptar'],JSON_UNESCAPED_UNICODE);

	
	print_r($json);
}
?>