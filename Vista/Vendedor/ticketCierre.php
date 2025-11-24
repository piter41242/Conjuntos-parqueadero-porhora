s<?php 
include_once('../../Controlador/ticket/autoload.php');
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Entrada.php");
include_once("../../Modelo/Gastos.php");
include_once("../../Modelo/Impresora.php");
session_start();
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

$cantidadEfectivo = $_POST['cantidadEfectivo'];
$cantidadCredito = $_POST['cantidadCredito'];
$cantidadNequi = $_POST['cantidadNequi'];
$cantidadDaviplata = $_POST['cantidadDaviplata'];
$cantidadPse = $_POST['cantidadPse'];
$cantidadMercado = $_POST['cantidadMercado'];
$cantidadCheque = $_POST['cantidadCheque'];
$cantidadTargeta = $_POST['cantidadTargeta'];
$cantidadGasto = $_POST['cantidadGasto'];
$valorEfectivo = $_POST['valorEfectivo'];
$valorCredito = $_POST['valorCredito'];
$valorNequi = $_POST['valorNequi'];
$valorDaviplata = $_POST['valorDaviplata'];
$valorPse = $_POST['valorPse'];
$valorMercado = $_POST['valorMercado'];
$valorCheque = $_POST['valorCheque'];
$valorTargeta = $_POST['valorTargeta'];
$valorGasto = $_POST['valorGasto'];
$sumVenta=0;
$sumGasto=0;
$sumAbono=0;

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Bogota'));
$fechaActual = $Object->format("Y-m-d");
$venta=Entrada::buscarUsuarioFecha($_SESSION['usuario']['idUsuario'],$fechaActual);
$gasto=Gastos::buscarUsuarioFech($_SESSION['usuario']['idUsuario'],$fechaActual);

$total=0;
/*if ($cantidadGasto>0) {
	foreach ($abonosDia as $key => $value) {
		$sumAbono+=$value['abono'];
	}
}*/

foreach ($venta as $key => $value) {
	if ($value['modopago']==2) {

		
	}else{
		$sumVenta+=$value['total']+$value['multa'];
	}

}


if ($cantidadGasto>0) {
	
		$sumGasto+=$valorGasto;
	
}


//(($valorEfectivo+$valorNequi+$valorDaviplata+$valorPse+$valorMercado+$valorCheque+$valorTargeta))-$sumGasto;

$nombre_impresora = Impresora::nombre(); 


$connector = new WindowsPrintConnector($nombre_impresora);
$printer = new Printer($connector);


$printer->setJustification(Printer::JUSTIFY_CENTER);

$printer->text("============================" . "\n");
$printer->text("Fecha: ".$fechaActual. "\n\n");
$printer->text("Usuario: ".$_SESSION['usuario']['nombre']. "\n\n");
$printer->text("============================" . "\n\n");
$printer->setJustification(Printer::JUSTIFY_LEFT);

if ($cantidadEfectivo>0) {
	$printer->text("EFECTIVO Cantidad = " .$cantidadEfectivo. "\n");
	$printer->text("EFECTIVO Valor = " .$valorEfectivo. "\n");
	print_r("Efectivo= ".$valorEfectivo);
	foreach ($venta as $key => $value) {
		if ($value['modopago']==1) {
			if ($value['multa']>0 || $value['multa']!=null ) {
				$total+=$value['total']+$value['multa'];
			}else{
				$total+=$value['total'];
			}
			
		}
	}
	
	
}

if($cantidadNequi>0){
	$printer->text("NEQUI Cantidad = " .$cantidadNequi. "\n");
	$printer->text("NEQUI Valor = " .$valorNequi. "\n");
	//print_r("Nequi= ".$valorNequi);
	foreach ($venta as $key => $value) {
		if ($value['modopago']==3) {
			if ($value['multa']>0 || $value['multa']!=null ) {
				$total+=$value['total']+$value['multa'];
			}else{
				$total+=$value['total'];
			}
		}
	}
	
}
if($cantidadDaviplata>0){
	$printer->text("Daviplata Cantidad = " .$cantidadDaviplata. "\n");
	$printer->text("Daviplata Valor = " .$valorDaviplata. "\n");
	//print_r("Daviplata= ".$valorDaviplata);
	foreach ($venta as $key => $value) {
		if ($value['modopago']==4) {
			if ($value['multa']>0 || $value['multa']!=null ) {
				$total+=$value['total']+$value['multa'];
			}else{
				$total+=$value['total'];
			}
		}
	}
	
}
if($cantidadPse>0){
	$printer->text("PSE Cantidad = " .$cantidadPse. "\n");
	$printer->text("PSE Valor = " .$valorPse. "\n");
	//print_r("Pse= ".$valorPse);
	foreach ($venta as $key => $value) {
		if ($value['modopago']==5) {
			if ($value['multa']>0 || $value['multa']!=null ) {
				$total+=$value['total']+$value['multa'];
			}else{
				$total+=$value['total'];
			}
		}
	}
	
}
if ($cantidadMercado>0){
	$printer->text("MERCADO PAGO Cantidad = " .$cantidadMercado. "\n");
	$printer->text("MERCADO PAGO Valor = " .$valorMercado. "\n");
	//print_r("Valor Mercado= ".$valorMercado);
	foreach ($venta as $key => $value) {
		if ($value['modopago']==6) {
			if ($value['multa']>0 || $value['multa']!=null ) {
				$total+=$value['total']+$value['multa'];
			}else{
				$total+=$value['total'];
			}
		}
	}
}
if($cantidadCheque>0){
	$printer->text("CHEQUE Cantidad = " .$cantidadCheque. "\n");
	$printer->text("CHEQUE Valor = " .$valorCheque. "\n");
	//print_r("Cheque= ".$valorCheque);
	foreach ($venta as $key => $value) {
		if ($value['modopago']==7) {
			if ($value['multa']>0 || $value['multa']!=null ) {
				$total+=$value['total']+$value['multa'];
			}else{
				$total+=$value['total'];
			}
		}
	}
}
if($cantidadTargeta>0){
	$printer->text("TARJETA Cantidad = " .$cantidadTargeta. "\n");
	$printer->text("TARJETA Valor = " .$valorTargeta. "\n");
	//print_r("Tarjeta= ".$valorTargeta);
	foreach ($venta as $key => $value) {
		if ($value['modopago']==8) {
			if ($value['multa']>0 || $value['multa']!=null ) {
				$total+=$value['total']+$value['multa'];
			}else{
				$total+=$value['total'];
			}
		}
	}
}
if($cantidadGasto>0){
	$printer->text("GASTO Cantidad = " .$cantidadGasto. "\n");
	$printer->text("GASTO Valor = " .$valorGasto. "\n");
	//print_r("Gasto= ".$valorGasto);
	foreach ($gasto as $key => $value) {
		$sumGasto+=$value['valor'];
	}
}
$totalIngreso=$sumVenta-$gasto;
//print_r("TOTAL = ".$totalIngreso);

$printer->text("============================" . "\n\n");


$printer->text("           VENTAS: $ " .number_format($sumVenta). "\n");
$printer->text("           GASTOS: $ " .number_format($gasto). "\n");
$printer->text("           =================" . "\n\n");
$printer->text("           TOTAL: $ " .number_format($totalIngreso). "\n");
$printer->text("           =================" . "\n\n");
//print_r("ABONOS=".$sumAbono);
//print_r("VENTAS=".$sumVenta);
$printer->feed(6);


$printer->cut();


$printer->pulse();


$printer->close();



//$json = json_encode($totalIngreso,JSON_UNESCAPED_UNICODE);
?>