<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Gastos.php");
include_once("../../Modelo/Usuario.php");
include_once("../../Modelo/Entrada.php");
BD::crearInstancia();


if (isset($_POST['venta'])) {
	$fechainicio=$_POST['fecha1'];
	$fechafin=$_POST['fechafin'];
	$html="";
	$venta=Entrada::buscarFechas($fechainicio,$fechafin);
	if (!empty($venta)) {
		$suma=0;
		$multas=0;
		$html .= "<table id='tablaId' class='table'><thead class='table-primary'><tr style='border:1px solid#000'><th>FECHA</th><th>PLACA</th><th>TARIFA</th><th>MODO PAGO</th><th>MULTA</th><th>VALOR</th><th>USUARIO</th><th>TOTAL</th></tr></thead><tbody>";
		foreach ($venta as $key => $value) {
			if ($value['modopago']==2) {

			}else{
				$suma+=$value['total']+$value['multa'];
				$total=$value['total']+$value['multa'];
				$html .= "<tr style='border:1px solid#000' class='table-danger'><td data-titulo='FECHA:'>".$value['fechaInicio']."</td><td data-titulo='PLACA:'>".$value['placa']."</td><td data-titulo='TARIFA:'>".$value['nombreTarifa']."</td><td data-titulo='MODO PAGO:'>".$value['nombrePago']."</td><td data-titulo='MULTA:'>".number_format($value['multa'])."</td><td data-titulo='VALOR:'>".number_format($value['total'])."</td><td data-titulo='USUARIO:'>".$value['nombreUsuario']."</td><td data-titulo='TOTAL:'>".number_format($total)."</td></tr>";
			}

		}

		$html .= "<tr style='border:1px solid#000' class='table-dark'><td></td><td></td><td></td><td></td><td></td><td></td><td>TOTAL:</td><td>".number_format($suma)."</td></tr>";
		


		$html .= "</tbody>";
	}else{

		$html .= "<table id='tablaId' class='table'><thead class='table-primary'><tr style='border:1px solid#000'><th>FECHA</th><th>PLACA</th><th>TARIFA</th><th>MODO PAGO</th><th>MULTA</th><th>VALOR</th><th>USUARIO</th><th>TOTAL</th></tr></thead><tbody>";

		$html .= "<tr style='border:1px solid#000' class='table-danger'><td></td><td></td><td></td><td></td><td></td><td>NO EXISTEN VENTAS</td><td></td><td></td></tr>";

		$html .= "</tbody>";
	}


	print_r($html);
}
if (isset($_POST['gasto'])) {
	$fechainicio=$_POST['fecha1'];
	$fechafin=$_POST['fechafin'];
	$gasto=Gastos::consultarFechas($fechainicio,$fechafin);
	
	$html="";
	//print_r($gasto);
	if (!empty($gasto)) {
		$sumG=0;
		$html .= "<table id='tablaId' class='table'><thead class='table-primary'><tr style='border:1px solid#000'><th>FRCHA</th><th>NOMBRE</th><th>VALOR</th><th>USUARIO</th></tr></thead><tbody>";
		foreach ($gasto as $key => $value) {
			$sumG+=$value['valor'];
			$html .= "<tr style='border:1px solid#000' class='table-danger'><td data-titulo='FECHA:'>".$value['fecha']."</td><td data-titulo='NOMBRE:'>".$value['nombre']."</td><td data-titulo='VALOR:'>".number_format($value['valor'])."</td>
			<td data-titulo='NOMBRE:'>".$value['nombreUsuario']."</td></tr>";
		}
		$html .= "<tr style='border:1px solid#000' class='table-dark'><td></td><td>TOTAL:</td><td data-titulo='TOTAL:'>".number_format($sumG)."</td><td></td></tr>";
		

		
		$html .= "</tbody>";
		
		
	}else{
		$html .= "<table id='tablaId' class='table'><thead class='table-primary'><tr style='border:1px solid#000'><th>FRCHA</th><th>NOMBRE</th><th>VALOR</th><th>USUARIO</th></tr></thead><tbody>";
		$html .= "<tr style='border:1px solid#000' class='table-danger'><td data-titulo='FECHA:'>".$fechainicio."</td><td data-titulo='NOMBRE:'></td><td data-titulo='VALOR:'>NO EXISTEN GASTOS</td><td></td></tr>";	
		
		$html .= "</tbody>";
	}
	print_r($html);
}
if (isset($_POST['utilidad'])) {

	$fechainicio=$_POST['fecha1'];
	$fechafin=$_POST['fechafin'];
	$usuario=$_POST['usuario'];
	$html="";
	if ($usuario==0) {
		$sumV=0;
		$sumA=0;
		$sumG=0;
		$sumT=0;

		$gasto=Gastos::consultarFechas($fechainicio,$fechafin);
		$venta=Entrada::buscarFechas($fechainicio,$fechafin);
		foreach ($gasto as $key => $value) {
			$sumG+=$value['valor'];
		}
		foreach ($venta as $key => $value) {
			
			if ($value['modopago']==2) {
				
			}else{
				$sumA+=$value['multa'];
				$sumV+=$value['total'];
				
			}
			
			
			
		}
		$sumT+=$sumA+$sumV;
		$total=$sumT-$sumG;
		
		$html .= "<table id='tablaId' class='table'><thead class='table-primary'><tr style='border:1px solid#000'><th>FRCHA INICIO</th><th>FECHA FINAL</th><th>VENTAS</th><th>MULTAS</th><th>GASTOS</th><th>TOTAL INGRESOS</th><th>USUARIO</th></tr></thead><tbody>";

		$html .= "<input type='hidden'  id='fecha1' value='".$fechainicio."'><input type='hidden' id='fecha2' value='".$fechafin."'><input type='hidden' id='usuario' value='".$usuario."'><tr style='border:1px solid#000' class='table-danger'><td data-titulo='FECHA INICIO:'>".$fechainicio."</td><td data-titulo='FECHA FINAL:'>".$fechafin."</td><td data-titulo='VENTAS:'>".number_format($sumV)."</td><td data-titulo='MULTAS:'>".number_format($sumA)."</td><td data-titulo='GASTOS:'>".number_format($sumG)."</td><td style='background:#C5D6FA' data-titulo='TOTAL INGRESOS:'>".number_format($sumT)."</td><td data-titulo='USUARIO:'>TODOS</td></tr>";
		$html.="<tr class='table-primary'><td></td><td>Ganancia :  </td><td>$ ".number_format($total)."</td><td></td><td></td><td></td><td><input type='submit' class='btn btn-primary' value='Exportar Excel' onclick='exportarExcel()'></td></tr>";	

		$html .= "</tbody>";
		
	}else{
		$sumV=0;
		$sumA=0;
		$sumG=0;
		$usuarioId=Usuario::buscarId($usuario);
		$gasto=Gastos::buscarUsuarioFechas($usuario,$fechainicio,$fechafin);
		$venta=Entrada::buscarUsuarioFechas($usuario,$fechainicio,$fechafin);
		
		foreach ($gasto as $key => $value) {
			$sumG+=$value['valor'];
		}
		foreach ($venta as $key => $value) {
			if ($value['modopago']==2) {
				
			}else{
				$sumA+=$value['multa'];
				$sumV+=$value['total'];
				
			}
			
		}
		$sumT=$sumA+$sumV;
		$total=$sumT-$sumG;
		$html .= "<table id='tablaId' class='table'><thead class='table-primary'><tr style='border:1px solid#000'><th>FRCHA INICIO</th><th>FECHA FINAL</th><th>VENTAS</th><th>MULTAS</th><th>GASTOS</th><th>TOTAL INGRESOS</th><th>USUARIO</th></tr></thead><tbody>";

		$html .= "<input type='hidden'  id='fecha1' value='".$fechainicio."'><input type='hidden' id='fecha2' value='".$fechafin."'><input type='hidden' id='usuario' value='".$usuario."'><tr style='border:1px solid#000' class='table-danger'><td data-titulo='FECHA INICIO:'>".$fechainicio."</td><td data-titulo='FECHA FINAL:'>".$fechafin."</td><td data-titulo='VENTAS:'>".number_format($sumV)."</td><td data-titulo='MULTAS:'>".number_format($sumA)."</td><td data-titulo='GASTOS:'>".number_format($sumG)."</td><td style='background:#C5D6FA' data-titulo='TOTAL:'>".number_format($sumT)."</td><td data-titulo='USUARIO:'>".$usuarioId->nombre."</td></tr>";
		$html.="<tr class='table-primary'><td></td><td>GANACIA:</td><td>$ ".number_format($total)."</td><td></td><td></td><td></td><td><input type='submit' class='btn btn-primary' value='Exportar Excel' onclick='exportarExcel()'></td></tr>";	



		$html .= "</tbody>";
	}

	//print_r($gasto);
	
	/*$json = json_encode($fechainicio,JSON_UNESCAPED_UNICODE);
	echo $json;*/
	print_r($html);

}
?>