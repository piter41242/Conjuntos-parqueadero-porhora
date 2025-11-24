<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Usuario.php");
include_once("../../Modelo/Permiso.php");
include_once("../../Modelo/Tarifa.php");
BD::crearInstancia();
class ControladorParqueadero
{
	
	public function inicio(){
		$tarifa=Tarifa::consultarTodosInner();
		include_once("parqueadero.php");
	}
}
 ?>