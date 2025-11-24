<?php 	
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Gastos.php"); 

BD::crearInstancia();
//session_start();
class ControladorGastos
{
	
	public static function inicio()
	{
		$gasto = Gastos::consultarTodos();
		//print_r($negocio);
		include_once("gastos.php");
	}
	public static function inicioVendedor()
	{
		date_default_timezone_set('America/Bogota');
		$Object = new DateTime();
		$anio=$Object->format("Y");
		$mes=$Object->format("m");
		$dia=$Object->format("d");
		$hora = $Object->format("H");
		$minuto = $Object->format("i");
		$segundo = $Object->format("s");

		$fechaActual=$Object->format("Y-m-d");
		//print_r($fechaActual);
		$gasto = Gastos::consultarUsuarioInner($_SESSION['usuario']['idUsuario'],$fechaActual);
		
		//print_r("controlador ".$gasto[0]);
		include_once("gastos.php");
	}

	public static function crear()
	{
		if ($_POST) {
			$nombre=$_POST['nombre'];
			$valor=$_POST['valor'];
			$fechaActual = date('Y-m-d');
			
			Gastos::crear($nombre,$valor,$_SESSION['usuario']['idUsuario']);
			$gasto = Gastos::consultarUsuarioInner($_SESSION['usuario']['idUsuario'],$fechaActual);
			header("Location:./../../Vista/Vendedor/inicio.php?controlador=gastos&accion=inicioVendedor&dive=l4");
		}
		
		//print_r($nombre.$valor.$_SESSION['usuario']['idUsurio']);
		
		include_once("gastos.php");
	}
	public static function editar()
	{
		if ($_POST) {
			$nombre=$_POST['nombre'];
			$id=$_POST['id'];
			$fechaActual = date('Y-m-d');
			
			Gastos::editarUsuario($nombre,$valor,$_SESSION['usuario']['idUsuario']);
			$gasto = Gastos::consultarUsuarioInner($_SESSION['usuario']['idUsuario'],$fechaActual);
			//header("Location:./../../Vista/Vendedor/inicio.php?controlador=gastos&accion=inicioVendedor&dive=l3");
		}
		
		//print_r($nombre.$valor.$_SESSION['usuario']['idUsurio']);
		
		include_once("gastos.php");
	}
	public static function editarAdmin()
	{
		if ($_POST) {
			$nombre=$_POST['nombre'];
			$id=$_POST['idGasto'];
			$valor=$_POST['valor'];
			
			
			Gastos::editar($nombre,$valor,$id);
			
			header("Location:./../../Vista/Administrador/inicio.php?controlador=gastos&accion=inicio&dive=l7");
		}
		
		//print_r($nombre.$valor.$_SESSION['usuario']['idUsurio']);
		
		include_once("gastos.php");
	}
	public static function eliminar(){
		$id=$_POST['id'];
		Gastos::eliminar($id);
		header("Location:./../../Vista/Administrador/inicio.php?controlador=gastos&accion=inicio&dive=l7");
	}
}
?>