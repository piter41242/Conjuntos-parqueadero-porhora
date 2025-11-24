<?php 
include_once("Modelo/conexion.php");
include_once("Modelo/Usuario.php");
BD::crearInstancia();
if (isset($_POST['validar'])) {
	$usuario=$_POST['usuario'];s
	$clave=$_POST['clave'];
	//echo $usuario;

	$inicio= Usuario::buscarUsuario($usuario);
	print_r($inicio);
	if (!empty($inicio)) {
		$json = json_encode($inicio,JSON_UNESCAPED_UNICODE);
		echo $json;

	}else{
		echo "NO";
	}
	include_once("index.php");	
}

?>