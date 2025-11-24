<?php 
include_once("../Modelo/conexion.php");
include_once("../Modelo/Usuario.php");
BD::crearInstancia();
session_start();
$usuario=$_POST['usuario'];
$clave=$_POST['clave'];
//$inicio=Usuario::buscarUsuario($usuario);

$inicio= Usuario::buscarUsuario($usuario);
if (!empty($inicio)) {
	if ($inicio['estado']==2) {
		header("Location:./../index.php?ps=bloqueo");
	}else{
		if (($inicio['permiso']==1)&&(password_verify($clave, $inicio['clave']))) {
			@$_SESSION['usuario']['idUsuario'] = $inicio['idUsuario'];
			@$_SESSION['usuario']['nombre'] = $inicio['nombre'];
			@$_SESSION['usuario']['usuario'] = $inicio['usuario'];
			@$_SESSION['usuario']['clave'] = $clave;
			@$_SESSION['usuario']['direccion'] = @$inicio['direccion'];

			@$_SESSION['usuario']['telefono'] = @$inicio['telefono'];
			@$_SESSION['usuario']['permiso'] = @$inicio['permiso'];
			@$_SESSION['usuario']['negocio'] = @$inicio['negocio'];
			@$_SESSION['usuario']['estado'] = @$inicio['estado'];

			header("Location:./../Vista/Desarrollador/inicio.php?controlador=usuario&accion=inicio&dive=l2");
		}else if(($inicio['permiso']==2)&&(password_verify($clave, $inicio['clave']))){
			@$_SESSION['usuario']['idUsuario'] = $inicio['idUsuario'];
			@$_SESSION['usuario']['nombre'] = $inicio['nombre'];
			@$_SESSION['usuario']['usuario'] = $inicio['usuario'];
			@$_SESSION['usuario']['clave'] = $clave;
			@$_SESSION['usuario']['direccion'] = @$inicio['direccion'];

			@$_SESSION['usuario']['telefono'] = @$inicio['telefono'];
			@$_SESSION['usuario']['permiso'] = @$inicio['permiso'];
			@$_SESSION['usuario']['negocio'] = @$inicio['negocio'];
			@$_SESSION['usuario']['estado'] = @$inicio['estado'];

			header("Location:./../Vista/Administrador/inicio.php?controlador=usuario&accion=inicio&dive=l2");
		}else if(($inicio['permiso']==3)&&(password_verify($clave, $inicio['clave']))){
			@$_SESSION['usuario']['idUsuario'] = $inicio['idUsuario'];
			@$_SESSION['usuario']['nombre'] = $inicio['nombre'];
			@$_SESSION['usuario']['usuario'] = $inicio['usuario'];
			@$_SESSION['usuario']['clave'] = $clave;
			@$_SESSION['usuario']['direccion'] = @$inicio['direccion'];

			@$_SESSION['usuario']['telefono'] = @$inicio['telefono'];
			@$_SESSION['usuario']['permiso'] = @$inicio['permiso'];
			@$_SESSION['usuario']['negocio'] = @$inicio['negocio'];
			@$_SESSION['usuario']['estado'] = @$inicio['estado'];

			header("Location:./../Vista/Vendedor/inicio.php?controlador=usuario&accion=inicio&dive=l2");
		}else{	
			header("Location:./../index.php?ps=login");
		}
	}
	
}else{
	header("Location:./../index.php?ps=login");
}
include_once('../index.php');

?>