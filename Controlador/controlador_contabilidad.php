<?php 
	include_once("../../Modelo/conexion.php");
	include_once("../../Modelo/Entrada.php");
	include_once("../../Modelo/Detalleentrada.php");
	
	BD::crearInstancia();

	class ControladorContabilidad
	{
		
		function inicio(){
			//$producto=Producto::consultarTodosInner();
			//print_r($producto);

			include_once("contabilidad.php");
		}
	}
 ?>