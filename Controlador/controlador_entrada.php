<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Entrada.php");
include_once("../../Modelo/Detalleentrada.php");
BD::crearInstancia();
/**
 * 
 */
class ControladorEntrada
{
	
	function inicio()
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

		$entrada = Entrada::buscarTodosInner();
		$salida = Entrada::buscarFechaSalida($fechaActual);
		//print_r($entrada);
		include_once("salida.php");
		
	}
	function inicioadmin()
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

		$entrada = Entrada::buscarTodosInner();
		$salida = Detalleentrada::buscarFechaInner($fechaActual);
		include_once("salida.php");
		
	}
	function eliminar(){
		$id=$_POST['id'];
		$detalle=Detalleentrada::buscarEntrada($id);
		if (empty($detalle)) {
			Entrada::eliminar($id);
		}else{
			foreach ($detalle as $key => $value) {
				Detalleentrada::eliminar($value['idDetalle']);
			}
			Entrada::eliminar($id);
		}
		header("Location:./../../Vista/Administrador/inicio.php?controlador=entrada&accion=inicioadmin&dive=l6");

	}
}

 ?>