
<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/entradaAdministrador.css">
<link rel="stylesheet" href="../../Resources/css/tabla.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<?php 
		include_once("../../Modelo/conexion.php");
		include_once("../../Modelo/Negocio.php");

		include_once("../../Modelo/Usuario.php");

		BD::crearInstancia();
		$negocio = Negocio::consultarTodos();
		$usuarios = Usuario::consultarTodos();
		$contadorNegocio = count($negocio);
		$contadorUsuario = count($usuarios);
		$Object = new DateTime();
		$Object->setTimezone(new DateTimeZone('America/Bogota'));
		$fechaActual = $Object->format("Y-m-d");
		?>
		<div class="row">
			<div class="col-sm-1"></div>
			<div class="col-sm-5">
				<input style="width:100%;" type="button" onclick="fecha();" value="Buscar Fecha" class="btn btn-warning">
			</div>
			<div class="col-sm-5">
				<input style="width:100%;" type="button" onclick="imprimirCierre();" value="Imprimir" class="btn btn-primary">
			</div>
			<div class="col-sm-1"></div>
		</div>
		<div class="row">
			<div class="col-sm-1"></div>
			<div id="divN" class="col-sm-3">
				<h3>EFECTIVO</h3>
				<br/>
				<h5 id="cantidadEfectivo"> <?php
				$cont=0;
				
				
				foreach ($venta as $key) {
					if ($key['modopago']==1) {
						$cont++;		
					}
					
					
				}
				echo $cont; ?></h5>
				<br/>
				<h5 id="valorEfectivo"> <?php $cont=0;
				
				
				foreach ($venta as $key) {
					if ($key['modopago']==1) {
						$cont+=$key['total']+$key['multa'];		 					
					}
					
				}
				echo "$ ".number_format($cont);?></h5>
			</div>
			<div id="divU" class="col-sm-3">
				<h3> INGRESOS MES</h3>
				<br/>
				<h5 id="cantidadCredito"> <?php $cont=0;
				
				foreach ($venta as $key) {
					if ($key['tarifa']==7 || $key['tarifa']==8) {
						$cont++;
					}

					
				}
				echo $cont;?></h5>
				<br/>
				<h5 id="valorCredito"> <?php $cont=0;
				/*foreach ($detalle as $key) {
					
						$cont+=$key['abono'];		 					
					
					}*/
				//echo "$ ".number_format($cont); ?></h5>
			</div>
			<div id="divT" class="col-sm-4">
				<h3>NEQUI</h3>
				<br/>
				<h5 id="cantidadNequi"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==3) {
						$cont++;		
					}
					
					
				}
				echo $cont;?></h5>
				<br/>
				<h5 id="valorNequi"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==3) {
						$cont+=$key['total']+$key['multa'];		 					
					}
					
				}

				echo "$ ".number_format($cont); ?></h5>
			</div>
			<div class="col-sm-1"></div>
		</div>
		<div class="row">
			<div class="col-sm-1"></div>
			<div id="divT" class="col-sm-3">
				<h3>DAVIPLATA</h3>
				<br/>
				<h5 id="cantidadDaviplata"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==4) {
						$cont++;	 					
					}
					
				}

				echo $cont;?></h5>
				<br/>
				<h5 id="valorDaviplata"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==4) {
						$cont+=$key['total']+$key['multa'];		 					
					}

				}
				
				echo "$ ".number_format($cont); ?></h5>
			</div>
			<div id="divN" class="col-sm-3">
				<h3>PSE</h3>
				<br/>
				<h5 id="cantidadPse"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==5) {
						$cont++;	 					
					}
					
				}
				
				echo $cont;?></h5>
				<br/>
				<h5 id="valorPse"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==5) {
						$cont+=$key['total']+$key['multa'];		 					
					}

				}
				echo "$ ".number_format($cont); ?></h5>
			</div>
			<div id="divU" class="col-sm-4">
				<h3>MERCADO PAGO</h3>
				<br/>
				<h5 id="cantidadMercado"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==6) {
						$cont++;	 					
					}

				}
				echo $cont;?></h5>
				<br/>
				<h5 id="valorMercado"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==6) {
						$cont+=$key['total']+$key['multa'];		 					
					}

				}
				
				echo "$ ".number_format($cont); ?></h5>
			</div>
			<div class="col-sm-1"></div>
		</div>
		<div class="row">
			<div class="col-sm-1"></div>
			<div id="divU" class="col-sm-3">
				<h3>CHEQUE</h3>
				<br/>
				<h5 id="cantidadCheque"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==7) {
						$cont++;		 					
					}

				}
				
				echo $cont;?></h5>
				<br/>
				<h5 id="valorCheque"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==7) {
						$cont+=$key['total']+$key['multa'];		 					
					}

				}
				
				echo "$ ".number_format($cont); ?></h5>
			</div>

			<div id="divT" class="col-sm-3">
				<h3>TERJETA</h3>
				<br/>
				<h5 id="cantidadTargeta"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==8) {
						$cont++; 					
					}

				}
				
				echo $cont;?></h5>
				<br/>
				<h5 id="valorTargeta"> <?php $cont=0;
				foreach ($venta as $key) {
					if ($key['modopago']==8) {
						$cont+=$key['total']+$key['multa'];		 					
					}

				}
				
					echo "$ ".number_format($cont); ?></h5>
				</div>
				<div id="divT" class="col-sm-4">
					<h3>GASTOS</h3>
					<br/>
					<h5 id="cantidadGasto"> <?php $cont=0;
					foreach ($gasto as $key) {

						$cont++;		 					

					}
					echo $cont;?></h5>
					<br/>
					<h5 id="valorGasto"> <?php $cont=0;
					foreach ($gasto as $key) {

						$cont+=$key['valor'];		 					

					}
					echo "$ ".number_format($cont); ?></h5>
				</div>
				<div class="col-sm-1"></div>
			</div>

		</div>
		<div class="col-sm-1"></div>
	</div>
	<script type="text/javascript">
		function imprimirCierre(){
			var cantidadEfectivo = document.getElementById("cantidadEfectivo").innerHTML;
			var valorEfectivo=document.getElementById("valorEfectivo").innerHTML;
			var cantidadCredito = document.getElementById("cantidadCredito").innerHTML;
			var valorCredito=document.getElementById("valorCredito").innerHTML;
			var cantidadNequi = document.getElementById("cantidadNequi").innerHTML;
			var valorNequi=document.getElementById("valorNequi").innerHTML;
			var cantidadDaviplata = document.getElementById("cantidadDaviplata").innerHTML;
			var valorDaviplata=document.getElementById("valorDaviplata").innerHTML;
			var cantidadPse = document.getElementById("cantidadPse").innerHTML;
			var valorPse=document.getElementById("valorPse").innerHTML;
			var cantidadMercado = document.getElementById("cantidadMercado").innerHTML;
			var valorMercado=document.getElementById("valorMercado").innerHTML;
			var cantidadCheque = document.getElementById("cantidadCheque").innerHTML;
			var valorCheque=document.getElementById("valorCheque").innerHTML;
			var cantidadTargeta = document.getElementById("cantidadTargeta").innerHTML;
			var valorTargeta=document.getElementById("valorTargeta").innerHTML;
			var cantidadGasto = document.getElementById("cantidadGasto").innerHTML;
			var valorGasto=document.getElementById("valorGasto").innerHTML;

			$.ajax({
				url: 'ticketCierre.php',
				type: "POST",
				async:true,
				data:{cantidadEfectivo:cantidadEfectivo,valorEfectivo:valorEfectivo,cantidadCredito:cantidadCredito,valorCredito:valorCredito,cantidadNequi:cantidadNequi,valorNequi:valorNequi,cantidadDaviplata:cantidadDaviplata,valorDaviplata:valorDaviplata,cantidadPse:cantidadPse,valorPse:valorPse,cantidadMercado:cantidadMercado,valorMercado:valorMercado,cantidadCheque:cantidadCheque,valorCheque:valorCheque,cantidadTargeta:cantidadTargeta,valorTargeta:valorTargeta,cantidadGasto:cantidadGasto,valorGasto:valorGasto},
				beforeSend: function(){

				},
				success: function(response){
					if (response == "NO") {
						const dataconst="No hay datos";
					}else{
						//const info = $.parseJSON(response);
					//ya convertido en JSON
						//console.log(info);
					//alert("EL DETALLE "+info);

					//limpiarCarro();
						//window.location="?controlador=cierre&accion=inicioVendedor&dive=l4";

					}
				},
				error:function(error){
					console.log(error);
				}
			});
		//alert(cantidadEfectivo);
		//alert(valorEfectivo);
		}
		function fecha(){
			Swal.fire({
				html:'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label style="background-color:#256;">BUSCAR FECHA</label></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><div class="row"><div class="col-sm-8"><input type="date" id="final"  name="nacimiento" class="sm-form-control"></div><div class="col-sm-4"><input type="button" style="width:100%" name="buscar" id="buscar" class="btn btn-success" value="..." onclick="buscarVentaFechaId();"/></div></div></div><div class="col-sm-1"></div></div></br><div class="row"><div id="ventaid"></div></div></br>',

				showConfirmButton:false,
				showCancelButton:false,
			});
		}
		function buscarVentaFechaId(){
			var fechaBuscarCierre= document.getElementById("final").value;
		//alert(fecha);
			$.ajax({
				url:'ajax.php',
				type:'POST',
				dataType:'html',
				async:true,
				data:{fechaBuscarCierre:fechaBuscarCierre},
			}).done(function(respuesta){

				if (respuesta==="NO") {
					alert("NO HAY PRODUCTOS");
				}else{
					$("#ventaid").html(respuesta);
				}
			}).fail(function(){
				console.log("error");
			});
		}
	</script>