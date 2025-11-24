
<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/entradaAdministrador.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<?php 
		include_once("../../Modelo/conexion.php");
		include_once("../../Modelo/Negocio.php");
		include_once("../../Modelo/Usuario.php");
		include_once("../../Modelo/Entrada.php");
		include_once("../../Modelo/Detalleentrada.php");
		
		BD::crearInstancia();
		$Object = new DateTime();
		$Object->setTimezone(new DateTimeZone('America/Bogota'));
		$fechaActual = $Object->format("Y-m-d");
		$anio=$Object->format("Y");
		$mes=$Object->format("m");
		$negocio = Negocio::consultarTodos();
		$usuarios = Usuario::consultarTodos();
		$contadorNegocio = count($negocio);
		$contadorUsuario = count($usuarios);
		$entrada=Entrada::buscarFecha($fechaActual);
		$salida=Entrada::buscarFechaSalida($fechaActual);
		$detalleEntrada=Detalleentrada::buscarFecha($fechaActual);
		$detalleSalida=Detalleentrada::buscarFechaSalida($fechaActual);
		$contadorEntrada=count($entrada);
		$ventaDia=0;
		$contadorVehiculos=0;
		$contadorVehiculos1=0;
		$sumMes=0;
		?>
		<div class="row">
			<div class="col-sm-1"></div>
			<div id="divN" class="col-sm-3"> 
				<h1>VENTAS DIA</h1>
				<br/>
				<h3> <?php
				
				foreach ($entrada as $key => $value) {
					$ventaDia+=$value['total']+$value['multa'];
				}

				echo "$ ".number_format($ventaDia);
			?></h3>
		</div>
		<div id="divU" class="col-sm-3">
			<h1>USUARIOS</h1>
			<br/>
			<h3> <?php

			echo Usuario::contarUsuario($_SESSION['usuario']['negocio']); ?></h3>
			
		</div>
		<div id="divT" class="col-sm-4">
			<h1>VEHICULOS INGRESO DIA</h1>
			<br/>
			<h3> <?php 
			foreach ($entrada as $key => $value) {
				if ($value['tarifa']==7 || $value['tarifa']==8) {

				}else{
					$contadorVehiculos+=1;
					
				}
			}
			
			
			foreach ($detalleEntrada as $key => $value) {
				$contadorVehiculos+=1;
				//echo "</br>".$value['entrada'];
			}
			echo $contadorVehiculos;
			//echo Producto::contarProducto(); ?></h3>
		</div>
		<div class="col-sm-1"></div>
	</div>
	<div class="row">
		<div class="col-sm-1"></div>

		<div id="divN" class="col-sm-3">
			<h1>VENTAS MES</h1>
			<br/>
			<h3> <?php
			$mesEntrada=Entrada::buscarMes($anio,$mes);

			foreach ($mesEntrada as $key => $value) {
				$sumMes+=$value['total']+$value['multa'];
			}
			/*$fechaA= date('Y');
			$fechaM= date('m');
			$fechaMF= date('m')+1;
			$suma=0;
			$det=0;
			$total=Venta::fechas($fechaA."-".$fechaM,$fechaA."-".$fechaMF);
			$detalleC=Detallecredito::fechas($fechaA."-".$fechaM,$fechaA."-".$fechaMF);
			foreach ($total as $key => $value) {
				if ($value['modopago']==2) {
					
				}else{
					$suma+=$value['total'];
				}
			}
			foreach ($detalleC as $key => $value) {
				$det+=$value['abono'];
			}*/
			echo "$ ".number_format($sumMes); ?></h3>
		</div>
		<div id="divL" class="col-sm-4">
			<h1>VEHICULO SALIDA DIA</h1>
			<br/>
			<h3> <?php 

			foreach ($salida as $key => $value) {
				if ($value['tarifa']==7 || $value['tarifa']==8) {

				}else{
					$contadorVehiculos1+=1;
					//echo "</br>".$value['tarifa'];
				}
			}
			foreach ($detalleSalida as $key => $value) {
				$contadorVehiculos1+=1;
			}
			echo $contadorVehiculos1;
			 //echo Producto::stok(); ?></h3>
			</div>
			<div class="col-sm-1"></div>
		</div>
	</div>
	<div class="col-sm-1"></div>
</div>
<script>
	setTimeout(refrescar, 10000);
	function refrescar(){
    //Actualiza la página
		location.reload();
	}
</script>