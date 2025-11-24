<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Gastos.php");
session_start();
if (isset($_POST['usuario'])) {
	$html="";
	$usuario=$_POST['usuario'];
	$total=0;
	if ($usuario=="") {
		$gasto=Gastos::consultarTodos();
		foreach ($gasto as $key => $us) {
			$total+=$us['valor'];
			$html.='<tr class="table-danger">
			<td data-titulo="ID:">'.$us['idGasto'].'</td>
			<td data-titulo="FECHA:">'.$us['fecha'].'</td>
			<td data-titulo="NOMBRE:">'.$us['nombre'].'</td>
			<td data-titulo="VALOR:">'.number_format($us['valor']).'</td>
			<td data-titulo="USUARIO:">'.$us['nombreUsuario'].'</td>
			<td>
			<a title="Modificar gasto" class="btn btn-info icon-pencil2" onclick="editar('. $us['idGasto'].')"></a>
			<a title="Eliminar Gasto" class="btn btn-danger icon-cross" onclick="eliminar('. $us['idGasto'].')"></a></td>
			</tr>';
		}
		$html.='<tr class="table-primary"><td></td><td></td><td>TOTAL: $ </td><td>'.number_format($total).'</td><td></td></tr>';
	}else{
		
		
		$gasto=Gastos::buscarUsuarioFechaInnerFiltro($usuario);
		if (!$gasto) {
			$html.='<tr class="table-danger"><td></td><td></td><td>TOTAL: $ </td><td>NO EXISTEN DATOS</td><td></td></tr>';
		}else{
			foreach ($gasto as $key => $us) {
				$total+=$us['valor'];
				$html.='<tr class="table-danger">
				<td data-titulo="ID:">'.$us['idGasto'].'</td>
				<td data-titulo="FECHA:">'.$us['fecha'].'</td>
				<td data-titulo="NOMBRE:">'.$us['nombre'].'</td>
				<td data-titulo="VALOR:">'.number_format($us['valor']).'</td>
				<td data-titulo="USUARIO:">'.$us['nombreUsuario'].'</td>
				<td>
				<a title="Modificar gasto" class="btn btn-info icon-pencil2" onclick="editar('. $us['idGasto'].')"></a>
				<a title="Eliminar Gasto" class="btn btn-danger icon-cross" onclick="eliminar('. $us['idGasto'].')"></a></td>
				</tr>';
			}
			$html.='<tr class="table-primary"><td></td><td></td><td>TOTAL: $ </td><td>'.number_format($total).'</td><td></td></tr>';	
		}
		
	}
	//$html.="<h1>USUARIO".$usuario."</h1>";
	
	
	/*$gastosCLiente=Gastos::buscarUsuarioFechaInnerFiltro($usuario);
	foreach ($gastosCLiente as $key => $value) {
		$html.="".$value['fecha']."";
		$html.="".$value['nombreUsuario']."";
	}
	print_r($gastosCLiente);*/
	print_r($html);
}
if (isset($_POST['buscar'])) {
	$id=$_POST['id'];
	$gasto=Gastos::buscarId($id);
	if (!empty($gasto)) {
		$json = json_encode($gasto,JSON_UNESCAPED_UNICODE);
		echo $json;
	}else{
		echo "NO";
	}
}
?>