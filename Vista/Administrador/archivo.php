<?php 
include_once("../../Modelo/Categoria.php");
include_once("../../Modelo/Producto.php"); 
include_once("../../Modelo/conexion.php");
session_start();
BD::crearInstancia();
//print_r("<script>alert('Hola');</script>");

//$correo = $_GET['correo'];
/*$archivo = $_POST['archivo'];
$archivo1 = $_POST['archivo1'];
$archivo2 = $_POST['archivo2'];*/

	//echo "<script>alert('No hay datos0');</script>";
if ($_REQUEST) {
	$nombre = $_POST['nombre'];
	$codigo = $_POST['codigo'];
	$valorCompra = $_POST['valorCompra'];
	$valorVenta = $_POST['valorVenta'];
	$cantidad = $_POST['cantidad'];
	$stok = $_POST['stok'];
	$idCategoria=$_POST['categoria'];
	$categoria=Categoria::consultarId($idCategoria);
	$contador1 = 0;
	

	
	foreach ($_FILES['archivo']['tmp_name'] as $key => $tmp_name) {
			//nombre del archivo

		$filename = $_FILES['archivo']['name'][$key];
			//ruta del archivo
		$temporal = $_FILES['archivo']['tmp_name'][$key];
		$contador1++;
		$directorio = "../../archivos/".$categoria->nombre."/";
		if (!file_exists($directorio)) {
			mkdir($directorio,0777);
		}
		$dir = opendir($directorio);
		$ruta = $directorio.$nombre'.';
		$tipoDocumento = pathinfo($filename, PATHINFO_EXTENSION);


		if (move_uploaded_file($temporal, $ruta.$tipoDocumento)) {
			$sql_datos= Producto::crear($codigo,$nombre,$valorCompra,$valorVenta,$cantidad,$stok,$ruta,$categoria->idCategoria);

		}else{
			echo "Ha ocurrido un error";
		}
		closedir($dir);

	}



	
					
				


				$datopersonal=Datospersonales::buscarIdUsuario($usuario->idUsuario);

				if ($datopersonal) {
					$habitacionCodigo=Habitacion::buscarCodigo($codigo);
					if ($habitacionCodigo) {

						$modificarHabitacion = Habitacion::modificar($habitacionCodigo->idHabitacion,$habitacionCodigo->nombre,$habitacionCodigo->casa,$datopersonal->idDatosPersonales,1,$habitacionCodigo->codigo);

						header("Location:./inicio.php?controlador=datospersonales&accion=exitoderegistro&dive=l5");
					} 
				}
			}else{
				echo "<div class='row'>
				<div class='col-sm-4'></div>
				<div class='col-sm-4'>
				<div class='alert alert-danger' role='alert'>
				Las referencias Laborales deben ser 2!
				</div>
				</div>
				<div class='col-sm-4'></div>
				</div>";
			}
		}else{
			echo "<div class='row'>
			<div class='col-sm-4'></div>
			<div class='col-sm-4'>
			<div class='alert alert-danger' role='alert'>
			Las referencias personales deben ser 2!
			</div>
			</div>
			<div class='col-sm-4'></div>
			</div>";
		}
	}else{
		echo "<div class='row'>
		<div class='col-sm-4'></div>
		<div class='col-sm-4'>
		<div class='alert alert-danger' role='alert'>
		El documento solo puede ser uno!
		</div>
		</div>
		<div class='col-sm-4'></div>
		</div>";
	}

}else{
	header("Location:./inicio.php?controlador=datospersonales&accion=errorderegistro&dive=l5");
}
}




?>