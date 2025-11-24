<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Cliente.php");
include_once("../../Modelo/Vehiculo.php");
BD::crearInstancia();

class ControladorCliente 
{
	
	public static function inicio()
	{
		$cliente=Vehiculo::consultarTodosInner();
		include_once("cliente.php");
	}
	public static function crear(){
		$placa=$_POST['placa'];
		$modelo=$_POST['modelo'];
		$color=$_POST['color'];
		$nombre=$_POST['nombre'];
		$telefono=$_POST['telefono'];
		$cliente=Cliente::buscarNombre($nombre);
		//print_r($cliente[0]['idCliente']);
		if (empty($cliente)) {
			$crear=Cliente::crear("",$nombre,"",$telefono,"");
			if ($crear) {
				$cliente2=Cliente::buscarNombre($nombre);
				$vehiculo=Vehiculo::buscarPlaca($placa);
				if (empty($vehiculo)) {
					Vehiculo::crear($placa,$modelo,$color,$cliente2[0]['idCliente']);
				}else{

				}
				header("Location:./../../Vista/Vendedor/inicio.php?controlador=cliente&accion=inicio&dive=l3");
			}else{

			}
			
		}else{

			$vehiculo=Vehiculo::buscarPlaca($placa);
			if (empty($vehiculo)) {
				Vehiculo::crear($placa,$modelo,$color,$cliente[0]['idCliente']);
			}else{

			}
			header("Location:./../../Vista/Vendedor/inicio.php?controlador=cliente&accion=inicio&dive=l3");
		}
		
		

		
	}
	public static function editar(){
		$idCliente=$_POST['idVehiculo'];
		$placa=$_POST['placa'];
		$modelo=$_POST['modelo'];
		$color=$_POST['color'];
		$cliente=$_POST['cliente'];
		$editar=Vehiculo::editar($idCliente,$placa,$modelo,$color,$cliente);
		if (isset($editar)) {
			header("Location:./../../Vista/Vendedor/inicio.php?controlador=cliente&accion=inicio&dive=l3");
		}else{
			header("Location:./../../Vista/Vendedor/inicio.php?controlador=cliente&accion=inicio&dive=l3");
		}

		
	}
	public static function eliminar(){
		$idCliente=$_POST['idVehiculo'];
		

		
		try {
			$eliminar=Vehiculo::eliminar($idCliente);
			if (isset($eliminar)) {
				header("Location:./../../Vista/Vendedor/inicio.php?controlador=cliente&accion=inicio&dive=l3");
			}else{
				header("Location:./../../Vista/Vendedor/inicio.php?controlador=cliente&accion=inicio&dive=l3");
			}
		} catch (Exception $e) {
			header("Location:./../../Vista/Vendedor/inicio.php?controlador=cliente&accion=inicio&dive=l3");
			
			
		}
		

		
	}
}

?>