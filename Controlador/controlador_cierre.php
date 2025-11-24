<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Modopago.php");
include_once("../../Modelo/Gastos.php");
include_once("../../Modelo/Entrada.php");

BD::crearInstancia();

class ControladorCierre
{
	
	function inicioVendedor()
	{
		$Object = new DateTime();
		$Object->setTimezone(new DateTimeZone('America/Bogota'));
		$fechaActual = $Object->format("Y-m-d");
		$venta=Entrada::buscarUsuarioFecha($_SESSION['usuario']['idUsuario'],$fechaActual);
		$gasto=Gastos::consultarUsuario($_SESSION['usuario']['idUsuario'],$fechaActual);
		//print_r($gasto);

		include_once("cierre.php");
	}
	function crear()
	{
		if ($_POST) {
			$pagacon = $_POST['pagacon'];
			print_r($pagacon);
			header("Location:./../../Vista/Vendedor/inicio.php?controlador=detalleventa&accion=inicio&dive=l2");
		}
		
	}
}
?>