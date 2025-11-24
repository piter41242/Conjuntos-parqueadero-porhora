<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Tipovehiculo.php");

BD::crearInstancia();
class ControladorTipovehiculo{

	public function crear(){
		$nombre=$_POST['nombre'];
		$tipo=Tipovehiculo::buscarNombre($nombre);
		if (!empty($tipo)) {
			print_r("YA EXISTE UN VEHICULO CON ESE NOMBRE");
			header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");
		}else{
			Tipovehiculo::crear($nombre);
			header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");
		}
		
	}
	public function editar(){
		$id=$_POST['id'];
		$nombre=$_POST['nombre'];
		$tipoId=Tipovehiculo::buscaridTipovehiculo($id);
		$tipoNom=Tipovehiculo::buscarNombre($nombre);
		if ($tipoId['nombre']==$tipoNom['nombre']) {
			Tipovehiculo::editar($id,$nombre);
			header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");
		}else{
			if (!empty($tipoNom)) {
				print_r("YA EXISTE UN VEHICULO CON ESE NOMBRE");
				header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");

			}else{
				Tipovehiculo::editar($id,$nombre);
				header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");
			}
		}
		
		
		
	}
	public function eliminar(){
		$id=$_POST['id'];
		Tipovehiculo::eliminar($id);
		header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");
	}
	
}
?>