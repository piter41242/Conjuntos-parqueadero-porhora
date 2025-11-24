<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Tarifa.php");
include_once("../../Modelo/Tipovehiculo.php");

BD::crearInstancia();
class ControladorTarifa{

	public function crear(){
		$nombre=$_POST['nombre'];
		$tipo=$_POST['tipo'];	
		$valor=$_POST['valor'];
		$tipotarifa=$_POST['tipotarifa'];
		
		foreach ($_FILES['archivo']['tmp_name'] as $key => $tmp_name) {
			//nombre del archivo

			$filename = $_FILES['archivo']['name'][$key];
			//ruta del archivo
			$temporal = $_FILES['archivo']['tmp_name'][$key];
				//$contador1++;
			$directorio = "../../archivos/".$nombre."/";
			if (!file_exists($directorio)) {
				mkdir($directorio,0777);
			}
			$dir = opendir($directorio);
			$ruta = $directorio."".$nombre.'.';
			$tipoDocumento = pathinfo($filename, PATHINFO_EXTENSION);



			if (move_uploaded_file($temporal, $ruta.$tipoDocumento)) {
				Tarifa::crear($nombre,$tipo,$valor,$tipotarifa,$ruta.$tipoDocumento);

				header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");




			}else{
				echo "Ha ocurrido un error";
			}
			closedir($dir);

		}
	}
	public function editar(){
		$id=$_POST['id'];
		$nombre=$_POST['nombre'];
		$tipo=$_POST['tipo'];	
		$valor=$_POST['valor'];
		$tipotarifa=$_POST['tipotarifa'];
		
		foreach ($_FILES['archivo']['tmp_name'] as $key => $tmp_name) {
			//nombre del archivo

			$filename = $_FILES['archivo']['name'][$key];
			//ruta del archivo
			$temporal = $_FILES['archivo']['tmp_name'][$key];
				//$contador1++;
			$directorio = "../../archivos/".$nombre."/";
			if (!file_exists($directorio)) {
				mkdir($directorio,0777);
			}
			$dir = opendir($directorio);
			$ruta = $directorio."".$nombre.'.';
			$tipoDocumento = pathinfo($filename, PATHINFO_EXTENSION);
				if (move_uploaded_file($temporal, $ruta.$tipoDocumento)) {
					Tarifa::editar($id,$nombre,$tipo,$valor,$tipotarifa,$ruta.$tipoDocumento);

					header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");

				}else{
					
					Tarifa::editarSinimagen($id,$nombre,$tipo,$valor,$tipotarifa);
					header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");
				}


			
			closedir($dir);

		}
	}
	public function eliminar(){
		$id=$_POST['id'];
		Tarifa::eliminar($id);
		header("Location:./../../Vista/Administrador/inicio.php?controlador=parqueadero&accion=inicio&dive=l4");
	}
	
}
?>