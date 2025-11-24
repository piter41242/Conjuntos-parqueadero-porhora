<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Usuario.php");
include_once("../../Modelo/Tarifa.php");
include_once("../../Modelo/Tipovehiculo.php");
include_once("../../Modelo/Entrada.php");
include_once("../../Modelo/Detalleentrada.php");
session_start();
if (isset($_POST['sede'])) {                          

	$sede=Sede::buscarNegocio($_SESSION['login']['sede']);
	$html="";
	if (!$sede) {
		$html .= '<tr class="table-danger">';
		$html .= '<td data-titulo="ID:">NO HAY SEDES </td>';
		$html .= '</tr>';
	}else{
		$html .= '<a name="" id="" class=" btn btn-primary" onclick="agregarSede()" role="button">+ ADD</a>
		<table class="table" ><thead class="table-primary">
		<tr>
		<th>ID</th>
		<th>NOMBRE</th>
		<th>DIRECCION</th>
		<th>TELEFONO</th>
		<th>LOGO</th>
		<th>NEGOCIO</th>
		<th></th>
		</tr>
		</thead>
		<tbody>';
		foreach ($sede as  $value) {

			
			$html .='<tr class="table-danger">
			<td data-titulo="Codigo:">'.$value['id'].'</td>
			<td data-titulo="Nombre:">'.$value['nombre'].'</td>
			<td data-titulo="Direccion:">'.$value['direccion'].'</td>
			<td data-titulo="Telefono:">'.$value['telefono'].'</td>
			<td data-titulo="Logo:"><img src="'.$value['logo'].'"width="50" height="50"/></td>
			<td data-titulo="Negocio:">'.$value['nombreNegocio'].'</td>
			

			<td>

			<a class="btn btn-success" onclick="editarSede('.$value['id'].')">Editar</a>

			<a class="btn btn-danger" onclick="eliminarSede('.$value['id'].')" >Eliminar</a>
			
			</td>
			</tr>';

		}
		$html .='</tbody></table>';
	}
	print_r($html);
}
if (isset($_POST['login'])) {
	$sede=Sede::buscarNegocio($_SESSION['login']['sede']);
	$id=$sede[0]['negocio'];
	$login=Login::buscarTodosInner($id);
	$html="";
	if (!$login) {
		$html .= '<tr class="table-danger">';
		$html .= '<td data-titulo="ID:">NO HAY SEDES </td>';
		$html .= '</tr>';
	}else{
		$html .= '<a name="" id="" class=" btn btn-primary" onclick="agregarLogin()" role="button">+ ADD</a>
		<table class="table" ><thead class="table-primary">
		<tr>
		<th>ID</th>
		<th>USUARIO</th>
		<th>SEDE</th>
		<th></th>
		</tr>
		</thead>
		<tbody>';
		foreach ($login as  $value) {

			

			$html .= '<tr class="table-danger">
			<td data-titulo="Codigo:">'.$value['id'].'</td>
			<td data-titulo="Usuario:">'.$value['nombre'].'</td>
			<td data-titulo="Sede:">'.$value['nombreSede'].'</td>
			<td>

			

			<a class="btn btn-danger" onclick="eliminarLogin('.$value['id'].')" >Eliminar</a>
			
			</td>
			</tr>';

		}
		$html .='</tbody></table>';
	}
	print_r($html);
}
if (isset($_POST['buscarusuario'])) {
	$id=$_POST['buscarusuario'];
	$usuario=Usuario::buscarId($id);
	//print_r($usuario);
	if ($usuario) {
		$json = json_encode($usuario,JSON_UNESCAPED_UNICODE);
		echo $json;
	}else{
		echo "NO";
	}
}
if (isset($_POST['buscarsede'])) {
	$id=$_POST['buscarsede'];
	$sede=Sede::buscarId($id);
	if ($sede) {
		$json = json_encode($sede,JSON_UNESCAPED_UNICODE);
		echo $json;
	}else{
		echo "NO";
	}
}
if (isset($_POST['buscarlogin1'])) {
	$id=$_POST['buscarlogin1'];
	
	$login=Login::buscarIdInner($id);
	
	if ($login) {
		$json = json_encode($login,JSON_UNESCAPED_UNICODE);
		echo $json;
	}else{
		echo "NO";
	}
}
if (isset($_POST['parqueadero'])) {
	$sede=Sede::buscarNegocio($_SESSION['usuario']['negocio']);
	$id=$sede[0]['negocio'];
	$parque=Parqueaderos::buscarTodosInner($id);
	$html="";
	if (!$parque) {
		$html .= '<tr class="table-danger">';
		$html .= '<td data-titulo="ID:">NO HAY SEDES </td>';
		$html .= '</tr>';
	}else{
		$html .= '<div class="row"><div class="col-sm-2"><a name="" id="" class=" btn btn-primary" onclick="agregarParqueadero()" role="button">+ ADD</a><div class="col-sm-2"><a ></a></div></div><div class="col-sm-6"><input type="text" style="width:100%" placeholder="Buscar planta o sede" onkeyup="buscarFiltro(value)"/></div><div class="col-sm-2"><input type="submit" style="width:100%" id="btnBusar" value="..."/></div></div>
		<div class="row">
		<table class="table" ><thead class="table-primary">
		<tr>
		<th>ID</th>
		<th>NOMBRE</th>
		<th>PLANTA</th>
		<th>SEDE</th>
		<th>NEGOCIO</th>
		<th></th>
		</tr>
		</thead>
		<tbody>';
		foreach ($parque as  $value) {

			$html .= '<tr class="table-danger">
			<td data-titulo="ID:">'.$value['idParqueadero'].'</td>
			<td data-titulo="NOMBRE:">'.$value['nombreParqueadero'].'</td>
			<td data-titulo="PLANTA:">'.$value['nombrePlanta'].'</td>
			<td data-titulo="SEDE:">'.$value['nombreSede'].'</td>
			<td data-titulo="NEGOCIO:">'.$value['nombreNegocio'].'</td>
			<td>

			

			<a class="btn btn-danger" onclick="eliminarLogin('.$value['idParqueadero'].')" >Eliminar</a>
			
			</td>
			</tr>';

		}
		$html .='</tbody></table></div>';
	}
	print_r($html);
}
if (isset($_POST['tarifa'])) {
	$html="";
	$tarifas=Tarifa::consultarTodosInner();
	$html .='<input type="submit" value="Crear Tarifa" class="btn btn-primary" onclick="menucrearcategoria()"><table class="table" >
	<thead class="table-primary">
	<tr>
	<th>ID</th>
	<th>NOMBRE</th>
	<th>TIPO VEHICULO</th>
	<th>VALOR</th>
	<th>TIPO</th>
	<th>IMAGEN</th>

	<th></th>
	</tr>
	</thead>
	<tbody>';


	foreach ($tarifas as $us) {

		$html .= '<tr class="table-danger">
		<td data-titulo="ID:">'.$us['idTarifa'].'</td>
		<td data-titulo="Nombre:">'.$us['nombre'].'</td>
		<td data-titulo="Tipo Vehiculo:">'.$us['nombreTipo'].'</td>
		<td data-titulo="Valor:">'.$us['valor'].'</td>
		<td data-titulo="Tipo:">'.$us['nombreTipotarifa'].'</td>
		<td data-titulo="Imagen:"><img src="'.$us['imagen'].'" width="50" height="50" alt=""></td>
		<td>
		<a class="btn btn-success" onclick="buscar1('.$us['idTarifa'].'">Editar</a>

		<a class="btn btn-danger" onclick="eliminar('.$us['idTarifa'].')" >Eliminar</a>
		</td>
		</tr>';
	}

	$html.='</tbody>
	</table>';
	print_r($html);
}
if (isset($_POST['editartarifa'])) {
	$id=$_POST['editartarifa'];
	$tarifa=Tarifa::buscaridTarifa($id);
	if ($tarifa) {
		$json = json_encode($tarifa,JSON_UNESCAPED_UNICODE);
		echo $json;
	}else{
		echo "NO";
	}
}
if (isset($_POST['tipovehiculo'])) {
	$html="";
	$tipo=Tipovehiculo::consultarTodos();
	$html .='<input type="submit" value="Crear Tipo vehiculo" class="btn btn-primary" onclick="menucreartipo()"><table class="table" >
	<thead class="table-primary">
	<tr>
	<th>ID</th>
	<th>NOMBRE</th>


	<th></th>
	</tr>
	</thead>
	<tbody>';


	foreach ($tipo as $us) {

		$html .= '<tr class="table-danger">
		<td data-titulo="ID:">'.$us['idTipovehiculo'].'</td>
		<td data-titulo="Nombre:">'.$us['nombre'].'</td>

		<td>
		<a class="btn btn-success" onclick="buscar2('.$us['idTipovehiculo'].')">Editar</a>

		<a class="btn btn-danger" onclick="eliminar2('.$us['idTipovehiculo'].')" >Eliminar</a>
		</td>
		</tr>';
	}

	$html.='</tbody>
	</table>';
	print_r($html);
}
if (isset($_POST['editartipo'])) {
	$id=$_POST['editartipo'];
	$tipo=Tipovehiculo::buscaridTipovehiculo($id);
	if ($tipo) {
		$json = json_encode($tipo,JSON_UNESCAPED_UNICODE);
		echo $json;
	}else{
		echo "NO";
	}
}
if (isset($_POST['filtro'])) {
	$filtro = $_POST['filtro'];
	$html="";
	//$entrada=Entrada::buscarFiltroInner($filtro);
	if ($filtro=="") {
		$entrada=Entrada::buscarTodosInner();
		foreach ($entrada as $key => $us) {
			$html.='<form method="POST">';
			if ($us['tarifa']==7 || $us['tarifa']==8) {
				$total=$us['total']+$us['multa'];
				$html.='<tr class="table-dark">';
				$html.='<td data-titulo="ID:">'.$us['idEntrada'].'</td>';
				$html.='<td data-titulo="FECHA ENTRADA:">'.$us['fechaInicio'].'</td>';
				$html.='<td data-titulo="FECHA SALIDA:">'.$us['fechaFin'] .'</td>';
				$html.='<td data-titulo="PLACA:">'.$us['placa'] .'</td>';
				$html.='<td data-titulo="TARIFA:">'.$us['nombreTarifa'] .'</td>';
				$html.='<td data-titulo="VALOR:">'.
				number_format($us['total']).'</td>';
				$html.='<td data-titulo="MULTA:">'. 
				number_format($us['multa']).'</td>';
				$html.='<td data-titulo="TOTAL:">'. number_format($total) .'</td>';
				$html.='<td data-titulo="USUARIO:">'.
				$us['nombreUsuario'].'</td>';

				$html.='<td><a class="btn btn-danger icon-cross" onclick="eliminar('.$us['idEntrada'].')"></a></td>';

				$html.='</tr>';
			}else{
				if ($us['fechaFin']=='00-00-00 00:00:00' || $us['fechaFin']=='' || $us['fechaFin']==null) {
					$total=$us['total']+$us['multa'];
					$html.='<tr class="table-danger">';
					$html.='<td data-titulo="ID:">'.$us['idEntrada'].'</td>';
					$html.='<td data-titulo="FECHA ENTRADA:">'.$us['fechaInicio'].'</td>';
					$html.='<td data-titulo="FECHA SALIDA:">'.$us['fechaFin'] .'</td>';
					$html.='<td data-titulo="PLACA:">'.$us['placa'] .'</td>';
					$html.='<td data-titulo="TARIFA:">'.$us['nombreTarifa'] .'</td>';
					$html.='<td data-titulo="VALOR:">'.
					number_format($us['total']).'</td>';
					$html.='<td data-titulo="MULTA:">'. 
					number_format($us['multa']).'</td>';
					$html.='<td data-titulo="TOTAL:">'. number_format($total) .'</td>';
					$html.='<td data-titulo="USUARIO:">'.
					$us['nombreUsuario'].'</td>';

					$html.='<td><a class="btn btn-danger icon-cross" onclick="eliminar('.$us['idEntrada'].')"></a></td>';

					$html.='</tr>';
				}else{
					$total=$us['total']+$us['multa'];
					$html.='<tr class="table-info">';
					$html.='<td data-titulo="ID:">'.$us['idEntrada'].'</td>';
					$html.='<td data-titulo="FECHA ENTRADA:">'.$us['fechaInicio'].'</td>';
					$html.='<td data-titulo="FECHA SALIDA:">'.$us['fechaFin'] .'</td>';
					$html.='<td data-titulo="PLACA:">'.$us['placa'] .'</td>';
					$html.='<td data-titulo="TARIFA:">'.$us['nombreTarifa'] .'</td>';
					$html.='<td data-titulo="VALOR:">'.
					number_format($us['total']).'</td>';
					$html.='<td data-titulo="MULTA:">'. 
					number_format($us['multa']).'</td>';
					$html.='<td data-titulo="TOTAL:">'. number_format($total) .'</td>';
					$html.='<td data-titulo="USUARIO:">'.
					$us['nombreUsuario'].'</td>';

					$html.='<td><a class="btn btn-danger icon-cross" onclick="eliminar('.$us['idEntrada'].')"></a></td>';

					$html.='</tr>';
				}
			}
			$html.='</form>';

		}	
	}else{
		$entrada=Entrada::buscarFiltroInner($filtro);
		foreach ($entrada as $key => $us) {
			$html.='<form method="POST">';
			if ($us['tarifa']==7 || $us['tarifa']==8) {
				$total=$us['total']+$us['multa'];
				$html.='<tr class="table-dark">';
				$html.='<td data-titulo="ID:">'.$us['idEntrada'].'</td>';
				$html.='<td data-titulo="FECHA ENTRADA:">'.$us['fechaInicio'].'</td>';
				$html.='<td data-titulo="FECHA SALIDA:">'.$us['fechaFin'] .'</td>';
				$html.='<td data-titulo="PLACA:">'.$us['placa'] .'</td>';
				$html.='<td data-titulo="TARIFA:">'.$us['nombreTarifa'] .'</td>';
				$html.='<td data-titulo="VALOR:">'.
				number_format($us['total']).'</td>';
				$html.='<td data-titulo="MULTA:">'. 
				number_format($us['multa']).'</td>';
				$html.='<td data-titulo="TOTAL:">'. number_format($total) .'</td>';
				$html.='<td data-titulo="USUARIO:">'.
				$us['nombreUsuario'].'</td>';

				$html.='<td><a class="btn btn-danger icon-cross" onclick="eliminar('.$us['idEntrada'].')"></a></td>';

				$html.='</tr>';
			}else{
				if ($us['fechaFin']=='00-00-00 00:00:00' || $us['fechaFin']=='' || $us['fechaFin']==null) {
					$total=$us['total']+$us['multa'];
					$html.='<tr class="table-danger">';
					$html.='<td data-titulo="ID:">'.$us['idEntrada'].'</td>';
					$html.='<td data-titulo="FECHA ENTRADA:">'.$us['fechaInicio'].'</td>';
					$html.='<td data-titulo="FECHA SALIDA:">'.$us['fechaFin'] .'</td>';
					$html.='<td data-titulo="PLACA:">'.$us['placa'] .'</td>';
					$html.='<td data-titulo="TARIFA:">'.$us['nombreTarifa'] .'</td>';
					$html.='<td data-titulo="VALOR:">'.
					number_format($us['total']).'</td>';
					$html.='<td data-titulo="MULTA:">'. 
					number_format($us['multa']).'</td>';
					$html.='<td data-titulo="TOTAL:">'. number_format($total) .'</td>';
					$html.='<td data-titulo="USUARIO:">'.
					$us['nombreUsuario'].'</td>';

					$html.='<td><a class="btn btn-danger icon-cross" onclick="eliminar('.$us['idEntrada'].')"></a></td>';

					$html.='</tr>';
				}else{
					$total=$us['total']+$us['multa'];
					$html.='<tr class="table-info">';
					$html.='<td data-titulo="ID:">'.$us['idEntrada'].'</td>';
					$html.='<td data-titulo="FECHA ENTRADA:">'.$us['fechaInicio'].'</td>';
					$html.='<td data-titulo="FECHA SALIDA:">'.$us['fechaFin'] .'</td>';
					$html.='<td data-titulo="PLACA:">'.$us['placa'] .'</td>';
					$html.='<td data-titulo="TARIFA:">'.$us['nombreTarifa'] .'</td>';
					$html.='<td data-titulo="VALOR:">'.
					number_format($us['total']).'</td>';
					$html.='<td data-titulo="MULTA:">'. 
					number_format($us['multa']).'</td>';
					$html.='<td data-titulo="TOTAL:">'. number_format($total) .'</td>';
					$html.='<td data-titulo="USUARIO:">'.
					$us['nombreUsuario'].'</td>';

					$html.='<td><a class="btn btn-danger icon-cross" onclick="eliminar('.$us['idEntrada'].')"></a></td>';

					$html.='</tr>';
				}
			}
			$html.='</form>';
		}
		
	}
	
	
	print_r($html);
}
if (isset($_POST['eliminarEntrada'])) {
	$id=$_POST['eliminarEntrada'];

}
if (isset($_POST['buscarEntrada'])) {
	$id=$_POST['buscarEntrada'];
	$entrada=Entrada::buscaridEntrada($id);
	$json=json_encode($entrada,JSON_UNESCAPED_UNICODE);
	echo $json;
}
?>