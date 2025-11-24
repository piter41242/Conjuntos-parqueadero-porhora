<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Negocio.php"); 
include_once("../../Modelo/Usuario.php"); 

BD::crearInstancia();

class ControladorNegocio
{
	
	public static function inicio()
	{
		$negocio = Negocio::consultarTodos();
		//print_r($negocio);
		include_once("empresa.php");
	}
	public static function crear(){
		if ($_POST) {
			$nit=$_POST['nit'];
			$nombre=$_POST['nombre'];
			$direccion = $_POST['direccion'];
			$telefono = $_POST['telefono'];
			$correo=$_POST['correo'];
			//print_r($_FILES['archivo']);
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
					$sql_datos= Negocio::crear($nit,$nombre,$direccion,$telefono,$correo,$ruta.$tipoDocumento);
					if ($sql_datos) {
						$ultimoNegocio=Negocio::ultimo();
						$passFuerte=password_hash('1234',PASSWORD_DEFAULT);
						Usuario::crear($nombre,$nombre,$passFuerte,$direccion,$telefono,2,$ultimoNegocio,1);
						header("Location:./../../Vista/Desarrollador/inicio.php?controlador=negocio&accion=inicio&dive=l3");
					}else{
						header("Location:./../../Vista/Desarrollador/inicio.php?controlador=negocio&accion=inicio&dive=l3");
					}
					
					

				}else{
					echo "Ha ocurrido un error";
				}
				closedir($dir);

			}
		}
		include_once("crearnegocio.php");
	}
	public static function editar(){
		if ($_POST) {
			$id=$_POST['id'];		
			$nit=$_POST['nit'];
			$nombre=$_POST['nombre'];
			$direccion = $_POST['direccion'];
			$telefono = $_POST['telefono'];
			$correo=$_POST['correo'];
			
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
						$negocio=Negocio::editar($nit,$nombre,$direccion,$telefono,$correo,$ruta.$tipoDocumento,$id);
						header("Location:./../../Vista/Desarrollador/inicio.php?controlador=negocio&accion=inicio&dive=l3");
					
						
					
					
					

				}else{
					echo "Ha ocurrido un error";
				}
				closedir($dir);

			}
		}
	
	include_once("empresa.php");
}
public static function eliminar(){
	if ($_POST) {
		$id=$_POST['id'];
		$usuario=Usuario::eliminarNegocio($id);		
		$negocio=Negocio::eliminar($id);
		if ($negocio) {
			header("Location:./../../Vista/Desarrollador/inicio.php?controlador=negocio&accion=inicio&dive=l3");
		}else{
			header("Location:./../../Vista/Desarrollador/inicio.php?controlador=negocio&accion=inicio&dive=l3");
		}
	}
	include_once("empresa.php");
}
}

?>