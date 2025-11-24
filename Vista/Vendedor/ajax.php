<?php 
include_once('../../Controlador/ticket/autoload.php');

include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Cliente.php");
include_once("../../Modelo/Entrada.php");
include_once("../../Modelo/Tarifa.php");
include_once("../../Modelo/Vehiculo.php");
include_once("../../Modelo/Impresora.php");
include_once("../../Modelo/Negocio.php");
include_once("../../Modelo/Modopago.php");
include_once("../../Modelo/Gastos.php");
include_once("../../Modelo/Politicas.php");
include_once("../../Modelo/Detalleentrada.php");
include_once("../../Controlador/Barcode/phpqrcode/qrlib.php");

session_start();

use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
//use Picqer\Barcode\BarcodeGeneratorPNG;
$politica ="";
if (isset($_POST['otros'])) {
	$id=$_POST['id'];
	$placa=$_POST['placa'];
	$nombre_impresora=Impresora::nombre();

	$politica=Politicas::nombre();



	$vehiculoId=Vehiculo::buscarPlacaCliente($placa,1);
	if (empty($vehiculoId)) {
		$vehiculo=Vehiculo::crear($placa,"","",1);
		$vehiculoId2=Vehiculo::buscarPlacaCliente($placa,1);
		Entrada::crear($vehiculoId2['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
		$ultimo=Entrada::ultimo($vehiculoId2['idVehiculo']);
		$entrada=Entrada::buscarId($ultimo['id']);

		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);

		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");
		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$entrada[0]['placa']."\n");
		$printer->setTextSize(1,1);
		
		$printer->text("CODIGO INGRESO = ".$entrada[0]['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$entrada[0]['fechaInicio'] . "\n\n");
		$printer->text("TIPO: ".$entrada[0]['nombreTarifa'] . "\n\n");
		$printer->text("VALOR: ".$entrada[0]['valor'] . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		$printer->text("" .$politica. "\n");
		$idBarras=$entrada[0]['idEntrada'];
	
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);
	
		

		/*$dir = "../../Controlador/Barcode/temp/";

		if (!file_exists($dir)) {
			mkdir($dir);		
		}
		$filename = $dir."test.png";
	//tamaño
		$tamanio = 10;
	// tipo bajo L, mediano M, alto Q, maximo H 
		$level = 'M';
	//gruesor o pading
		$frameSize = 3;

		QRcode::png($idBarras, $filename, $level, $tamanio, $frameSize);
		//hasta aqui QR
		try{
			$qrpng = EscposImage::load($filename, false);
			$printer->bitImage($qrpng);
		}catch(Exception $e){}*/
		$printer->feed(6);


		$printer->cut();


		$printer->pulse();


		$printer->close();
	}
}
if (isset($_POST['mes12'])) {
	$id=$_POST['id'];
	$placa=$_POST['placa'];
	$nombre_impresora=Impresora::nombre();

	$vehiculoId=Vehiculo::buscarPlaca($placa);
	$tarifa=Tarifa::buscartipoTarifa($id);
	
	if (empty($vehiculoId)) {
		print_r("NO");
	}else{

		$entrada=Entrada::buscarvehiculoTarifa($id,$vehiculoId['placa']);
		
		if (!empty($entrada)) {
			$maximo=max($entrada);
			date_default_timezone_set('America/Bogota');
			$Object = new DateTime();
			$anio=$Object->format("Y");
			$mes=$Object->format("m");
			$dia=$Object->format("d");
			$hora = $Object->format("H");
			$minuto = $Object->format("i");
			$segundo = $Object->format("s");
			$fechaActual=$Object->format("Y-m-d H:i:s");
			$Object1 = new DateTime($maximo['fechaFin']);
			$anioF=$Object1->format("Y");
			$mesF=$Object1->format("m");
			$diaF=$Object1->format("d");
			$horaF = $Object1->format("H");
			$minutoF = $Object1->format("i");
			$segundoF = $Object1->format("s");

			if ($mes==$mesF&&$dia>$diaF) {
				
				$detalle=Detalleentrada::buscarEntradaUltimo($entrada[0]['idEntrada']);
				$detalleId=Detalleentrada::buscarId($detalle);


				if ($detalleId['fechaSalida']=="" || $detalleId['fechaSalida']==null) {
					print_r("SIN");
				}else{

					if ($mesF=='12') {
						$mesF1=1;
						$anioF1=$anio+1;
						$fechaFinal=$anioF1.'-'.$mesF1.'-'.$dia.' '.$hora.':'.$minuto.':'.$segundo;
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else{
						$mesF1=$mesF+1;
						$fechaFinal=$anioF.'-'.$mesF1.'-'.$dia.' '.$hora.':'.$minuto.':'.$segundo;
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}


				}
			}else if($mes>$mesF){
				
				$detalle=Detalleentrada::buscarEntradaUltimo($entrada[0]['idEntrada']);
				$detalleId=Detalleentrada::buscarId($detalle);
				if ($detalleId['fechaSalida']=="" || $detalleId['fechaSalida']==null) {
					print_r("SIN");
				}else{
					if ($mesF=='12') {
						$mesF1=1;
						$anioF1=$anio+1;
						$fechaFinal=$anioF1.'-'.$mesF1.'-'.$dia.' '.$hora.':'.$minuto.':'.$segundo;
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else{
						$mesF1=$mesF+1;
						$fechaFinal=$anioF.'-'.$mesF1.'-'.$dia.' '.$hora.':'.$minuto.':'.$segundo;
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}


				}
			}else{
				
				$detalle=Detalleentrada::buscarEntradaUltimo($entrada[0]['idEntrada']);
				$detalleId=Detalleentrada::buscarId($detalle);
				if ($detalleId['fechaSalida']=="" || $detalleId['fechaSalida']==null) {
					print_r("SIN");
				}else{
					$detalleId2=Detalleentrada::crear($entrada[0]['idEntrada'],1);

					$nombre_impresora=Impresora::nombre();

					

					
					$connector = new WindowsPrintConnector($nombre_impresora);
					$printer = new Printer($connector);


					$printer->setJustification(Printer::JUSTIFY_CENTER);

					$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
					try{
						$logo = EscposImage::load($logotipo->logo, false);
						$printer->bitImage($logo);
					}catch(Exception $e){}

					$printer->text($logotipo->nombre . "\n");
					$printer->text("DIR.".$logotipo->direccion . "\n");
					$printer->text("TEL.".$logotipo->telefono . "\n");
					$printer->text("NIT.".$logotipo->nit . "\n");
					$printer->text("============================" . "\n");
					$printer->text("PLACA.".$maximo['placa']. "\n");
					$fecha=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");
					$printer->text("FECHA INGRESO: ".$fecha . "\n\n");
					$printer->text("TIPO: ".$maximo['nombreTarifa'] . "\n\n");
					$printer->text("VALOR: ESTA AL DIA\n\n");
					$printer->text("============================" . "\n");

					$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
					$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
					$printer->text("" .$politica. "\n");

					$printer->barcode($maximo['idEntrada'],Printer::BARCODE_CODE39);

					$printer->feed(6);


					$printer->cut();


					$printer->pulse();


					$printer->close();

				}
			}
		}else{
			date_default_timezone_set('America/Bogota');
			$Object = new DateTime();
			$anio=$Object->format("Y");
			$mes=$Object->format("m");
			$dia=$Object->format("d");
			$hora = $Object->format("H");
			$minuto = $Object->format("i");
			$segundo = $Object->format("s");
			
			if ($mes=='12') {
				$anioF=$anio+1;
				$mesF=1;
				
				$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
				$fechaFinal=$anioF."-".$mesF."-".$dia." 23:59:59";
				crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
			}else if($mes=='01'){
				$anioBisiesto=$anio%4;
				if ($anioBisiesto==0) {
					$mesF=$mes+1;
					if ($dia>=29) {
						$diaF=29;

						$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
						$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else{
						$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
						$fechaFinal=$anio."-".$mesF."-".$dia." 23:59:59";
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}
				}else{
					$mesF=$mes+1;
					if ($dia>=28) {
						$diaF=28;

						$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
						$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else{
						$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
						$fechaFinal=$anio."-".$mesF."-".$dia." 23:59:59";
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}
				}
			}else if($mes=='03'){
				
				$mesF=$mes+1;
				if ($dia==31) {
					$diaF=30;

					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$dia." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}
				
			}else if($mes=='05'){
				
				$mesF=$mes+1;
				if ($dia==31) {
					$diaF=30;

					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$dia." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}
				
			}else if($mes=='08'){
				
				$mesF=$mes+1;
				if ($dia==31) {
					$diaF=30;

					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$dia." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}
				
			}else if($mes=='10'){
				
				$mesF=$mes+1;
				if ($dia==31) {
					$diaF=30;

					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$dia." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}
				
			}else{
				$mesF=$mes+1;
				$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
				$fechaFinal=$anio."-".$mesF."-".$dia." 23:59:59";
				crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
			}
		}
		
	}	
}
if (isset($_POST['mes24'])) {
	$id=$_POST['id'];
	$placa=$_POST['placa'];
	$nombre_impresora=Impresora::nombre();

	$vehiculoId=Vehiculo::buscarPlaca($placa);
	$tarifa=Tarifa::buscartipoTarifa($id);
	//print_r($tarifa[0]['valor']);
	if (empty($vehiculoId)) {
		print_r("NO");
	}else{

		$entrada=Entrada::buscarvehiculoTarifa($id,$vehiculoId['placa']);
		
		if (!empty($entrada)) {
			$maximo=max($entrada);
			date_default_timezone_set('America/Bogota');
			$Object = new DateTime();
			$anio=$Object->format("Y");
			$mes=$Object->format("m");
			$dia=$Object->format("d");
			$hora = $Object->format("H");
			$minuto = $Object->format("i");
			$segundo = $Object->format("s");
			$fechaActual=$Object->format("Y-m-d H:i:s");
			$Object1 = new DateTime($maximo['fechaFin']);
			$anioF=$Object1->format("Y");
			$mesF=$Object1->format("m");
			$diaF=$Object1->format("d");
			$horaF = $Object1->format("H");
			$minutoF = $Object1->format("i");
			$segundoF = $Object1->format("s");

			if ($mes==$mesF&&$dia>$diaF) {
				/*print_r("mes hoy ".$mes." mesFinal ".$mesF."</br>");
				print_r("dia hoy ".$dia." diaFinal ".$diaF."</br>");
				print_r("YA VENCIO");*/
				$detalle=Detalleentrada::buscarEntradaUltimo($entrada[0]['idEntrada']);
				$detalleId=Detalleentrada::buscarId($detalle);


				if ($detalleId['fechaSalida']=="" || $detalleId['fechaSalida']==null) {
					print_r("SIN");
				}else{
					if ($mesF=='12') {
						$mesF1=1;
						$anioF1=$anio+1;
						$temp=31-$diaF;
						if ($temp<17) {
							$diaF1=16-$temp;
							$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							$diaF1=$dia+16;
							$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
						
					}else if($mes=='1'){
						$mesF1=$mesF+1;
						$biciesto=$mes%4;
						if ($biciesto==0) {
							$temp=29-$diaF;
							if ($temp<15) {
								$diaF1=14-$temp;
								$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
								crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}else{
								$diaF1=$dia+14;
								$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
								crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}
						}else{
							$temp=28-$diaF;
							if ($temp<14) {
								$diaF1=13-$temp;
								$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
								crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}else{
								$diaF1=$dia+13;
								$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
								crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}
						}
					}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){
						$mesF1=$mesF+1;
						if ($temp<17) {
							$diaF1=16-$temp;
							$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							$diaF1=$dia+16;
							$fechaFinal=$anioF1.'-'.$mesF.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}else{
						$mesF1=$mesF+1;
						if ($temp<16) {
							$diaF1=15-$temp;
							$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							$diaF1=$dia+15;
							$fechaFinal=$anioF1.'-'.$mesF.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}
					
					


				}
			}else if($mes>$mesF){
				/*print_r("mes hoy ".$mes." mesFinal ".$mesF."</br>");
				print_r("dia hoy ".$dia." diaFinal ".$diaF."</br>");
				print_r("YA VENCIO1");*/
				$detalle=Detalleentrada::buscarEntradaUltimo($entrada[0]['idEntrada']);
				$detalleId=Detalleentrada::buscarId($detalle);
				if ($detalleId['fechaSalida']=="" || $detalleId['fechaSalida']==null) {
					print_r("SIN");
				}else{
					if ($mesF=='12') {
						$mesF1=1;
						$anioF1=$anio+1;
						$temp=31-$diaF;
						if ($temp<17) {
							$diaF1=16-$temp;
							$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							$diaF1=$dia+16;
							$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
						
					}else if($mes=='1'){
						$mesF1=$mesF+1;
						$biciesto=$mes%4;
						if ($biciesto==0) {
							$temp=29-$diaF;
							if ($temp<15) {
								$diaF1=14-$temp;
								$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
								crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}else{
								$diaF1=$dia+14;
								$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
								crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}
						}else{
							$temp=28-$diaF;
							if ($temp<14) {
								$diaF1=13-$temp;
								$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
								crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}else{
								$diaF1=$dia+13;
								$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
								crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}
						}
					}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){
						$mesF1=$mesF+1;
						if ($temp<17) {
							$diaF1=16-$temp;
							$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							$diaF1=$dia+16;
							$fechaFinal=$anioF1.'-'.$mesF.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}else{
						$mesF1=$mesF+1;
						if ($temp<16) {
							$diaF1=15-$temp;
							$fechaFinal=$anioF1.'-'.$mesF1.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							$diaF1=$dia+15;
							$fechaFinal=$anioF1.'-'.$mesF.'-'.$diaF1.' '.$hora.':'.$minuto.':'.$segundo;
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}


				}
			}else{
				/*print_r("mes hoy ".$mes." mesFinal ".$mesF."</br>");
				print_r("dia hoy ".$dia." diaFinal ".$diaF."</br>");
				print_r("A un vive");*/
				$detalle=Detalleentrada::buscarEntradaUltimo($entrada[0]['idEntrada']);
				$detalleId=Detalleentrada::buscarId($detalle);
				if ($detalleId['fechaSalida']=="" || $detalleId['fechaSalida']==null) {
					print_r("SIN");
				}else{
					$detalleId2=Detalleentrada::crear($entrada[0]['idEntrada'],1);

					$nombre_impresora=Impresora::nombre();

					

					
					$connector = new WindowsPrintConnector($nombre_impresora);
					$printer = new Printer($connector);


					$printer->setJustification(Printer::JUSTIFY_CENTER);

					$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
					try{
						$logo = EscposImage::load($logotipo->logo, false);
						$printer->bitImage($logo);
					}catch(Exception $e){}

					$printer->text($logotipo->nombre . "\n");
					$printer->text("DIR.".$logotipo->direccion . "\n");
					$printer->text("TEL.".$logotipo->telefono . "\n");
					$printer->text("NIT.".$logotipo->nit . "\n");
					$printer->text("============================" . "\n");
					$printer->text("PLACA.".$maximo['placa']. "\n");
					$fecha=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");
					$printer->text("FECHA INGRESO: ".$fecha . "\n\n");
					$printer->text("TIPO: ".$maximo['nombreTarifa'] . "\n\n");
					$printer->text("VALOR: ESTA AL DIA\n\n");
					$printer->text("============================" . "\n");

					$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
					$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
					$printer->text("" .$politica. "\n");

					$printer->barcode($maximo['idEntrada'],Printer::BARCODE_CODE39);

					$printer->feed(6);


					$printer->cut();


					$printer->pulse();


					$printer->close();

				}
			}

			
		}else{
			date_default_timezone_set('America/Bogota');
			$Object = new DateTime();
			$anio=$Object->format("Y");
			$mes=$Object->format("m");
			$dia=$Object->format("d");
			$hora = $Object->format("H");
			$minuto = $Object->format("i");
			$segundo = $Object->format("s");
			
			if ($mes=='12') {
				$anioF=$anio+1;
				$mesF=1;
				$temp=31-$dia;
				if ($temp<16) {
					
					$diaF=15-$temp;
					
					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anioF."-".$mesF."-".$dia." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					$diaF=$dia+15;
					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mes."-".$diaF." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}
				
			}else if($mes=='01'){
				$anioBisiesto=$anio%4;
				if ($anioBisiesto==0) {
					$mesF=$mes+1;
					if ($dia>=29) {
						$diaF=14;
						$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
						$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else{
						$temp=29-$dia;
						if ($temp<14) {
							
							$diaF=13-$temp;
							
							$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
							$fechaFinal=$anioF."-".$mesF."-".$diaF." 23:59:59";
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							$diaF=$dia+13;
							$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
							$fechaFinal=$anio."-".$mes."-".$diaF." 23:59:59";
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
						
					}
				}else{
					$mesF=$mes+1;
					if ($dia>=28) {
						$diaF=28;

						$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
						$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else{
						$temp=28-$dia;
						if ($temp<13) {
							
							$diaF=13-$temp;
							
							$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
							$fechaFinal=$anioF."-".$mesF."-".$diaF." 23:59:59";
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							$diaF=$dia+13;
							$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
							$fechaFinal=$anio."-".$mes."-".$diaF." 23:59:59";
							crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}
				}
			}else if($mes=='03' || $mes=='05' || $mes=='07' || $mes=='08' || $mes=='10'){
				
				$mesF=$mes+1;
				if ($dia==31) {
					$diaF=14;

					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					$temp=31-$dia;
					if ($temp<16) {
						$diaF=15-$temp;
						$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
						$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else{
						$diaF=$dia+15;
						$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
						$fechaFinal=$anio."-".$mes."-".$diaF." 23:59:59";
						crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}
					
				}
				
			}else{
				$mesF=$mes+1;
				$temp=30-$dia;
				if ($temp<15) {
					$diaF=14-$temp;
					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mesF."-".$diaF." 23:59:59";
					print_r($diaF);
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					$diaF=$dia+14;
					$fechaActual=$anio."-".$mes."-".$dia." ".$hora.":".$minuto.":".$segundo;
					$fechaFinal=$anio."-".$mes."-".$diaF." 23:59:59";
					print_r($diaF);
					crearMes($fechaActual,$fechaFinal,$tarifa[0]['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}
				
			}
		}
		
	}
}
if (isset($_POST['perdida'])) {
	$placa=$_POST['perdida'];
	try {
		$multa=5000;
		$buscar=Entrada::buscarPlaca($placa);
		
		if (empty($buscar)) {
			print_r("NO");
		}else{
			$nombre_impresora=Impresora::nombre();
			$totalhora=0;
			$m=0;
			$totalminuto=0;
			$valorCobrar=0;
			$idDetalle=0;
			$idEntrada=0;
			$maximo=max($buscar);
			$cod=$maximo['idEntrada'];
			date_default_timezone_set('America/Bogota');
			$Object = new DateTime();
			$anio=$Object->format("Y");
			$mes=$Object->format("m");
			$dia=$Object->format("d");
			$hora = $Object->format("H");
			$minuto = $Object->format("i");
			$segundo = $Object->format("s");
			$fechaActual=$Object->format("Y-m-d H:i:s");

			$Object1 = new DateTime($maximo['fechaInicio']);
			$anioI=$Object1->format("Y");
			$mesI=$Object1->format("m");
			$diaI=$Object1->format("d");
			$horaI = $Object1->format("H");
			$minutoI = $Object1->format("i");
			$segundoI = $Object1->format("s");

			if ($maximo['tipoTarifa']==1) {
				if (!empty($maximo['fechaFin'])) {
					print_r("SALIO");
				}else{
					$horaSum=$hora-$horaI;
					$minutoSuma=$minuto-$minutoI;
					$diaSum=$dia-$diaI;
					$mesSuma=$mes-$mesI;
					if ($mes==$mesI) {
						if ($dia==$diaI) {
							if ($hora==$horaI) {
								if ($minuto>=$minutoI) {
									$totalminuto=(60*$horaSum)+$minutoSuma;
									$valorCobro=$totalminuto*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobro,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$mt=(60-$minutoI)+$minuto;
									$totalminuto=(60*$horaSum)+$mt;
									$valorCobro=$totalminuto*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobro,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}

							}else{

								if ($minuto>=$minutoI) {
									$totalminuto=(60*$horaSum)+$minutoSuma;
									$valorCobro=$totalminuto*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobro,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$mt=(60-$minutoI)+$minuto;
									$totalminuto=(60*($horaSum-1))+$mt;
									$valorCobro=$totalminuto*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobro,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}


							}
						}else{

							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => "PASO DE DIA",
								"totalCobro" => "CAMBIE A TARIFA DIARIA",
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
					}else{
						$array = array(
							"id"=>$cod,
							"multa"=>$multa,
							"placa"=>$maximo['placa'],
							"totalminuto" => "PASO DE DIA",
							"totalCobro" => "CAMBIE A TARIFA DIARIA",
							"tarifa" => $maximo['tipoTarifa']
						);
						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}


				}

			}else if($maximo['tipoTarifa']==2){
				$horaSum=$hora-$horaI;
				$minutoSuma=$minuto-$minutoI;
				$diaSum=$dia-$diaI;
				$mesSum=$mes-$mesI;
				if (!empty($maximo['fechaFin'])) {
					print_r("SALIO");
				}else{
					if ($mesI==$mes) {
						if ($diaI==$dia) {
							if ($hora==$horaI) {
								$tiempo=1;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								if ($minuto>=$minutoI) {
									$tiempo=$horaSum;
									$valorCobrar=$tiempo*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $tiempo,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									if ($horaSum==1) {
										$tiempo=1;
										$valorCobrar=$tiempo*$maximo['valor'];
										$array = array(
											"id"=>$cod,
											"multa"=>$multa,
											"placa"=>$maximo['placa'],
											"totalminuto" => $tiempo,
											"totalCobro" => $valorCobrar,
											"tarifa" => $maximo['tipoTarifa']
										);
										$json = json_encode($array,JSON_UNESCAPED_UNICODE);
										print_r($json);
									}else{
										$tiempo=$horaSum-1;
										$valorCobrar=$tiempo*$maximo['valor'];
										$array = array(
											"id"=>$cod,
											"multa"=>$multa,
											"placa"=>$maximo['placa'],
											"totalminuto" => $tiempo,
											"totalCobro" => $valorCobrar,
											"tarifa" => $maximo['tipoTarifa']
										);
										$json = json_encode($array,JSON_UNESCAPED_UNICODE);
										print_r($json);
									}

								}
							}		

						}else{
							if ($diaSum==1) {
								$tiempo=(24-$horaI)+$hora;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$temp=($diaSum-1)*24;
								$tiempo=($horaI-24)+$hora;
								$valorCobrar=($tiempo+$temp)*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}








						}

					}else{
						if ($mesI==12) {
							$diaT=(31-$diaI)+$dia;
							$tiempo=($horaI-24)+$hora;
							$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);

						}else if ($mesI==2){

							$biciesto=$anioI%4;
							if ($biciesto==0) {
								$diaT=(29-$diaI)+$dia;
								$tiempo=($horaI-24)+$hora;
								$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$diaT=(28-$diaI)+$dia;
								$tiempo=($horaI-24)+$hora;
								$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}

						}else if ($mesI==11 || $mesI== 4 || $mesI==6 || $mesI==9){
							$diaT=(30-$diaI)+$dia;
							$tiempo=($horaI-24)+$hora;
							$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$diaT=(31-$diaI)+$dia;

							$tiempo=($horaI-24)+$hora;
							$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $tiempo,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
					}
				}

			}else if($maximo['tipoTarifa']==3){
				$horaSum=$hora-$horaI;
				$minutoSuma=$minuto-$minutoI;
				$diaSum=$dia-$diaI;
				$mesSum=$mes-$mesI;
				if (!empty($maximo['fechaFin'])) {
					print_r("SALIO");
				}else{
					if ($mes==$mesI) {
						if ($dia==$diaI) {

							$tiempo=1;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => 1,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);



						}else{
							$tiempo=$diaSum+1;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $tiempo,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}

					}else{
						if ($mesI==12) {
							$diaT=(31-$diaI)+$dia;

							$valorCobrar=$diaT*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else if($mesI==2){
							$biciesto=$anioI%4;
							if ($biciesto==0) {



								$diaT=(29-$diaI)+$dia;

								$valorCobrar=$diaT*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);


							}else{
								$mesT=$mes;


								$diaT=(28-$diaI)+$dia;

								$valorCobrar=$diaT*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);

							}
						}else if($mesI == 11 || $mesI == 4 || $mesI == 6 || $mesI == 9){
							$diaT=(30-$diaI)+$dia;

							$valorCobrar=$diaT*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$diaT=(31-$diaI)+$dia;

							$valorCobrar=$diaT*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
					}
				}

			}elseif($maximo['tipoTarifa']==5){
				$Object2 = new DateTime($maximo['fechaFin']);
				$anioF=$Object2->format("Y");
				$mesF=$Object2->format("m");
				$diaF=$Object2->format("d");
				$horaF = $Object2->format("H");
				$minutoF = $Object2->format("i");
				$segundoF = $Object2->format("s");
				$entrada=Entrada::buscarId($cod);
				$maximo=max($entrada);
				$detalle=Detalleentrada::buscarEntrada($maximo['idEntrada']);
				$maximoD=max($detalle);
				if (!empty($maximoD['fechaSalida'])) {
					print_r("SALIO");
				}else{
					if ($mes==$mesF&&$dia>$diaF) {
						$totalminuto=1;
						$valorCobrar=$maximo['valor'];
						$array = array(
							"totalminuto" => $totalminuto,
							"totalCobro" => $valorCobrar,
							"tarifa" => $maximo['tipoTarifa']
						);

						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}else{
						if ($mes==$mesF) {

							if ($mes=='12'||$mes=='10'||$mes=='8'||$mes=='7'||$mes=='5'||$mes=='3'||$mes=='1') {
								$diaM=(31-$diaF)+$dia;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){
								$diaM=(30-$diaF)+$dia;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$biciesto=$anio%4;
								if ($biciesto==0) {
									$diaM=(29-$diaF)+$dia;
									$totalminuto=$diaM;
									$valorCobrar=0;
									$array = array(
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);

									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$diaM=(28-$diaF)+$dia;
									$totalminuto=$diaM;
									$valorCobrar=0;
									$array = array(
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);

									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}


							}
						}else{
							if ($mes=='12'||$mes=='10'||$mes=='8'||$mes=='7'||$mes=='5'||$mes=='3'||$mes=='1') {
								$diaM=$dia-$diaF;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){
								$diaM=$dia-$diaF;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$biciesto=$anio%4;
								if ($biciesto==0) {
									$diaM=$dia-$diaF;
									$totalminuto=$diaM;
									$valorCobrar=0;
									$array = array(
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);

									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$diaM=$dia-$diaF;
									$totalminuto=$diaM;
									$valorCobrar=0;
									$array = array(
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);

									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}


							}
						}
					}
				}

			}
		}
	} catch (Exception $e) {
		print_r("NO");
	}


}if (isset($_POST['perdida1'])) {
	$placa=$_POST['perdida1'];
	try {
		$multa=0;
		$buscar=Entrada::buscarPlaca($placa);
		
		if (empty($buscar)) {
			print_r("NO");
		}else{
			$nombre_impresora=Impresora::nombre();
			$totalhora=0;
			$m=0;
			$totalminuto=0;
			$valorCobrar=0;
			$idDetalle=0;
			$idEntrada=0;
			$maximo=max($buscar);
			$cod=$maximo['idEntrada'];
			date_default_timezone_set('America/Bogota');
			$Object = new DateTime();
			$anio=$Object->format("Y");
			$mes=$Object->format("m");
			$dia=$Object->format("d");
			$hora = $Object->format("H");
			$minuto = $Object->format("i");
			$segundo = $Object->format("s");
			$fechaActual=$Object->format("Y-m-d H:i:s");

			$Object1 = new DateTime($maximo['fechaInicio']);
			$anioI=$Object1->format("Y");
			$mesI=$Object1->format("m");
			$diaI=$Object1->format("d");
			$horaI = $Object1->format("H");
			$minutoI = $Object1->format("i");
			$segundoI = $Object1->format("s");

			if ($maximo['tipoTarifa']==1) {
				if (!empty($maximo['fechaFin'])) {
					print_r("SALIO");
				}else{
					$horaSum=$hora-$horaI;
					$minutoSuma=$minuto-$minutoI;
					$diaSum=$dia-$diaI;
					$mesSuma=$mes-$mesI;
					if ($mes==$mesI) {
						if ($dia==$diaI) {
							if ($hora==$horaI) {
								if ($minuto>=$minutoI) {
									$totalminuto=(60*$horaSum)+$minutoSuma;
									$valorCobro=$totalminuto*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobro,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$mt=(60-$minutoI)+$minuto;
									$totalminuto=(60*$horaSum)+$mt;
									$valorCobro=$totalminuto*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobro,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}

							}else{

								if ($minuto>=$minutoI) {
									$totalminuto=(60*$horaSum)+$minutoSuma;
									$valorCobro=$totalminuto*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobro,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$mt=(60-$minutoI)+$minuto;
									$totalminuto=(60*($horaSum-1))+$mt;
									$valorCobro=$totalminuto*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobro,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}


							}
						}else{

							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => "PASO DE DIA",
								"totalCobro" => "CAMBIE A TARIFA DIARIA",
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
					}else{
						$array = array(
							"id"=>$cod,
							"multa"=>$multa,
							"placa"=>$maximo['placa'],
							"totalminuto" => "PASO DE DIA",
							"totalCobro" => "CAMBIE A TARIFA DIARIA",
							"tarifa" => $maximo['tipoTarifa']
						);
						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}


				}

			}else if($maximo['tipoTarifa']==2){
				$horaSum=$hora-$horaI;
				$minutoSuma=$minuto-$minutoI;
				$diaSum=$dia-$diaI;
				$mesSum=$mes-$mesI;
				if (!empty($maximo['fechaFin'])) {
					print_r("SALIO");
				}else{
					if ($mesI==$mes) {
						if ($diaI==$dia) {
							if ($hora==$horaI) {
								$tiempo=1;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								if ($minuto>=$minutoI) {
									$tiempo=$horaSum;
									$valorCobrar=$tiempo*$maximo['valor'];
									$array = array(
										"id"=>$cod,
										"multa"=>$multa,
										"placa"=>$maximo['placa'],
										"totalminuto" => $tiempo,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									if ($horaSum==1) {
										$tiempo=1;
										$valorCobrar=$tiempo*$maximo['valor'];
										$array = array(
											"id"=>$cod,
											"multa"=>$multa,
											"placa"=>$maximo['placa'],
											"totalminuto" => $tiempo,
											"totalCobro" => $valorCobrar,
											"tarifa" => $maximo['tipoTarifa']
										);
										$json = json_encode($array,JSON_UNESCAPED_UNICODE);
										print_r($json);
									}else{
										$tiempo=$horaSum-1;
										$valorCobrar=$tiempo*$maximo['valor'];
										$array = array(
											"id"=>$cod,
											"multa"=>$multa,
											"placa"=>$maximo['placa'],
											"totalminuto" => $tiempo,
											"totalCobro" => $valorCobrar,
											"tarifa" => $maximo['tipoTarifa']
										);
										$json = json_encode($array,JSON_UNESCAPED_UNICODE);
										print_r($json);
									}

								}
							}		

						}else{
							if ($diaSum==1) {
								$tiempo=($horaI-24)+$hora;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$temp=($diaSum-1)*24;
								$tiempo=($horaI-24)+$hora;
								$valorCobrar=($tiempo+$temp)*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}








						}

					}else{
						if ($mesI==12) {
							$diaT=(31-$diaI)+$dia;
							$tiempo=($horaI-24)+$hora;
							$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);

						}else if ($mesI==2){

							$biciesto=$anioI%4;
							if ($biciesto==0) {
								$diaT=(29-$diaI)+$dia;
								$tiempo=($horaI-24)+$hora;
								$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$diaT=(28-$diaI)+$dia;
								$tiempo=($horaI-24)+$hora;
								$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}

						}else if ($mesI==11 || $mesI== 4 || $mesI==6 || $mesI==9){
							$diaT=(30-$diaI)+$dia;
							$tiempo=($horaI-24)+$hora;
							$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$diaT=(31-$diaI)+$dia;

							$tiempo=($horaI-24)+$hora;
							$valorCobrar=(($diaT-1)+$tiempo)*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $tiempo,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
					}
				}

			}else if($maximo['tipoTarifa']==3){
				$horaSum=$hora-$horaI;
				$minutoSuma=$minuto-$minutoI;
				$diaSum=$dia-$diaI;
				$mesSum=$mes-$mesI;
				if (!empty($maximo['fechaFin'])) {
					print_r("SALIO");
				}else{
					if ($mes==$mesI) {
						if ($dia==$diaI) {

							$tiempo=1;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => 1,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);



						}else{
							$tiempo=$diaSum+1;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $tiempo,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}

					}else{
						if ($mesI==12) {
							$diaT=(31-$diaI)+$dia;

							$valorCobrar=$diaT*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else if($mesI==2){
							$biciesto=$anioI%4;
							if ($biciesto==0) {



								$diaT=(29-$diaI)+$dia;

								$valorCobrar=$diaT*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);


							}else{
								$mesT=$mes;


								$diaT=(28-$diaI)+$dia;

								$valorCobrar=$diaT*$maximo['valor'];
								$array = array(
									"id"=>$cod,
									"multa"=>$multa,
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);

							}
						}else if($mesI == 11 || $mesI == 4 || $mesI == 6 || $mesI == 9){
							$diaT=(30-$diaI)+$dia;

							$valorCobrar=$diaT*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$diaT=(31-$diaI)+$dia;

							$valorCobrar=$diaT*$maximo['valor'];
							$array = array(
								"id"=>$cod,
								"multa"=>$multa,
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
					}
				}

			}elseif($maximo['tipoTarifa']==5){
				$Object2 = new DateTime($maximo['fechaFin']);
				$anioF=$Object2->format("Y");
				$mesF=$Object2->format("m");
				$diaF=$Object2->format("d");
				$horaF = $Object2->format("H");
				$minutoF = $Object2->format("i");
				$segundoF = $Object2->format("s");
				$entrada=Entrada::buscarId($cod);
				$maximo=max($entrada);
				$detalle=Detalleentrada::buscarEntrada($maximo['idEntrada']);
				$maximoD=max($detalle);
				if (!empty($maximoD['fechaSalida'])) {
					print_r("SALIO");
				}else{
					if ($mes==$mesF&&$dia>$diaF) {
						$totalminuto=1;
						$valorCobrar=$maximo['valor'];
						$array = array(
							"totalminuto" => $totalminuto,
							"totalCobro" => $valorCobrar,
							"tarifa" => $maximo['tipoTarifa']
						);

						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}else{
						if ($mes==$mesF) {

							if ($mes=='12'||$mes=='10'||$mes=='8'||$mes=='7'||$mes=='5'||$mes=='3'||$mes=='1') {
								$diaM=(31-$diaF)+$dia;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){
								$diaM=(30-$diaF)+$dia;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$biciesto=$anio%4;
								if ($biciesto==0) {
									$diaM=(29-$diaF)+$dia;
									$totalminuto=$diaM;
									$valorCobrar=0;
									$array = array(
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);

									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$diaM=(28-$diaF)+$dia;
									$totalminuto=$diaM;
									$valorCobrar=0;
									$array = array(
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);

									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}


							}
						}else{
							if ($mes=='12'||$mes=='10'||$mes=='8'||$mes=='7'||$mes=='5'||$mes=='3'||$mes=='1') {
								$diaM=$dia-$diaF;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){
								$diaM=$dia-$diaF;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$biciesto=$anio%4;
								if ($biciesto==0) {
									$diaM=$dia-$diaF;
									$totalminuto=$diaM;
									$valorCobrar=0;
									$array = array(
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);

									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$diaM=$dia-$diaF;
									$totalminuto=$diaM;
									$valorCobrar=0;
									$array = array(
										"totalminuto" => $totalminuto,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);

									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}


							}
						}
					}
				}

			}
		}
	} catch (Exception $e) {
		print_r("NO");
	}


}
if (isset($_POST['codigo'])) {

	$cod=$_POST['codigo'];
	$buscar=Entrada::buscarId($cod);

	if (empty($buscar)) {
		print_r("NO");
	}else{
		$nombre_impresora=Impresora::nombre();
		$totalhora=0;
		$m=0;
		$totalminuto=0;
		$valorCobrar=0;
		$idDetalle=0;
		$idEntrada=0;
		$maximo=max($buscar);
		date_default_timezone_set('America/Bogota');
		$Object = new DateTime();
		$anio=$Object->format("Y");
		$mes=$Object->format("m");
		$dia=$Object->format("d");
		$hora = $Object->format("H");
		$minuto = $Object->format("i");
		$segundo = $Object->format("s");
		$fechaActual=$Object->format("Y-m-d H:i:s");

		$Object1 = new DateTime($maximo['fechaInicio']);
		$anioI=$Object1->format("Y");
		$mesI=$Object1->format("m");
		$diaI=$Object1->format("d");
		$horaI = $Object1->format("H");
		$minutoI = $Object1->format("i");
		$segundoI = $Object1->format("s");

		if ($maximo['tipoTarifa']==1) {
			if (!empty($maximo['fechaFin'])) {
				print_r("SALIO");
			}else{
				$horaSum=$hora-$horaI;
				$minutoSuma=$minuto-$minutoI;
				$diaSum=$dia-$diaI;
				$mesSuma=$mes-$mesI;
				if ($mes==$mesI) {
					if ($dia==$diaI) {
						if ($hora==$horaI) {
							if ($minuto>=$minutoI) {
								$totalminuto=(60*$horaSum)+$minutoSuma;
								$valorCobro=$totalminuto*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $totalminuto,
									"valorCobro" => $valorCobro,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$mt=(60-$minutoI)+$minuto;
								$totalminuto=(60*$horaSum)+$mt;
								$valorCobro=$totalminuto*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $totalminuto,
									"valorCobro" => $valorCobro,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}

						}else{

							if ($minuto>=$minutoI) {
								$totalminuto=(60*$horaSum)+$minutoSuma;
								$valorCobro=$totalminuto*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $totalminuto,
									"valorCobro" => $valorCobro,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$mt=(60-$minutoI)+$minuto;
								$totalminuto=(60*($horaSum-1))+$mt;
								$valorCobro=$totalminuto*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $totalminuto,
									"valorCobro" => $valorCobro,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}


						}
					}else{
						
						$array = array(
							"placa"=>$maximo['placa'],
							"totalminuto" => "PASO DE DIA",
							"valorCobro" => "CAMBIE A TARIFA DIARIA",
							"tarifa" => $maximo['tipoTarifa']
						);
						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}
				}else{
					$array = array(
						"placa"=>$maximo['placa'],
						"totalminuto" => "PASO DE DIA",
						"valorCobro" => "CAMBIE A TARIFA DIARIA",
						"tarifa" => $maximo['tipoTarifa']
					);
					$json = json_encode($array,JSON_UNESCAPED_UNICODE);
					print_r($json);
				}
				

			}

		}else if($maximo['tipoTarifa']==2){
			$horaSum=$hora-$horaI;
			$minutoSuma=$minuto-$minutoI;
			$diaSum=$dia-$diaI;
			$mesSum=$mes-$mesI;
			
			if (!empty($maximo['fechaFin'])) {
				print_r("SALIO");
			}else{
				if ($mesI==$mes) {
					if ($diaI==$dia) {
						if ($hora==$horaI) {
							$tiempo=1;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $tiempo,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							if ($minuto>$minutoI) {
								$tiempo=$horaSum+1;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								if ($horaSum==1) {
									$tiempo=1;
									$valorCobrar=$tiempo*$maximo['valor'];
									$array = array(
										"placa"=>$maximo['placa'],
										"totalminuto" => $tiempo,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}else{
									$tiempo=$horaSum;
									$valorCobrar=$tiempo*$maximo['valor'];
									$array = array(
										"placa"=>$maximo['placa'],
										"totalminuto" => $tiempo,
										"totalCobro" => $valorCobrar,
										"tarifa" => $maximo['tipoTarifa']
									);
									$json = json_encode($array,JSON_UNESCAPED_UNICODE);
									print_r($json);
								}
								
							}
						}		

					}else{
						if ($diaSum==1) {
							if ($minuto>$minutoI) {
								$tiempo=(24-$horaI)+$hora+1;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$tiempo=(24-$horaI)+$hora;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}
							
						}else{
							$temp=($diaSum)*24;
							if ($minuto>$minutoI) {
								$tiempo=($temp-$horaI)+$hora+1;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$tiempo=($temp-$horaI)+$hora;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $tiempo,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}
							
						}
						


						
						

						
						
					}

				}else{
					if ($mesI==12) {
						$diaT=(31-$diaI)+$dia;
						if ($minuto>$minutoI) {
							$temp=$diaT*24;
							$tiempo=($temp-$horaI)+$hora+1;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$temp=$diaT*24;
							$tiempo=($temp-$horaI)+$hora;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
						

					}else if ($mesI==2){

						$biciesto=$anioI%4;
						if ($biciesto==0) {
							$diaT=(29-$diaI)+$dia;
							if ($minuto>$minutoI) {
								$temp=$diaT*24;
								$tiempo=($temp-$horaI)+$hora+1;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$temp=$diaT*24;
								$tiempo=($temp-$horaI)+$hora;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}
							
						}else{
							$diaT=(28-$diaI)+$dia;
							if ($minuto>$minutoI) {
								$temp=$diaT*24;
								$tiempo=($temp-$horaI)+$hora+1;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$temp=$diaT*24;
								$tiempo=($temp-$horaI)+$hora;
								$valorCobrar=$tiempo*$maximo['valor'];
								$array = array(
									"placa"=>$maximo['placa'],
									"totalminuto" => $diaT,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);
								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}
							
						}

					}else if ($mesI==11 || $mesI== 4 || $mesI==6 || $mesI==9){
						$diaT=(30-$diaI)+$dia;
						if ($minuto>$minutoI) {
							$temp=$diaT*24;
							$tiempo=($temp-$horaI)+$hora+1;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$temp=$diaT*24;
							$tiempo=($temp-$horaI)+$hora;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
						
					}else{
						$diaT=(31-$diaI)+$dia;
						if ($minuto>$minutoI) {
							$temp=$diaT*24;
							$tiempo=($temp-$horaI)+$hora+1;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $tiempo,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$temp=$diaT*24;
							$tiempo=($temp-$horaI)+$hora;
							$valorCobrar=$tiempo*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $tiempo,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}
						
					}
				}
			}
			
		}else if($maximo['tipoTarifa']==3){
			$horaSum=$hora-$horaI;
			$minutoSuma=$minuto-$minutoI;
			$diaSum=$dia-$diaI;
			$mesSum=$mes-$mesI;
			if (!empty($maximo['fechaFin'])) {
				print_r("SALIO");
			}else{
				if ($mes==$mesI) {
					if ($dia==$diaI) {
						
						$tiempo=1;
						$valorCobrar=$tiempo*$maximo['valor'];
						$array = array(
							"placa"=>$maximo['placa'],
							"totalminuto" => 1,
							"totalCobro" => $valorCobrar,
							"tarifa" => $maximo['tipoTarifa']
						);
						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
						


					}else{
						$tiempo=$diaSum+1;
						$valorCobrar=$tiempo*$maximo['valor'];
						$array = array(
							"placa"=>$maximo['placa'],
							"totalminuto" => $tiempo,
							"totalCobro" => $valorCobrar,
							"tarifa" => $maximo['tipoTarifa']
						);
						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}

				}else{
					if ($mesI==12) {
						$diaT=(31-$diaI)+$dia;

						$valorCobrar=$diaT*$maximo['valor'];
						$array = array(
							"placa"=>$maximo['placa'],
							"totalminuto" => $diaT,
							"totalCobro" => $valorCobrar,
							"tarifa" => $maximo['tipoTarifa']
						);
						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}else if($mesI==2){
						$biciesto=$anioI%4;
						if ($biciesto==0) {
							


							$diaT=(29-$diaI)+$dia;

							$valorCobrar=$diaT*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);


						}else{
							$mesT=$mes;


							$diaT=(28-$diaI)+$dia;

							$valorCobrar=$diaT*$maximo['valor'];
							$array = array(
								"placa"=>$maximo['placa'],
								"totalminuto" => $diaT,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);
							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);

						}
					}else if($mesI == 11 || $mesI == 4 || $mesI == 6 || $mesI == 9){
						$diaT=(30-$diaI)+$dia;

						$valorCobrar=$diaT*$maximo['valor'];
						$array = array(
							"placa"=>$maximo['placa'],
							"totalminuto" => $diaT,
							"totalCobro" => $valorCobrar,
							"tarifa" => $maximo['tipoTarifa']
						);
						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}else{
						$diaT=(31-$diaI)+$dia;

						$valorCobrar=$diaT*$maximo['valor'];
						$array = array(
							"totalminuto" => $diaT,
							"totalCobro" => $valorCobrar,
							"tarifa" => $maximo['tipoTarifa']
						);
						$json = json_encode($array,JSON_UNESCAPED_UNICODE);
						print_r($json);
					}
				}
			}

		}elseif($maximo['tipoTarifa']==5){
			$Object2 = new DateTime($maximo['fechaFin']);
			$anioF=$Object2->format("Y");
			$mesF=$Object2->format("m");
			$diaF=$Object2->format("d");
			$horaF = $Object2->format("H");
			$minutoF = $Object2->format("i");
			$segundoF = $Object2->format("s");
			$entrada=Entrada::buscarId($cod);
			$maximo=max($entrada);
			$detalle=Detalleentrada::buscarEntrada($maximo['idEntrada']);
			$maximoD=max($detalle);
			if (!empty($maximoD['fechaSalida'])) {
				print_r("SALIO");
			}else{
				if ($mes==$mesF&&$dia>$diaF) {
					$totalminuto=1;
					$valorCobrar=$maximo['valor'];
					$array = array(
						"totalminuto" => $totalminuto,
						"totalCobro" => $valorCobrar,
						"tarifa" => $maximo['tipoTarifa']
					);

					$json = json_encode($array,JSON_UNESCAPED_UNICODE);
					print_r($json);
				}else{
					if ($mes==$mesF) {

						if ($mes=='12'||$mes=='10'||$mes=='8'||$mes=='7'||$mes=='5'||$mes=='3'||$mes=='1') {
							$diaM=(31-$diaF)+$dia;
							$totalminuto=$diaM;
							$valorCobrar=0;
							$array = array(
								"totalminuto" => $totalminuto,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);

							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){
							$diaM=(30-$diaF)+$dia;
							$totalminuto=$diaM;
							$valorCobrar=0;
							$array = array(
								"totalminuto" => $totalminuto,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);

							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$biciesto=$anio%4;
							if ($biciesto==0) {
								$diaM=(29-$diaF)+$dia;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$diaM=(28-$diaF)+$dia;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}


						}
					}else{
						if ($mes=='12'||$mes=='10'||$mes=='8'||$mes=='7'||$mes=='5'||$mes=='3'||$mes=='1') {
							$diaM=$dia-$diaF;
							$totalminuto=$diaM;
							$valorCobrar=0;
							$array = array(
								"totalminuto" => $totalminuto,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);

							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){
							$diaM=$dia-$diaF;
							$totalminuto=$diaM;
							$valorCobrar=0;
							$array = array(
								"totalminuto" => $totalminuto,
								"totalCobro" => $valorCobrar,
								"tarifa" => $maximo['tipoTarifa']
							);

							$json = json_encode($array,JSON_UNESCAPED_UNICODE);
							print_r($json);
						}else{
							$biciesto=$anio%4;
							if ($biciesto==0) {
								$diaM=$dia-$diaF;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}else{
								$diaM=$dia-$diaF;
								$totalminuto=$diaM;
								$valorCobrar=0;
								$array = array(
									"totalminuto" => $totalminuto,
									"totalCobro" => $valorCobrar,
									"tarifa" => $maximo['tipoTarifa']
								);

								$json = json_encode($array,JSON_UNESCAPED_UNICODE);
								print_r($json);
							}


						}
					}
				}
			}

		}
	}

}


if (isset($_POST['minutocambio'])) {
	$id=$_POST['minutocambio'];
	$buscar=Entrada::buscarId($id);
	$maximo=max($buscar);
	if ($maximo['tarifa']==1 || $maximo['tarifa']==2 || $maximo['tarifa']==3) {
		Entrada::editarTarifa(1,$id);
	}else if ($maximo['tarifa']==4 || $maximo['tarifa']==5 || $maximo['tarifa']==6) {
		Entrada::editarTarifa(4,$id);
	}else if($maximo['tarifa']==9 || $maximo['tarifa']==10){
		Entrada::editarTarifa(9,$id);
	}
	$json = json_encode($id,JSON_UNESCAPED_UNICODE);
	print_r($json);

}
if (isset($_POST['horacambio'])) {
	$id=$_POST['horacambio'];
	$buscar=Entrada::buscarId($id);
	$maximo=max($buscar);
	if ($maximo['tarifa']==1 || $maximo['tarifa']==2 || $maximo['tarifa']==3) {
		Entrada::editarTarifa(2,$id);
	}else if ($maximo['tarifa']==4 || $maximo['tarifa']==5 || $maximo['tarifa']==6) {
		Entrada::editarTarifa(5,$id);
	}
	$json = json_encode($id,JSON_UNESCAPED_UNICODE);
	print_r($json);

}
if (isset($_POST['diacambio'])) {
	$id=$_POST['diacambio'];
	$buscar=Entrada::buscarId($id);
	$maximo=max($buscar);
	if ($maximo['tarifa']==1 || $maximo['tarifa']==2 || $maximo['tarifa']==3) {
		Entrada::editarTarifa(3,$id);
	}else if ($maximo['tarifa']==4 || $maximo['tarifa']==5 || $maximo['tarifa']==6) {
		Entrada::editarTarifa(6,$id);
	}else if($maximo['tarifa']==9 || $maximo['tarifa']==10){
		Entrada::editarTarifa(10,$id);
	}
	$json = json_encode($id,JSON_UNESCAPED_UNICODE);
	print_r($json);

}

if (isset($_POST['pagacon'])) {
	$nombre_impresora=Impresora::nombre();
	$id=$_POST['idTiket'];
	$pagacon=$_POST['pagacon'];
	$modopago=$_POST['modopago'];
	$cambio=$_POST['cambio'];
	$totalMinutos=$_POST['minutos'];
	$buscar=Entrada::buscarId($id);
	$modo=Modopago::buscaridModopago($modopago);
	$total=$totalMinutos*$buscar[0]['valor'];
	date_default_timezone_set('America/Bogota');
	$Object = new DateTime();
	$fechaActual=$Object->format("Y-m-d H:i:s");
	$maximo=max($buscar);
	if ($maximo['tipoTarifa']==1) {
		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);

		$total=$maximo['valor']*$totalMinutos;

		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");

		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$maximo['placa']. "\n");
		$printer->setTextSize(1,1);
		$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$maximo['fechaInicio'] . "\n\n");
		$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
		$printer->text("TIPO: ".$maximo['nombreTarifa'] . "\n");
		$printer->text("MODO PAGO: ".$maximo['nombre'] . "\n");
		$printer->text("VALOR: ".number_format($maximo['valor']) . "\n");
		$printer->text("TOTAL MINUTOS: ".$totalMinutos."\n");
		$printer->text("TOTAL PAGAR: $ ".number_format($total) . "\n\n");
		$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
		$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		$printer->text("" .$politica. "\n");
		$idBarras=$maximo['idEntrada'];
		//codigo de barras
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,0,$total,$pagacon,$cambio,$modopago);
	}else if ($maximo['tipoTarifa']==2) {
		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);
		$total=$maximo['valor']*$totalMinutos;

		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");

		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$maximo['placa']. "\n");
		$printer->setTextSize(1,1);
		$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$maximo['fechaInicio'] . "\n\n");
		$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
		$printer->text("TIPO: ".$maximo['nombreTarifa'] . "\n");
		$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
		$printer->text("VALOR: ".number_format($maximo['valor']) . "\n");
		$printer->text("TOTAL HORAS: ".$totalMinutos."\n");
		$printer->text("TOTAL PAGAR: $ ".number_format($total) . "\n\n");
		$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
		$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		$printer->text("" .$politica. "\n");
		$idBarras=$maximo['idEntrada'];
		//codigo de barras
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,0,$total,$pagacon,$cambio,$modopago);
	}else if ($maximo['tipoTarifa']==3) {


		date_default_timezone_set('America/Bogota');
		$Object = new DateTime();
		$anio=$Object->format("Y");
		$mes=$Object->format("m");
		$dia=$Object->format("d");
		$hora = $Object->format("H");
		$minuto = $Object->format("i");
		$segundo = $Object->format("s");

		$fechaActual=$Object->format("Y-m-d H:i:s");

		$Object1 = new DateTime($maximo['fechaFin']);
		$anioF=$Object1->format("Y");
		$mesF=$Object1->format("m");
		$diaF=$Object1->format("d");
		$horaF = $Object1->format("H");
		$minutoF = $Object1->format("i");
		$segundoF = $Object1->format("s");

		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);
		$total=$maximo['valor']*$totalMinutos;

		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");

		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$maximo['placa']. "\n");
		$printer->setTextSize(1,1);
		$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$maximo['fechaInicio'] . "\n\n");
		$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
		$printer->text("TIPO: ".$maximo['nombreTarifa'] . "\n");
		$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
		$printer->text("VALOR: ".number_format($maximo['valor']) . "\n");
		$printer->text("TOTAL DIAS: ".$totalMinutos."\n");
		$printer->text("TOTAL PAGAR: $ ".number_format($total) . "\n\n");
		$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
		$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		$printer->text("" .$politica. "\n");
		$idBarras=$maximo['idEntrada'];
		//codigo de barras
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,0,$total,$pagacon,$cambio,$modopago);
	}else if ($maximo['tipoTarifa']==5){
		date_default_timezone_set('America/Bogota');
		$Object = new DateTime();
		$anio=$Object->format("Y");
		$mes=$Object->format("m");
		$dia=$Object->format("d");
		$hora = $Object->format("H");
		$minuto = $Object->format("i");
		$segundo = $Object->format("s");

		$fechaActual=$Object->format("Y-m-d H:i:s");


		$Object1 = new DateTime($maximo['fechaFin']);
		$anioF=$Object1->format("Y");
		$mesF=$Object1->format("m");
		$diaF=$Object1->format("d");
		$horaF = $Object1->format("H");
		$minutoF = $Object1->format("i");
		$segundoF = $Object1->format("s");
		if ($dia>$diaF&&$mes==$$mesF) {
			$connector = new WindowsPrintConnector($nombre_impresora);
			$printer = new Printer($connector);


			$printer->setJustification(Printer::JUSTIFY_CENTER);
			$total=$maximo['valor']*$totalMinutos;

			$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
			try{
				$logo = EscposImage::load($logotipo->logo, false);
				$printer->bitImage($logo);
			}catch(Exception $e){}

			$printer->text($logotipo->nombre . "\n");
			$printer->text("DIR.".$logotipo->direccion . "\n");
			$printer->text("TEL.".$logotipo->telefono . "\n");
			$printer->text("NIT.".$logotipo->nit . "\n");
			$printer->text("============================" . "\n");

			$printer->setTextSize(4,2);
			$printer->text("PLACA:\n");
			$printer->text("".$maximo['placa']. "\n");
			$printer->setTextSize(1,1);
			$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");
			$printer->text("FECHA INGRESO: ".$maximo['fechaInicio'] . "\n\n");
			$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
			$printer->text("TIPO: ".$maximo['nombreTarifa'] . "\n");
			$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
			$printer->text("VALOR: ".number_format($maximo['valor']) . "\n");
			$printer->text("TOTAL DIAS: ".$totalMinutos."\n");
			$printer->text("TOTAL PAGAR: $ ".number_format($total) . "\n\n");
			$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
			$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
			$printer->text("============================" . "\n");

			$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
			$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
			$printer->text("" .$politica. "\n");
			$idBarras=$maximo['idEntrada'];
		//codigo de barras
			$printer->barcode($idBarras,Printer::BARCODE_CODE39);

			$printer->feed(6);


			$printer->cut();


			$printer->pulse();


			$printer->close();
			$detalleId=Detalleentrada::buscarEntrada($maximo['idEntrada']);
			$maximoD=max($detalleId);
			Detalleentrada::editar($maximoD['idDetalle'],$maximo['idEntrada'],1);
			Entrada::editarSalida($id,0,$total,$pagacon,$cambio,$modopago);
		}else{
			$connector = new WindowsPrintConnector($nombre_impresora);
			$printer = new Printer($connector);


			$printer->setJustification(Printer::JUSTIFY_CENTER);
			$total=$maximo['valor']*$totalMinutos;

			$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
			try{
				$logo = EscposImage::load($logotipo->logo, false);
				$printer->bitImage($logo);
			}catch(Exception $e){}

			$printer->text($logotipo->nombre . "\n");
			$printer->text("DIR.".$logotipo->direccion . "\n");
			$printer->text("TEL.".$logotipo->telefono . "\n");
			$printer->text("NIT.".$logotipo->nit . "\n");
			$printer->text("============================" . "\n");

			$printer->setTextSize(4,2);
			$printer->text("PLACA:\n");
			$printer->text("".$maximo['placa']. "\n");
			$printer->setTextSize(1,1);
			$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");
			$printer->text("FECHA INGRESO: ".$maximo['fechaInicio'] . "\n\n");
			$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
			$printer->text("FECHA FINALIZACION: ".$maximo['fechaFin']. "\n\n");
			$printer->text("TIPO: ".$maximo['nombreTarifa'] . "\n");
			$printer->text("MODO PAGO: N/A\n");
			$printer->text("VALOR: ".number_format($maximo['valor']) . "\n");
			$printer->text("TOTAL DIAS: ".$totalMinutos."\n");
			$printer->text("TOTAL PAGAR: $ N/A\n\n");
			$printer->text("PAGA CON: $ N/A\n\n");
			$printer->text("SU CAMBIO: $ N/A\n\n");
			$printer->text("============================" . "\n");

			$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
			$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
			$printer->text("" .$politica. "\n");
			$idBarras=$maximo['idEntrada'];
		//codigo de barras
			$printer->barcode($idBarras,Printer::BARCODE_CODE39);

			$printer->feed(6);


			$printer->cut();





			$printer->close();
			$detalleId=Detalleentrada::buscarEntrada($maximo['idEntrada']);
			$maximoD=max($detalleId);
			Detalleentrada::editar($maximoD['idDetalle'],$maximo['idEntrada'],1);
		}




	}

}
if (isset($_POST['pagacon1'])) {
	$nombre_impresora=Impresora::nombre();
	$id=$_POST['idTiket'];
	$pagacon=$_POST['pagacon1'];
	$modopago=$_POST['modopago'];
	$cambio=$_POST['cambio'];
	$totalMinutos=$_POST['minutos'];
	$buscar=Entrada::buscarId($id);
	$modo=Modopago::buscaridModopago($modopago);
	$total=$totalMinutos*$buscar[0]['valor'];
	date_default_timezone_set('America/Bogota');
	$Object = new DateTime();
	$fechaActual=$Object->format("Y-m-d H:i:s");
	$maximo=max($buscar);
	if ($maximo['tipoTarifa']==1) {
		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,0,$total,$pagacon,$cambio,$modopago);
	}else if ($maximo['tipoTarifa']==2) {
		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,0,$total,$pagacon,$cambio,$modopago);
	}else if ($maximo['tipoTarifa']==3||$maximo['tipoTarifa']==4) {


		date_default_timezone_set('America/Bogota');
		$Object = new DateTime();
		$anio=$Object->format("Y");
		$mes=$Object->format("m");
		$dia=$Object->format("d");
		$hora = $Object->format("H");
		$minuto = $Object->format("i");
		$segundo = $Object->format("s");

		$fechaActual=$Object->format("Y-m-d H:i:s");

		$Object1 = new DateTime($maximo['fechaFin']);
		$anioF=$Object1->format("Y");
		$mesF=$Object1->format("m");
		$diaF=$Object1->format("d");
		$horaF = $Object1->format("H");
		$minutoF = $Object1->format("i");
		$segundoF = $Object1->format("s");

		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,0,$total,$pagacon,$cambio,$modopago);
	}else if ($maximo['tipoTarifa']==5||$maximo['tipoTarifa']==6){
		date_default_timezone_set('America/Bogota');
		$Object = new DateTime();
		$anio=$Object->format("Y");
		$mes=$Object->format("m");
		$dia=$Object->format("d");
		$hora = $Object->format("H");
		$minuto = $Object->format("i");
		$segundo = $Object->format("s");

		$fechaActual=$Object->format("Y-m-d H:i:s");


		$Object1 = new DateTime($maximo['fechaFin']);
		$anioF=$Object1->format("Y");
		$mesF=$Object1->format("m");
		$diaF=$Object1->format("d");
		$horaF = $Object1->format("H");
		$minutoF = $Object1->format("i");
		$segundoF = $Object1->format("s");
		if ($dia>$diaF&&$mes==$$mesF) {
			$connector = new WindowsPrintConnector($nombre_impresora);
			$printer = new Printer($connector);


			


			$printer->pulse();


			$printer->close();
			$detalleId=Detalleentrada::buscarEntrada($maximo['idEntrada']);
			$maximoD=max($detalleId);
			Detalleentrada::editar($maximoD['idDetalle'],$maximo['idEntrada'],1);
			Entrada::editarSalida($id,0,$total,$pagacon,$cambio,$modopago);
		}else{
			$connector = new WindowsPrintConnector($nombre_impresora);
			$printer = new Printer($connector);


			




			$printer->pulse();
			$printer->close();
			$detalleId=Detalleentrada::buscarEntrada($maximo['idEntrada']);
			$maximoD=max($detalleId);
			Detalleentrada::editar($maximoD['idDetalle'],$maximo['idEntrada'],1);
		}




	}

}
if (isset($_POST['pagaconperdida'])) {
	$nombre_impresora=Impresora::nombre();
	$id=$_POST['idTiket'];
	$pagacon=$_POST['pagaconperdida'];
	$modopago=$_POST['modopago'];
	$cambio=$_POST['cambio'];
	$totalMinutos=$_POST['minutos'];
	$multa=5000;

	$buscar=Entrada::buscarId($id);
	$modo=Modopago::buscaridModopago($modopago);
	$total=$totalMinutos*$buscar[0]['valor'];
	$totalpagar=$total+$multa;
	date_default_timezone_set('America/Bogota');
	$Object = new DateTime();
	$fechaActual=$Object->format("Y-m-d H:i:s");
	if ($buscar[0]['tipoTarifa']==1) {
		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);


		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");

		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$buscar[0]['placa']. "\n");
		$printer->setTextSize(1,1);
		$printer->text("CODIGO INGRESO = ".$buscar[0]['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$buscar[0]['fechaInicio'] . "\n\n");
		$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
		$printer->text("TIPO: ".$buscar[0]['nombreTarifa'] . "\n");
		$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
		$printer->text("VALOR: ".number_format($total) . "\n");
		$printer->text("MULTA: ".number_format($multa) . "\n");
		$printer->text("TOTAL MINUTOS: ".$totalMinutos."\n");
		$printer->text("TOTAL PAGAR: $ ".number_format($totalpagar) . "\n\n");
		$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
		$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		$printer->text("" .$politica. "\n");
		$idBarras=$buscar[0]['idEntrada'];
		//codigo de barras
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,$multa,$total,$pagacon,$cambio,$modopago);
	}else if ($buscar[0]['tipoTarifa']==2) {
		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);


		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");

		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$buscar[0]['placa']. "\n");
		$printer->setTextSize(1,1);
		$printer->text("CODIGO INGRESO = ".$buscar[0]['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$buscar[0]['fechaInicio'] . "\n\n");
		$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
		$printer->text("TIPO: ".$buscar[0]['nombreTarifa'] . "\n");
		$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
		$printer->text("VALOR: ".number_format($total) . "\n");
		$printer->text("MULTA: ".number_format($multa) . "\n");
		$printer->text("TOTAL HORAS: ".$totalMinutos."\n");
		$printer->text("TOTAL PAGAR: $ ".number_format($totalpagar) . "\n\n");
		$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
		$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		$printer->text("" .$politica. "\n");
		$idBarras=$buscar[0]['idEntrada'];
		//codigo de barras
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,$multa,$total,$pagacon,$cambio,$modopago);
	}else if ($buscar[0]['tipoTarifa']==3) {

		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);


		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");

		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$buscar[0]['placa']. "\n");
		$printer->setTextSize(1,1);
		$printer->text("CODIGO INGRESO = ".$buscar[0]['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$buscar[0]['fechaInicio'] . "\n\n");
		$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
		$printer->text("TIPO: ".$buscar[0]['nombreTarifa'] . "\n");
		$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
		$printer->text("VALOR: ".number_format($total) . "\n");
		$printer->text("MULTA: ".number_format($multa) . "\n");
		$printer->text("TOTAL DIAS: ".$totalMinutos."\n");
		$printer->text("TOTAL PAGAR: $ ".number_format($totalpagar) . "\n\n");
		$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
		$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		$printer->text("" .$politica. "\n");
		$idBarras=$buscar[0]['idEntrada'];
		//codigo de barras
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();


		$printer->pulse();


		$printer->close();
		Entrada::editarSalida($id,$multa,$total,$pagacon,$cambio,$modopago);




	}else if ($buscar[0]['tarifa']==5) {

		$maximo=max($buscar);
		date_default_timezone_set('America/Bogota');
		$Object = new DateTime();
		$anio=$Object->format("Y");
		$mes=$Object->format("m");
		$dia=$Object->format("d");
		$hora = $Object->format("H");
		$minuto = $Object->format("i");
		$segundo = $Object->format("s");

		$fechaActual=$Object->format("Y-m-d H:i:s");

		$Object1 = new DateTime($maximo['fechaFin']);
		$anioF=$Object1->format("Y");
		$mesF=$Object1->format("m");
		$diaF=$Object1->format("d");
		$horaF = $Object1->format("H");
		$minutoF = $Object1->format("i");
		$segundoF = $Object1->format("s");

		if ($mes==$mesF&&$dia>=$diaF) {
			$connector = new WindowsPrintConnector($nombre_impresora);
			$printer = new Printer($connector);


			$printer->setJustification(Printer::JUSTIFY_CENTER);


			$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
			try{
				$logo = EscposImage::load($logotipo->logo, false);
				$printer->bitImage($logo);
			}catch(Exception $e){}

			$printer->text($logotipo->nombre . "\n");
			$printer->text("DIR.".$logotipo->direccion . "\n");
			$printer->text("TEL.".$logotipo->telefono . "\n");
			$printer->text("NIT.".$logotipo->nit . "\n");
			$printer->text("============================" . "\n");

			$printer->setTextSize(4,2);
			$printer->text("PLACA:\n");
			$printer->text("".$buscar[0]['placa']. "\n");
			$printer->setTextSize(1,1);
			$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");
			$printer->text("FECHA INGRESO: ".$maximo[0]['fechaInicio'] . "\n\n");
			$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
			$printer->text("TIPO: ".$buscar[0]['nombreTarifa'] . "\n");
			$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
			$printer->text("VALOR: ".number_format($buscar[0]['valor']) . "\n");
			$printer->text("TOTAL DIAS: ".$totalMinutos."\n");
			$printer->text("TOTAL PAGAR: $ ".number_format($maximo['valor']) . "\n\n");
			$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
			$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
			$printer->text("============================" . "\n");

			$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
			$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
			$printer->text("" .$politica. "\n");
			$idBarras=$maximo['idEntrada'];

			$printer->barcode($idBarras,Printer::BARCODE_CODE39);

			$printer->feed(6);


			$printer->cut();


			$printer->pulse();


			$printer->close();
			$ultimo=Entrada::ultimo($maximo['vehiculo']);

			$detalle=Detalleentrada::buscarId($ultimo);
			if ($mes==12) {

				if (($dia-31)>17) {
					$diaF=16-($dia-31);
					$fechaFin=$anio."-01-".$diaF." ".$hora.":".$minuto.":".$segundo;
					$ultimo=Entrada::ultimo($maximo['vehiculo']);

					$detalle=Detalleentrada::buscarEntrada($ultimo['id']);

					$ultimoDetalle=max($detalle);

					Detalleentrada::editar($ultimoDetalle['idDetalle'],$ultimoDetalle['entrada'],1);


					Entrada::crearMes($fechaActual,$fechaFin,$maximo['valor'],$maximo['vehiculo'],$maximo['tarifa'],1,$_SESSION['usuario']['idUsuario']);	
				}else{
					$diaF=$dia+16;
					$fechaFin=$anio."-01-".$diaF." ".$hora.":".$minuto.":".$segundo;
					$ultimo=Entrada::ultimo($maximo['vehiculo']);

					$detalle=Detalleentrada::buscarEntrada($ultimo['id']);

					$ultimoDetalle=max($detalle);

					Detalleentrada::editar($ultimoDetalle['idDetalle'],$ultimoDetalle['entrada'],1);


					Entrada::crearMes($fechaActual,$fechaFin,$maximo['valor'],$maximo['vehiculo'],$maximo['tarifa'],1,$_SESSION['usuario']['idUsuario']);
				}



			}else{


				if (($dia-31)>17) {
					$mesN=$mes+1;
					$diaF=16-($dia-31);
					$fechaFin=$anio."-".$mesN."-".$diaF." ".$hora.":".$minuto.":".$segundo;
					$ultimo=Entrada::ultimo($maximo['vehiculo']);

					$detalle=Detalleentrada::buscarEntrada($ultimo['id']);

					$ultimoDetalle=max($detalle);

					Detalleentrada::editar($ultimoDetalle['idDetalle'],$ultimoDetalle['entrada'],1);


					Entrada::crearMes($fechaActual,$fechaFin,$maximo['valor'],$maximo['vehiculo'],$maximo['tarifa'],1,$_SESSION['usuario']['idUsuario']);	
				}else{
					$diaF=$dia+16;
					$fechaFin=$anio."-".$mes."-".$diaF." ".$hora.":".$minuto.":".$segundo;
					$ultimo=Entrada::ultimo($maximo['vehiculo']);

					$detalle=Detalleentrada::buscarEntrada($ultimo['id']);

					$ultimoDetalle=max($detalle);

					Detalleentrada::editar($ultimoDetalle['idDetalle'],$ultimoDetalle['entrada'],1);


					Entrada::crearMes($fechaActual,$fechaFin,$maximo['valor'],$maximo['vehiculo'],$maximo['tarifa'],1,$_SESSION['usuario']['idUsuario']);
				}


			}


		}else{
			$connector = new WindowsPrintConnector($nombre_impresora);
			$printer = new Printer($connector);


			$printer->setJustification(Printer::JUSTIFY_CENTER);


			$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
			try{
				$logo = EscposImage::load($logotipo->logo, false);
				$printer->bitImage($logo);
			}catch(Exception $e){}

			$printer->text($logotipo->nombre . "\n");
			$printer->text("DIR.".$logotipo->direccion . "\n");
			$printer->text("TEL.".$logotipo->telefono . "\n");
			$printer->text("NIT.".$logotipo->nit . "\n");
			$printer->text("============================" . "\n");

			$printer->setTextSize(4,2);
			$printer->text("PLACA:\n");
			$printer->text("".$buscar[0]['placa']. "\n");
			$printer->setTextSize(1,1);
			$printer->text("CODIGO INGRESO = ".$maximo['idEntrada']. "\n");

			$printer->text("FECHA SALIDA: ".$fechaActual. "\n\n");
			$printer->text("TIPO: ".$maximo['nombreTarifa'] . "\n");

			$printer->text("VALOR: ".number_format($maximo['valor']) . "\n");
			$printer->text("TOTAL DIAS: ".$totalMinutos."\n");
			$printer->text("TOTAL PAGAR: ESTA AL DIA\n\n");
			$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
			$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
			$printer->text("============================" . "\n");

			$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
			$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
			$printer->text("" .$politica. "\n");
			$idBarras=$maximo['idEntrada'];

			$printer->barcode($idBarras,Printer::BARCODE_CODE39);

			$printer->feed(6);


			$printer->cut();


			$printer->pulse();


			$printer->close();
			$ultimo=Entrada::ultimo($maximo['vehiculo']);
			print_r("ULTIMO TRAE: ".$ultimo['id']);
			$detalle=Detalleentrada::buscarEntrada($ultimo['id']);

			$ultimoDetalle=max($detalle);

			Detalleentrada::editar($ultimoDetalle['idDetalle'],$ultimoDetalle['entrada'],1);


		}

	}

}
if (isset($_POST['entrada'])) {
	$id=$_POST['id'];
	$placa=$_POST['placa'];
	$nombre=$_POST['nombre'];
	$apartamento=$_POST['apartamento'];
	$torre=$_POST['torre'];
	$tarifa=Tarifa::buscartipoTarifa($id);

	if ($tarifa['tipotarifa']==5) {

		$vehiculoId=Vehiculo::buscarPlaca($placa);

		if (empty($vehiculoId)) {
			print_r("NO EXISTE");
		}else{
			$entrada=Entrada::buscarvehiculoTarifa($id,$placa);
			$maximo=max($entrada);


			if(empty($maximo)){
				date_default_timezone_set('America/Bogota');
				$Object = new DateTime();
				$anio=$Object->format("Y");
				$mes=$Object->format("m");
				$dia=$Object->format("d");
				$hora = $Object->format("H");
				$minuto = $Object->format("i");
				$segundo = $Object->format("s");
				$fechaActual=$Object->format("Y-m-d H:i:s");
				if ($mes=="01") {
					$biciesto=$anio%4;
					if ($biciesto==0) {
						if ($dia>=29) {
							$diaF=29;
							$mesF=$mes+1;
							$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{


							$fechaFin=$anio.'-'.$mes.'-'.$dia.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}else{
						if ($dia>=28) {
							$diaF=28;
							$mesF=$mes+1;
							$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{


							$fechaFin=$anio.'-'.$mes.'-'.$dia.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}
				}else if($mes=='12'){
					$anioF=$anio+1;
					$mesF=1;
					$fechaFin=$anioF.'-'.$mesF.'-'.$dia.' 23:59:59';
					crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){

					$mesF=$mes+1;
					$fechaFin=$anio.'-'.$mesF.'-'.$dia.' 23:59:59';
					crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					if ($dia == 31) {
						$diaF=30;
						$mesF=$mes+1;
						$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
						crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);

					}else{
						$mesF=$mes+1;
						$fechaFin=$anio.'-'.$mesF.'-'.$dia.' 23:59:59';
						crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}
				}
			}else{
				$detalle=Detalleentrada::buscarEntrada($maximo['idEntrada']);
				$maxDetalle=max($detalle);
				if (empty($maxDetalle['fechaSalida'])) {
					print_r("NO HA SALIDO");
				}else{
					date_default_timezone_set('America/Bogota');
					$Object = new DateTime();
					$anio=$Object->format("Y");
					$mes=$Object->format("m");
					$dia=$Object->format("d");
					$hora = $Object->format("H");
					$minuto = $Object->format("i");
					$segundo = $Object->format("s");
					$fechaActual=$Object->format("Y-m-d H:i:s");

					date_default_timezone_set('America/Bogota');
					$Object1 = new DateTime($maximo['fechaFin']);
					$anioF=$Object1->format("Y");
					$mesF=$Object1->format("m");
					$diaF=$Object1->format("d");
					$horaF = $Object1->format("H");
					$minutoF = $Object1->format("i");
					$segundoF = $Object1->format("s");
					if ($mes==$mesF&&$dia>$diaF) {
						if ($mes=="01") {
							$biciesto=$anio%4;
							if ($biciesto==0) {
								if ($dia>=29) {
									$diaF=29;
									$mesF=$mes+1;
									$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
									crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
								}else{


									$fechaFin=$anio.'-'.$mes.'-'.$dia.' 23:59:59';
									crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
								}
							}else{
								if ($dia>=28) {
									$diaF=28;
									$mesF=$mes+1;
									$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
									crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
								}else{


									$fechaFin=$anio.'-'.$mes.'-'.$dia.' 23:59:59';
									crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
								}
							}
						}else if($mes=='12'){
							$anioF=$anio+1;
							$mesF=1;
							$fechaFin=$anioF.'-'.$mesF.'-'.$dia.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){

							$mesF=$mes+1;
							$fechaFin=$anio.'-'.$mesF.'-'.$dia.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{
							if ($dia == 31) {
								$diaF=30;
								$mesF=$mes+1;
								$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
								crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);

							}else{
								$mesF=$mes+1;
								$fechaFin=$anio.'-'.$mesF.'-'.$dia.' 23:59:59';
								crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}
						}
					}else{
						crearDetalleMes($maximo['idEntrada'],1);
					}
				}

			}	
		} 
	}else if($tarifa['tipotarifa']==6){
		$vehiculoId=Vehiculo::buscarPlaca($placa);

		if (empty($vehiculoId)) {
			print_r("NO EXISTE");
		}else{
			$entrada=Entrada::buscarvehiculoTarifa($id,$placa);
			$maximo=max($entrada);
			if(empty($maximo)){
				date_default_timezone_set('America/Bogota');
				$Object = new DateTime();
				$anio=$Object->format("Y");
				$mes=$Object->format("m");
				$dia=$Object->format("d");
				$hora = $Object->format("H");
				$minuto = $Object->format("i");
				$segundo = $Object->format("s");
				$fechaActual=$Object->format("Y-m-d H:i:s");
				if ($mes=="01") {
					$biciesto=$anio%4;
					if ($biciesto==0) {
						if ($dia>=29) {
							$diaF=29;
							$mesF=$mes+1;
							$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{


							$fechaFin=$anio.'-'.$mes.'-'.$dia.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}else{
						if ($dia>=28) {
							$diaF=28;
							$mesF=$mes+1;
							$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}else{


							$fechaFin=$anio.'-'.$mes.'-'.$dia.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}
				}else if($mes=='12'){
					$anioF=$anio+1;
					$mesF=1;
					$fechaFin=$anioF.'-'.$mesF.'-'.$dia.' 23:59:59';
					crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){

					$mesF=$mes+1;
					$fechaFin=$anio.'-'.$mesF.'-'.$dia.' 23:59:59';
					crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
				}else{
					if ($dia == 31) {
						$diaF=30;
						$mesF=$mes+1;
						$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
						crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);

					}else{
						$mesF=$mes+1;
						$fechaFin=$anio.'-'.$mesF.'-'.$dia.' 23:59:59';
						crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}
				}
			}else{
				date_default_timezone_set('America/Bogota');
				$Object = new DateTime();
				$anio=$Object->format("Y");
				$mes=$Object->format("m");
				$dia=$Object->format("d");
				$hora = $Object->format("H");
				$minuto = $Object->format("i");
				$segundo = $Object->format("s");
				$fechaActual=$Object->format("Y-m-d H:i:s");
				date_default_timezone_set('America/Bogota');
				$Object1 = new DateTime($maximo['fechaFin']);
				$anioF=$Object1->format("Y");
				$mesF=$Object1->format("m");
				$diaF=$Object1->format("d");
				$horaF = $Object1->format("H");
				$minutoF = $Object1->format("i");
				$segundoF = $Object1->format("s");
				if ($mes==$mesF&&$dia>$diaF) {
					if ($mes=="01") {
						$biciesto=$anio%4;
						if ($biciesto==0) {
							if ($dia>=29) {
								$diaF=29;
								$mesF=$mes+1;
								$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
								crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}else{


								$fechaFin=$anio.'-'.$mes.'-'.$dia.' 23:59:59';
								crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}
						}else{
							if ($dia>=28) {
								$diaF=28;
								$mesF=$mes+1;
								$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
								crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}else{


								$fechaFin=$anio.'-'.$mes.'-'.$dia.' 23:59:59';
								crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
							}
						}
					}else if($mes=='12'){
						$anioF=$anio+1;
						$mesF=1;
						$fechaFin=$anioF.'-'.$mesF.'-'.$dia.' 23:59:59';
						crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else if($mes=='11'||$mes=='4'||$mes=='6'||$mes=='9'){

						$mesF=$mes+1;
						$fechaFin=$anio.'-'.$mesF.'-'.$dia.' 23:59:59';
						crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
					}else{
						if ($dia == 31) {
							$diaF=30;
							$mesF=$mes+1;
							$fechaFin=$anio.'-'.$mesF.'-'.$diaF.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);

						}else{
							$mesF=$mes+1;
							$fechaFin=$anio.'-'.$mesF.'-'.$dia.' 23:59:59';
							crearMes($fechaActual,$fechaFin,$tarifa['valor'],$vehiculoId['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario']);
						}
					}
				}else{
					crearDetalleMes($maximo['idEntrada'],1);
				}
			}	
		}
	}else{
		$vehiculoId=Vehiculo::buscarPlaca($placa);

		if (empty($vehiculoId)) {
			crearOtros($placa,$id,$nombre,$apartamento,$torre);
		}else{
			$entrada=Entrada::buscarvehiculoTarifa($id,$vehiculoId['placa']);
			$maximo=max($entrada);
			if ($maximo['total']==0||$maximo['total']==null) {
				print_r("NO HA SALIDO");
			}else{
				crearOtros($placa,$id,$nombre,$apartamento,$torre);
			}
		}

	}



}
if (isset($_POST['salida'])) {
	$salida=Entrada::buscarId($_POST['salida']);
	if (empty($salida)) {
		print_r("ERROR");
	}else{
		$nombre_impresora=Impresora::nombre();
		$modo=Modopago::buscaridModopago($salida[0]['modopago']);
		if ($salida[0]['multa']==0 || $salida[0]['multa']==null) {
			date_default_timezone_set('America/Bogota');
			$Object = new DateTime();
			$fechaActual=$Object->format("Y-m-d H:i:s");
			$total=$salida[0]['total'];
			
				$connector = new WindowsPrintConnector($nombre_impresora);
				$printer = new Printer($connector);


				$printer->setJustification(Printer::JUSTIFY_CENTER);


				$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
				try{
					$logo = EscposImage::load($logotipo->logo, false);
					$printer->bitImage($logo);
				}catch(Exception $e){}

				$printer->text($logotipo->nombre . "\n");
				$printer->text("DIR.".$logotipo->direccion . "\n");
				$printer->text("TEL.".$logotipo->telefono . "\n");
				$printer->text("NIT.".$logotipo->nit . "\n");
				$printer->text("============================" . "\n");
				$printer->text("NOMBRE = ".$nombre. "\n");
				$printer->text("TORRE = ".$torre . "\n\n");
				$printer->text("APARTAMENTO = ".$apartamento . "\n\n");
				$printer->text("============================" . "\n");
				$printer->setTextSize(4,2);
				$printer->text("PLACA:\n");
				$printer->text("".$salida[0]['placa']. "\n");
				$printer->setTextSize(1,1);
				$printer->text("CODIGO INGRESO = ".$salida[0]['idEntrada']. "\n");
				$printer->text("FECHA INGRESO: ".$salida[0]['fechaInicio'] . "\n\n");
				$printer->text("FECHA SALIDA: ".$salida[0]['fechaFin']. "\n\n");
				$printer->text("TIPO: ".$salida[0]['nombreTarifa'] . "\n");
				$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
				$printer->text("VALOR: ".number_format($salida[0]['valor']) . "\n");

				$printer->text("TOTAL PAGAR: $ ".number_format($salida[0]['total']) . "\n\n");
				$printer->text("PAGA CON: $ ".number_format($salida[0]['pagacon']) . "\n\n");
				$printer->text("SU CAMBIO: $ ".number_format($salida[0]['cambio']) . "\n\n");
				$printer->text("============================" . "\n");

				$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
				$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
				$printer->text("" .$politica. "\n");
				$idBarras=$salida[0]['idEntrada'];

				$printer->barcode($idBarras,Printer::BARCODE_CODE39);

				$printer->feed(6);


				$printer->cut();


				$printer->pulse();


				$printer->close();

			

		}else{

			$total=$salida[0]['total']+$salida[0]['multa'];
			if ($salida[0]['tarifa']==8||$salida[0]['tarifa']==7) {


			}else{
				$connector = new WindowsPrintConnector($nombre_impresora);
				$printer = new Printer($connector);


				$printer->setJustification(Printer::JUSTIFY_CENTER);


				$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
				try{
					$logo = EscposImage::load($logotipo->logo, false);
					$printer->bitImage($logo);
				}catch(Exception $e){}

				$printer->text($logotipo->nombre . "\n");
				$printer->text("DIR.".$logotipo->direccion . "\n");
				$printer->text("TEL.".$logotipo->telefono . "\n");
				$printer->text("NIT.".$logotipo->nit . "\n");
				$printer->text("============================" . "\n");
				$printer->text("NOMBRE = ".$nombre. "\n");
				$printer->text("TORRE = ".$torre . "\n\n");
				$printer->text("APARTAMENTO = ".$apartamento . "\n\n");
				$printer->text("============================" . "\n");
				$printer->setTextSize(4,2);
				$printer->text("PLACA:\n");
				$printer->text("".$salida[0]['placa']. "\n");
				$printer->setTextSize(1,1);
				$printer->text("CODIGO INGRESO = ".$salida[0]['idEntrada']. "\n");
				$printer->text("FECHA INGRESO: ".$salida[0]['fechaInicio'] . "\n\n");
				$printer->text("FECHA SALIDA: ".$salida[0]['fechaFin']. "\n\n");
				$printer->text("TIPO: ".$salida[0]['nombreTarifa'] . "\n");
				$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
				$printer->text("VALOR: ".number_format($salida[0]['valor']) . "\n");
				$printer->text("TOTAL: $ ".number_format($salida[0]['total']) . "\n\n");
				$printer->text("MULTA: $ ".number_format($salida[0]['multa']) . "\n\n");
				$printer->text("TOTAL PAGAR: $ ".number_format($total) . "\n\n");
				$printer->text("PAGA CON: $ ".number_format($salida[0]['pagacon']) . "\n\n");
				$printer->text("SU CAMBIO: $ ".number_format($salida[0]['cambio']) . "\n\n");
				$printer->text("============================" . "\n");

				$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
				$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
				$printer->text("" .$politica. "\n");
				$idBarras=$salida[0]['idEntrada'];
		
				$printer->barcode($idBarras,Printer::BARCODE_CODE39);

				$printer->feed(6);


				$printer->cut();


				$printer->pulse();


				$printer->close();

			}

			print_r("EXITO");
		}
	}
}

if (isset($_POST['salidaImpre'])){
    date_default_timezone_set('America/Bogota');
    $Object = new DateTime();
    $fechaActual=$Object->format("Y-m-d");

    $entrada = Entrada::buscarTodosInner();
    $salida = Entrada::buscarFechaSalida($fechaActual);
    $vehiculosEnpark=0;
    $vehiculosSaliopark=0;
    $nombre_impresora=Impresora::nombre();
    $total=0;
    foreach ($entrada as $key => $value) {
        if ($value['fechaFin']=="" || $value['fechaFin']==null) {
            $vehiculosEnpark+=1;
        }
    }
    foreach ($salida as $key => $value) {
        $vehiculosSaliopark+=1;
        $total+=$value['total']+$value['multa'];
    }

    $connector = null;
    $printer = null;
    try {
        $connector = new WindowsPrintConnector($nombre_impresora);
        $printer = new Printer($connector);

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("============================" . "\n");
        $printer->text("Fecha = ".$fechaActual . "\n\n");
        $printer->text("============================" . "\n");
        $printer->text("Vehiculos En parqueadero = ".$vehiculosEnpark . "\n\n");
        $printer->text("============================" . "\n");
        $printer->text("Vehiculos Que salieron Hoy = ".$vehiculosSaliopark . "\n\n");
        $printer->text("============================" . "\n");
        $printer->text("Total = $ ".number_format($total) . "\n\n");
        $printer->text("============================" . "\n");

      
        $printer->feed(4);
        $printer->cut();
        $printer->pulse();
    } catch (Exception $e) {
     
        error_log("salidaImpre print error: ".$e->getMessage());
    } finally {
        if ($printer instanceof Printer) {
            try { $printer->close(); } catch (Exception $e) { error_log("Printer close error: ".$e->getMessage()); }
        } else if ($connector) {
            
            try { $connector->close(); } catch (Exception $e) {}
        }
    }
}

function crearMes($fechaInicio,$fechaFin,$total,$vehiculo,$tarifa,$estadoEntrada,$usuario){
	Entrada::crearMes($fechaInicio,$fechaFin,$total,$vehiculo,$tarifa,$estadoEntrada,$usuario);
	$ultimo=Entrada::ultimo($vehiculo);
	$nombre_impresora=Impresora::nombre();
	$politica = Politicas::nombre();
	$entrada=Entrada::buscarId($ultimo['id']);
			//print_r($entrada);
	$detalle=Detalleentrada::crear($entrada[0]['idEntrada'],1);
	$connector = new WindowsPrintConnector($nombre_impresora);
	$printer = new Printer($connector);


	$printer->setJustification(Printer::JUSTIFY_CENTER);

	$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
	try{
		$logo = EscposImage::load($logotipo->logo, false);
		$printer->bitImage($logo);
	}catch(Exception $e){}

	$printer->text($logotipo->nombre . "\n");
	$printer->text("DIR.".$logotipo->direccion . "\n");
	$printer->text("TEL.".$logotipo->telefono . "\n");
	$printer->text("NIT.".$logotipo->nit . "\n");
	$printer->text("============================" . "\n");
	$printer->setTextSize(4,2);
	$printer->text("PLACA:\n");
	$printer->text("".$entrada[0]['placa']."\n");
	$printer->setTextSize(1,1);

	$printer->text("CODIGO INGRESO = ".$entrada[0]['idEntrada']. "\n");
	$printer->text("FECHA INGRESO: ".$entrada[0]['fechaInicio'] . "\n\n");
	$printer->text("TIPO: ".$entrada[0]['nombreTarifa'] . "\n\n");
	$printer->text("VALOR: ".$entrada[0]['valor'] . "\n\n");
	$printer->text("============================" . "\n");

	$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
	$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
	$printer->text("" .$politica. "\n");

	$printer->barcode($entrada[0]['idEntrada'],Printer::BARCODE_CODE39);

	$printer->feed(6);


	$printer->cut();


	$printer->pulse();


	$printer->close();
}
function crearDetalleMes($entradaId,$estado){
	$nombre_impresora=Impresora::nombre();
	date_default_timezone_set('America/Bogota');
	$Object = new DateTime();
	$anio=$Object->format("Y");
	$mes=$Object->format("m");
	$dia=$Object->format("d");
	$hora = $Object->format("H");
	$minuto = $Object->format("i");
	$segundo = $Object->format("s");
	$fechaActual=$Object->format("Y-m-d H:i:s");

	$entrada=Entrada::buscarId($entradaId);

	$politica = Politicas::nombre();

	$detalle=Detalleentrada::crear($entradaId,1);
	$connector = new WindowsPrintConnector($nombre_impresora);
	$printer = new Printer($connector);


	$printer->setJustification(Printer::JUSTIFY_CENTER);

	$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
	try{
		$logo = EscposImage::load($logotipo->logo, false);
		$printer->bitImage($logo);
	}catch(Exception $e){}

	$printer->text($logotipo->nombre . "\n");
	$printer->text("DIR.".$logotipo->direccion . "\n");
	$printer->text("TEL.".$logotipo->telefono . "\n");
	$printer->text("NIT.".$logotipo->nit . "\n");
	$printer->text("============================" . "\n");
	$printer->setTextSize(4,2);
	$printer->text("PLACA:\n");
	$printer->text("".$entrada[0]['placa']."\n");
	$printer->setTextSize(1,1);

	$printer->text("CODIGO INGRESO = ".$entrada[0]['idEntrada']. "\n");
	$printer->text("FECHA INGRESO: ".$fechaActual . "\n\n");
	$printer->text("TIPO: ".$entrada[0]['nombreTarifa'] . "\n\n");
	$printer->text("VALOR: ".$entrada[0]['valor'] . "\n\n");
	$printer->text("============================" . "\n");

	$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
	$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
	//$printer->text("" .$politica. "\n");

	$printer->barcode($entrada[0]['idEntrada'],Printer::BARCODE_CODE39);

	$printer->feed(6);


	$printer->cut();





	$printer->close();
}
function crearOtros($placa,$id,$nombre,$apartamento,$torre){
	$nombre_impresora=Impresora::nombre();
	$vehiculoId=Vehiculo::buscarPlaca($placa);
	if (empty($vehiculoId)) {
		$vehiculo=Vehiculo::crear($placa,"","",1);
		$vehiculoId2=Vehiculo::buscarPlacaCliente($placa,1);
		Entrada::crear($vehiculoId2['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario'],$nombre,$apartamento,$torre);
		$ultimo=Entrada::ultimo($vehiculoId2['idVehiculo']);
		$entrada=Entrada::buscarId($ultimo['id']);

		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);
		$politica = Politicas::nombre();

		$printer->setJustification(Printer::JUSTIFY_CENTER);

		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");
		$printer->text("NOMBRE = ".$nombre. "\n");
		$printer->text("TORRE = ".$torre . "\n\n");
		$printer->text("APARTAMENTO = ".$apartamento . "\n\n");
		$printer->text("============================" . "\n");
		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$entrada[0]['placa']."\n");
		$printer->setTextSize(1,1);

		$printer->text("CODIGO INGRESO = ".$entrada[0]['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$entrada[0]['fechaInicio'] . "\n\n");
		$printer->text("TIPO: ".$entrada[0]['nombreTarifa'] . "\n\n");
		$printer->text("VALOR: ".$entrada[0]['valor'] . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		//$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		//$printer->text("" .$politica. "\n");
		$idBarras=$entrada[0]['idEntrada'];
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();





		$printer->close();
	}else{

		$vehiculoId2=Vehiculo::buscarPlacaCliente($placa,1);
		Entrada::crear($vehiculoId2['idVehiculo'],$id,1,$_SESSION['usuario']['idUsuario'],$nombre,$apartamento,$torre);
		$ultimo=Entrada::ultimo($vehiculoId2['idVehiculo']);
		$entrada=Entrada::buscarId($ultimo['id']);
$politica = Politicas::nombre();
		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);

		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");
		$printer->text("NOMBRE = ".$nombre. "\n");
		$printer->text("TORRE = ".$torre . "\n\n");
		$printer->text("APARTAMENTO = ".$apartamento . "\n\n");
		$printer->text("============================" . "\n");
		$printer->setTextSize(4,2);
		$printer->text("PLACA:\n");
		$printer->text("".$entrada[0]['placa']."\n");
		$printer->setTextSize(1,1);

		$printer->text("CODIGO INGRESO = ".$entrada[0]['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$entrada[0]['fechaInicio'] . "\n\n");
		$printer->text("TIPO: ".$entrada[0]['nombreTarifa'] . "\n\n");
		$printer->text("VALOR: ".$entrada[0]['valor'] . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		//$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		//$printer->text("" .$politica. "\n");
		$idBarras=$entrada[0]['idEntrada'];
		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();





		$printer->close();
	}



}
if (isset($_POST['fechaBuscarCierre'])) {
	$fecha=$_POST['fechaBuscarCierre'];



	$gasto=Gastos::consultarUsuarioInner($_SESSION['usuario']['idUsuario'],$fecha);
	$entrada=Entrada::buscarUsuarioFecha($_SESSION['usuario']['idUsuario'],$fecha);

	$html="";
	if (!$entrada) {
		if ($gasto) {



			$sumaV=0;
			$sumaG=0;
			$sumaE=0;
			$sumaC=0;
			$sumaN=0;
			$sumaD=0;
			$sumaP=0;
			$sumaM=0;
			$sumaH=0;
			$sumaT=0;
			$sumA=0;
			foreach ($gasto as $value) {
				$sumaG += $value['valor'];
			}

			foreach ($entrada as  $value) {
				$sumaV += $value['total'];
				if ($value['modopago']==1) {
					$sumaE += $value['total']+$value['multa'];
				}else if($value['modopago']==2){

				}else if($value['modopago']==3){
					$sumaN += $value['total']+$value['multa'];
				}else if($value['modopago']==4){
					$sumaD += $value['total']+$value['multa'];
				}else if($value['modopago']==5){
					$sumaP += $value['total']+$value['multa'];
				}else if($value['modopago']==6){
					$sumaM += $value['total']+$value['multa'];
				}else if($value['modopago']==7){
					$sumaH += $value['total']+$value['multa'];
				}else if($value['modopago']==8){
					$sumaT += $value['total']+$value['multa'];
				}else{
					$sumaV += $value['total']+$value['multa'];
				}
			}

			$utilidad=$sumaV-$sumaG;
			$html .= '<div style="border: 1px solid #222;background-color: #00FFFF;border-radius:20px;">';
			$html .='<H6>VENTAS: '.number_format($sumaV).'</H6>';
			$html .='<H6>GASTOS: '.number_format($sumaG).'</H6>';
			$html .='<H6>UTILIDAD: '.number_format($utilidad).'</H6>';
			$html .='<H6>EFECTIVO: '.number_format($sumaE).'</H6>';
			$html .='<H6>CREDITO: '.number_format($sumA).'</H6>';
			$html .='<H6>NEQUI: '.number_format($sumaN).'</H6>';
			$html .='<H6>DAVIPLATA: '.number_format($sumaD).'</H6>';
			$html .='<H6>PSE: '.number_format($sumaP).'</H6>';
			$html .='<H6>MERCADOO PAGO: '.number_format($sumaM).'</H6>';
			$html .='<H6>CHEQUE: '.number_format($sumaH).'</H6>';
			$html .='<H6>TARJETA: '.number_format($sumaT).'</H6>';
			$html .='</div>';



		}else{
			$html .= '<div style="border: 1px solid #222;background-color: #00FFFF;border-radius:20px;">';
			$html .= "NO HAY VENTAS NI GASTOS";
			$html .='</div>';
		}

	}else{
		$sumaV=0;
		$sumaG=0;
		$sumaE=0;
		$sumaC=0;
		$sumaN=0;
		$sumaD=0;
		$sumaP=0;
		$sumaM=0;
		$sumaH=0;
		$sumaT=0;
		$sumA=0;
		foreach ($gasto as $value) {
			$sumaG += $value['valor'];
		}

		foreach ($entrada as  $value) {
			$sumaV += $value['total'];
			if ($value['modopago']==1) {
				$sumaE += $value['total']+$value['multa'];
			}else if($value['modopago']==2){

			}else if($value['modopago']==3){
				$sumaN += $value['total']+$value['multa'];
			}else if($value['modopago']==4){
				$sumaD += $value['total']+$value['multa'];
			}else if($value['modopago']==5){
				$sumaP += $value['total']+$value['multa'];
			}else if($value['modopago']==6){
				$sumaM += $value['total']+$value['multa'];
			}else if($value['modopago']==7){
				$sumaH += $value['total']+$value['multa'];
			}else if($value['modopago']==8){
				$sumaT += $value['total']+$value['multa'];
			}else{
				$sumaV += $value['total']+$value['multa'];
			}
		}

		$utilidad=$sumaV-$sumaG;
		$html .= '<div style="border: 1px solid #222;background-color: #00FFFF;border-radius:20px;">';
		$html .='<H6>VENTAS: '.number_format($sumaV).'</H6>';
		$html .='<H6>GASTOS: '.number_format($sumaG).'</H6>';
		$html .='<H6>UTILIDAD: '.number_format($utilidad).'</H6>';
		$html .='<H6>EFECTIVO: '.number_format($sumaE).'</H6>';
		$html .='<H6>CREDITO: '.number_format($sumA).'</H6>';
		$html .='<H6>NEQUI: '.number_format($sumaN).'</H6>';
		$html .='<H6>DAVIPLATA: '.number_format($sumaD).'</H6>';
		$html .='<H6>PSE: '.number_format($sumaP).'</H6>';
		$html .='<H6>MERCADOO PAGO: '.number_format($sumaM).'</H6>';
		$html .='<H6>CHEQUE: '.number_format($sumaH).'</H6>';
		$html .='<H6>TARJETA: '.number_format($sumaT).'</H6>';
		$html .='</div>';
	}
	print_r($html);
}
if (isset($_POST['nuevo'])) {
	$nombre= html_entity_decode($_POST['nombre'], ENT_QUOTES | ENT_HTML401, "UTF-8");;
	$valor=$_POST['valor'];
	$modopago=$_POST['modopago'];
	$pagacon=$_POST['pagacon1'];
	$cambio=$_POST['cambio'];

	$Object = new DateTime();
	$fechaActual=$Object->format("Y-m-d H:i:s");
	$modo=Modopago::buscaridModopago($modopago);
	if (empty($nombre)||empty($valor)) {
		print_r("NO");
	}else{
		Entrada::crearExtra($modopago,$pagacon,$cambio,$nombre,$valor,$_SESSION['usuario']['idUsuario']);
		$nombre_impresora=Impresora::nombre();




		$connector = new WindowsPrintConnector($nombre_impresora);
		$printer = new Printer($connector);


		$printer->setJustification(Printer::JUSTIFY_CENTER);

		$logotipo=Negocio::buscarId($_SESSION['usuario']['negocio']);
		try{
			$logo = EscposImage::load($logotipo->logo, false);
			$printer->bitImage($logo);
		}catch(Exception $e){}

		$printer->text($logotipo->nombre . "\n");
		$printer->text("DIR.".$logotipo->direccion . "\n");
		$printer->text("TEL.".$logotipo->telefono . "\n");
		$printer->text("NIT.".$logotipo->nit . "\n");
		$printer->text("============================" . "\n");
		$printer->setTextSize(4,2);
		$printer->text("DESCRPCION:\n");
		$printer->text("".$nombre."\n");
		$printer->setTextSize(1,1);
		$en=Entrada::consultarTodos();
		$entrada=max($en);
		$printer->text("CODIGO INGRESO = ".$entrada[0]['idEntrada']. "\n");
		$printer->text("FECHA INGRESO: ".$fechaActual . "\n\n");
		$printer->text("VALOR: ".number_format($valor) . "\n\n");
		$printer->text("MODO PAGO: ".$modo[0]['nombre'] . "\n");
		$printer->text("PAGA CON: $ ".number_format($pagacon) . "\n\n");
		$printer->text("SU CAMBIO: $ ".number_format($cambio) . "\n\n");
		$printer->text("============================" . "\n");

		$printer->text("La empresa no se responsabiliza por accesorios, ni por desastres naturales." . "\n");
		$printer->text("Por la perdida del resivo tiene un costo de $ 5.000." . "\n");
		$idBarras=$entrada[0]['idEntrada'];

		$printer->barcode($idBarras,Printer::BARCODE_CODE39);

		$printer->feed(6);


		$printer->cut();


		$printer->pulse();


		$printer->close();

	}
}
?>