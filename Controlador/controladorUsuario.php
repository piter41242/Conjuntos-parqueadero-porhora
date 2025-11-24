<?php 
include_once("../Modelo/conexion.php");
include_once("../Modelo/Usuario.php");
session_start();

if (isset($_POST['crearusuario'])) {
	$nombre=$_POST['nombre'];
	$usuario=$_POST['usuario'];
	$clave=$_POST['clave'];
	$direccion=$_POST['direccion'];
	$telefono=$_POST['telefono'];
	$permiso=$_POST['permiso'];
	$negocio=$_SESSION['usuario']['negocio'];
	$passFuerte=password_hash($clave,PASSWORD_DEFAULT);
	$usuarioId=Usuario::buscarUsuario($usuario);
	$estado=$_POST['estado'];
	if ($usuarioId) {
		$json = "EXISTE";
	}else{
		$usuarioCreado=Usuario::crear($nombre,$usuario,$passFuerte,$direccion,$telefono,$permiso,$negocio,$estado);
		if (!empty($usuarioCreado)) {

			$json = json_encode($usuario,JSON_UNESCAPED_UNICODE);
		}else{
			$json = "ERROR";
		}
	}
	
	print_r($json);
}
if (isset($_POST['editarusuario'])) {
	$id=$_POST['id'];
	$nombre=$_POST['nombre'];
	$usuario=$_POST['usuario'];
	$clave=$_POST['clave'];
	$direccion=$_POST['direccion'];
	$telefono=$_POST['telefono'];
	$permiso=$_POST['permiso'];
	$negocio=$_SESSION['usuario']['negocio'];
	$passFuerte=password_hash($clave,PASSWORD_DEFAULT);
	$usuarioId=Usuario::buscarUsuario($usuario);
	$estado=$_POST['estado'];

	if ($usuarioId) {
		if ($usuarioId['idUsuario']!=$id) {
			$json = "EXISTE";
		}else{
			$usuarioCreado=Usuario::modificar($id,$nombre,$usuario,$passFuerte,$direccion,$telefono,$permiso,$negocio,$estado);
			

				$json = json_encode($usuario,JSON_UNESCAPED_UNICODE);
			
		}
		
	}else{
		$usuarioCreado=Usuario::modificar($id,$nombre,$usuario,$passFuerte,$direccion,$telefono,$permiso,$negocio);

			$json = json_encode($usuario,JSON_UNESCAPED_UNICODE);
		
	}
	
	print_r($json);
}

?>