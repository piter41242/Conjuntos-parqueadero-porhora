<?php 


include_once("../../Modelo/conexion.php");

include_once("../../Modelo/Gastos.php");
include_once("../../Modelo/Usuario.php");
include_once("../../Modelo/Entrada.php");
require_once("../../Resources/Classes/PHPExcel.php");
BD::crearInstancia();
$output = "";

$fecha1=$_GET['fecha1'];
$fecha2=$_GET['fecha2'];
$usuario=$_GET['usuario'];

$suma=0;
$multas=0;
$ventas=0;
$gastos=0;

$entrada=Entrada::buscarFechas($fecha1,$fecha2);
	//print_r($detalle);
$gastosList=Gastos::consultarFechas($fecha1,$fecha2);
$output = "";

if (empty($entrada)) {
	$output .= "<table border=1 >";
	$output .= "<thead>";
	$output .= "<tr >";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA INI</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA FIN</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>PLACA</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>TARIFA</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>MODO PAGO</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>USUARIO</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>MULTA</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>TOTAL</th>";
	$output .= "</tr>";
	$output .= "</thead>";
	$output .= "<tbody>";
	$output .= "<tr>";
	$output .= "<td></td>";
	$output .= "<td>NO EXISTEN VENTAS</td>";
	$output .= "<td></td>";
	

	$output .= "</tr>";
	$output .= "</tbody>";
	$output .= "</table>";
	
	if (empty($gastosList)){
		

		$output .= "<table border=1 >";
		$output .= "<thead>";
		$output .= "<tr >";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>NOMBRE</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR</th>";

		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>USUARIO</th>";

		$output .= "</tr>";
		$output .= "</thead>";
		$output .= "<tbody>";
		$output .= "<tr>";
		$output .= "<td></td>";
		$output .= "<td>NO EXISTEN GASTOS</td>";
		$output .= "<td></td>";


		$output .= "</tr>";
		$output .= "</tbody>";
		$output .= "</table>";

	}else{
		$output .= "<table border=0 >";
		$output .= "<thead>";
		$output .= "<tr >";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>GASTOS</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";

		$output .= "</tr>";
		$output .= "</thead>";

		$output .= "</table>";
		$output .= "<table border=1 >";
		$output .= "<thead>";
		$output .= "<tr >";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>NOMBRE</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR</th>";

		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>USUARIO</th>";

		$output .= "</tr>";
		$output .= "</thead>";
		$output .= "<tbody>";

		foreach ($gastosList as $key => $value) {

			$output .= "<tr>";
			$output .= "<td>".$value['fecha']."</td>";
			$output .= "<td>".$value['nombre']."</td>";
			$output .= "<td>".$value['valor']."</td>";
			$output .= "<td>".$value['nombreUsuario']."</td>";

			$output .= "</tr>";
			$gastos+=$value['valor'];


		}
		$utilidad=$suma-$gastos;
		$output .= "<tr >";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> VENTAS = $ ".$ventas."</td>";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> MULTAS = $ ".$multas."</td>";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> TOTAL = $ ".$suma."</td>";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> GASTOS = $ ".$gastos."</td>";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> UTILIDAD = $ ".$utilidad."</td>";

		$output .= "</tr>";

		$output .= "</tbody>";
		$output .= "</table>";
	}
	header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");    
	header("Content-Disposition: attachment;filename=Reporte_".$fecha1."_".$fecha2.".xls");
	header("Cache-Control: max-age=0");
}else if (empty($gastosList)){
	

	$output .= "<table border=1 >";
	$output .= "<thead>";
	$output .= "<tr >";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>NOMBRE</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR</th>";

	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>USUARIO</th>";

	$output .= "</tr>";
	$output .= "</thead>";
	$output .= "<tbody>";
	$output .= "<tr>";
	$output .= "<td></td>";
	$output .= "<td>NO EXISTEN GASTOS</td>";
	$output .= "<td></td>";
	

	$output .= "</tr>";
	$output .= "</tbody>";
	$output .= "</table>";
	if (empty($entrada)) {
		$output .= "<table border=1 >";
		$output .= "<thead>";
		$output .= "<tr >";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA INI</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA FIN</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>PLACA</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>TARIFA</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>MODO PAGO</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>USUARIO</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>MULTA</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>TOTAL</th>";
		$output .= "</tr>";
		$output .= "</thead>";
		$output .= "<tbody>";
		$output .= "<tr>";
		$output .= "<td></td>";
		$output .= "<td>NO EXISTEN VENTAS</td>";
		$output .= "<td></td>";


		$output .= "</tr>";
		$output .= "</tbody>";
		$output .= "</table>";
	}else{
		$output .= "<table border=0 >";
		$output .= "<thead>";
		$output .= "<tr >";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>ENTRADAS</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
		$output .= "</tr>";
		$output .= "</thead>";

		$output .= "</table>";

		$output .= "<table border=1 >";
		$output .= "<thead>";
		$output .= "<tr >";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA INI</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA FIN</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>PLACA</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>TARIFA</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>MODO PAGO</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>USUARIO</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>MULTA</th>";
		$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>TOTAL</th>";
		$output .= "</tr>";
		$output .= "</thead>";
		$output .= "<tbody>";

		foreach ($entrada as $key => $value) {
			$total=$value['total']+$value['multa'];
			$output .= "<tr>";
			$output .= "<td>".$value['fechaInicio']."</td>";
			$output .= "<td>".$value['fechaFin']."</td>";
			$output .= "<td>".$value['placa']."</td>";
			$output .= "<td>".$value['nombreTarifa']."</td>";
			$output .= "<td>".$value['nombrePago']."</td>";
			$output .= "<td>".$value['nombreUsuario']."</td>";
			$output .= "<td>".$value['total']."</td>";
			$output .= "<td>".$value['multa']."</td>";
			$output .= "<td>".$total."</td>";

			$output .= "</tr>";
			$suma+=$total;
			$multas+=$value['multa'];
			$ventas+=$value['total'];

		}
		$utilidad=$suma-$gastos;
		$output .= "<tr >";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> VENTAS = $ ".$ventas."</td>";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> MULTAS = $ ".$multas."</td>";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> TOTAL = $ ".$suma."</td>";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> GASTOS = $ ".$gastos."</td>";
		$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> UTILIDAD = $ ".$utilidad."</td>";

		$output .= "</tr>";

		$output .= "</tbody>";
		$output .= "</table>";
		
	}
	header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");    
	header("Content-Disposition: attachment;filename=Reporte_".$fecha1."_".$fecha2.".xls");
	header("Cache-Control: max-age=0");
}else{
	$output .= "<table border=0 >";
	$output .= "<thead>";
	$output .= "<tr >";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>ENTRADAS</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "</tr>";
	$output .= "</thead>";
	
	$output .= "</table>";

	$output .= "<table border=1 >";
	$output .= "<thead>";
	$output .= "<tr >";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA INI</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA FIN</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>PLACA</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>TARIFA</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>MODO PAGO</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>USUARIO</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>MULTA</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>TOTAL</th>";
	$output .= "</tr>";
	$output .= "</thead>";
	$output .= "<tbody>";

	foreach ($entrada as $key => $value) {
		$total=$value['total']+$value['multa'];
		$output .= "<tr>";
		$output .= "<td>".$value['fechaInicio']."</td>";
		$output .= "<td>".$value['fechaFin']."</td>";
		$output .= "<td>".$value['placa']."</td>";
		$output .= "<td>".$value['nombreTarifa']."</td>";
		$output .= "<td>".$value['nombrePago']."</td>";
		$output .= "<td>".$value['nombreUsuario']."</td>";
		$output .= "<td>".$value['total']."</td>";
		$output .= "<td>".$value['multa']."</td>";
		$output .= "<td>".$total."</td>";

		$output .= "</tr>";
		$suma+=$total;
		$multas+=$value['multa'];
		$ventas+=$value['total'];

	}



	$output .= "</tbody>";
	$output .= "</table>";
	$output .= "<table border=0 >";
	$output .= "<thead>";
	$output .= "<tr >";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>GASTOS</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'></th>";
	
	$output .= "</tr>";
	$output .= "</thead>";
	
	$output .= "</table>";
	$output .= "<table border=1 >";
	$output .= "<thead>";
	$output .= "<tr >";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>FECHA</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>NOMBRE</th>";
	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR</th>";

	$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>USUARIO</th>";

	$output .= "</tr>";
	$output .= "</thead>";
	$output .= "<tbody>";

	foreach ($gastosList as $key => $value) {

		$output .= "<tr>";
		$output .= "<td>".$value['fecha']."</td>";
		$output .= "<td>".$value['nombre']."</td>";
		$output .= "<td>".$value['valor']."</td>";
		$output .= "<td>".$value['nombreUsuario']."</td>";

		$output .= "</tr>";
		$gastos+=$value['valor'];


	}
	$utilidad=$suma-$gastos;
	$output .= "<tr >";
	$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> VENTAS = $ ".$ventas."</td>";
	$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> MULTAS = $ ".$multas."</td>";
	$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> TOTAL = $ ".$suma."</td>";
	$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> GASTOS = $ ".$gastos."</td>";
	$output .= "<td style='background-color:#002;color:#fff;font-size:20px;width:auto;'> UTILIDAD = $ ".$utilidad."</td>";

	$output .= "</tr>";

	$output .= "</tbody>";
	$output .= "</table>";
	header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");    
	header("Content-Disposition: attachment;filename=Reporte_".$fecha1."_".$fecha2.".xls");
	header("Cache-Control: max-age=0");
}

echo $output;





?>