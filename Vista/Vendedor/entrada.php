<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/entradaVendedor.css">
<link rel="stylesheet" href="../../Resources/css/tablalarga.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<?php
		include_once("../../Modelo/conexion.php");
		include_once("../../Modelo/Negocio.php");
		include_once("../../Modelo/Usuario.php");
		include_once("../../Modelo/Tarifa.php");
		include_once("../../Modelo/Modopago.php");
		include_once("../../Modelo/Entrada.php");

		$Object = new DateTime();
		$Object->setTimezone(new DateTimeZone('America/Bogota'));
		$fechaActual = $Object->format("Y-m-d");

		BD::crearInstancia();
		$carrito = [];
		$modopago = Modopago::consultarTodos();
		$negocio = Negocio::consultarTodos();
		$usuarios = Usuario::consultarTodos();
		$contadorNegocio = count($negocio);
		$contadorUsuario = count($usuarios);
		$contador = 0;
		$tarifa = Tarifa::consultarTodosInner();
		$entrada = Entrada::buscarUsuarioDia($_SESSION['usuario']['idUsuario'], $fechaActual);


		?>
		<div class="row">
			<div id="divN" class="col-sm-12">
				<h1>ENTRADA</h1>
				<hr>
				<input id="codigoBarras" onclick="salida()" type="submit" class="btn btn-info" value="F7 SALIDA">
				<input id="buscarPlaca" onclick="perdida()"  type="submit" class="btn btn-warning"  value="F2 Perdida Tiket" >
				<!--<input id="buscarPlaca" onclick="perdida1()"  type="submit" class="btn btn-primary"  value="F4 Placa sin multa" >-->
				</br>
				</br>

				<?php foreach ($tarifa as $pro) {

					if ($pro['tipotarifa'] == 2) {

				?>

						<input type='submit' onclick="entrada(<?php echo $pro['idTarifa'] ?>)" name="btnImg" value="<?php echo $pro['nombre'] ?>" style='width:150px; height:150px;background-image: url("<?php echo $pro['imagen']	 ?>");background-size: cover;font-weight:bold;color:#F4F6F6;text-shadow: -2px -2px 1px #000;'>


				<?php } else {
					}
				} ?>

				<br />
			</div>


		</div>

	</div>
	<div class="col-sm-1"></div>

</div>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<div class="row">

			<div class="col-sm-12" style="background-color: #222; border-radius:10px;color:#fff;">

			</div>

		</div>

	</div>
</div>
<div class="col-sm-1"></div>
</div>



<script>
	document.onkeydown = tecla;

	function tecla() {
		var key = window.event.keyCode;

		if (window.event && window.event.keyCode == 118) {
			window.event.keyCode = 0;
			salida();

		} else if (window.event && window.event.keyCode == 113) {
			window.event.keyCode = 0;
			perdida();
		} else if (window.event && window.event.keyCode == 13) {
			window.event.keyCode = 0;

			var selectD = document.getElementById("btnTiket");
			var entradaD = document.getElementById("btnAceptar");

			if (selectD) {
				selectD.click();
			} else if (entradaD) {
				entradaD.click();
			}


		}
	}
	document.addEventListener("input", function(e) {
		if (e.isTrusted && e.target && e.target.tagName === "INPUT" && e.target.type === "text") {
			e.target.value = e.target.value.toUpperCase();
		}
	});


	function entrada(id) {
		if (id == 11) {
			Swal.fire({
				html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">NUEVO</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Descripcion: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="nombre" id="nombre" placeholder="Descripcion" required="true" autocomplete="off"><br/></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Valor: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="valor" id="valor" placeholder="Valor" onkeyup="enviarValor()" required="true" autocomplete="off"></div><div class="col-sm-1"></div></div></br>' +
					'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
					'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																										if ($value['idModopago'] != 2) { ?>' +

					'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
					'<?php }
																																									} ?>' +
					'</select>' +

					'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="0" style="text-align:center;"  onkeyup="cambio2()");" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +
					'<div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Crear" onclick="crearNuevo()"></div><div class="col-sm-5"><a href="?controlador=usuario&accion=inicio&dive=l2" style="width:100%" class="btn btn-success" >Volver</a></div><div class="col-sm-1"></div>',

				showConfirmButton: false
			});
		} else {
			swal.fire({
				html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-8"><input type="hidden" id="txtId" value="' + id + '"  class="form-control"/><input type="text" id="placa" style="font-size:40px;"  placeholder="Placa" oninput="this.value = this.value.toUpperCase()" onkeypress="tecla()" autocomplete="off" class="form-control"/><input type="text" id="nombre" style="font-size:40px;"  placeholder="Nombre" oninput="this.value = this.value.toUpperCase()" autocomplete="off" class="form-control"/><input type="text" id="apartamento" oninput="this.value = this.value.toUpperCase()" style="font-size:40px;"  placeholder="Apartamento"  autocomplete="off" class="form-control"/><input type="text" id="torre" style="font-size:40px;" oninput="this.value = this.value.toUpperCase()" placeholder="Torre" onkeypress="tecla()" autocomplete="off" class="form-control"/></div><div class="col-sm-2"><input type="submit" onclick="realizarEntrada()" id="btnAceptar" class="btn btn-primary" value="OK" style="font-size:40px;"/></div><div class="col-sm-1"></div></div>',
				showConfirmButton: false
			});
		}




	}

	function crearNuevo() {
		var nuevo = "";
		var nombre = document.getElementById("nombre").value;
		var valor = document.getElementById("valor").value;
		var modopago = document.getElementById("modopago").value;
		var pagacon1 = document.getElementById("abono1").value;
		var cambio = document.getElementById("cambio").value;

		$.ajax({
			url: 'ajax.php',
			type: 'POST',
			async: true,
			data: {
				nuevo: nuevo,
				nombre: nombre,
				valor: valor,
				pagacon1: pagacon1,
				modopago: modopago,
				cambio: cambio
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {

					swal.fire({
						html: '<H2>No se pudo ingresar el valor</H2>',
					});

				} else {



					swal.close();



				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function realizarEntrada() {
		var id = document.getElementById("txtId").value;
		var placa = document.getElementById("placa").value;
		var nombre = document.getElementById("nombre").value;
		var apartamento = document.getElementById("apartamento").value;
		var torre = document.getElementById("torre").value;
		var entrada = "";
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				entrada: entrada,
				id: id,
				placa: placa,
				nombre: nombre,
				apartamento: apartamento,
				torre: torre
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					swal.fire({
						html: '<H2>NO Existe INGRESO</H2>',
					});
				} else if (response == 'INGRESO') {
					swal.fire({
						html: '<H2>NO HA SALIDO</H2>',
					});
				} else if (response == 'NO EXISTE') {
					swal.fire({
						html: '<H2>TIENE QUE CREAR AL USUARIO CON EL VEHICULO</H2>',
					});
				} else if (response == "NO HA SALIDO") {
					swal.fire({
						html: '<H2>EL VEHICULO NO HA SALIDO</H2>',
					});
				} else {
					swal.close();
				}



			},
			error: function(error) {
				console.log(error);
			}
		});


	}

	function salida() {

		swal.fire({
			html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-8"><input type="text" id="tiket" style="font-size:40px;" onkeypress="tecla()" placeholder="Tiket" autocomplete="off" class="form-control"/></div><div class="col-sm-2"><input type="submit" onclick="buscarTiket()" id="btnTiket" class="btn btn-primary" value="OK" style="font-size:40px;"/></div><div class="col-sm-1"></div></div>',
			showConfirmButton: false
		});
	}

	function buscarPlaca() {
		swal.fire({
			html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-8"><input type="text" id="placa" style="font-size:40px;" onkeypress="tecla()"  placeholder="Placa" autocomplete="off" class="form-control"/></div><div class="col-sm-2"><input type="submit" onclick="realizarEntrada()" id="btnAceptar" class="btn btn-primary" value="OK" style="font-size:40px;"/></div><div class="col-sm-1"></div></div>',
			showConfirmButton: false
		});
	}

	function perdida() {
		swal.fire({
			html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-8"><input type="text" id="placa" style="font-size:40px;" onkeypress="tecla()"  placeholder="Placa" autocomplete="off" class="form-control"/></div><div class="col-sm-2"><input type="submit" onclick="buscarTiketPerdido()" id="btnAceptar" class="btn btn-primary" value="OK" style="font-size:40px;"/></div><div class="col-sm-1"></div></div>',
			showConfirmButton: false
		});
	}

	function perdida1() {
		swal.fire({
			html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-8"><input type="text" id="placa" style="font-size:40px;" onkeypress="tecla()"  placeholder="Placa" autocomplete="off" class="form-control"/></div><div class="col-sm-2"><input type="submit" onclick="buscarTiketPerdido1()" id="btnAceptar" class="btn btn-primary" value="OK" style="font-size:40px;"/></div><div class="col-sm-1"></div></div>',
			showConfirmButton: false
		});
	}

	function buscarTiketPerdido() {
		var id1 = document.getElementById("placa").value;
		$.ajax({
			url: 'ajax.php',
			type: 'POST',
			async: true,
			data: {
				perdida: id1
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {

					swal.fire({
						html: '<H2>NO Existe INGRESO</H2>',
					});
				} else if (response == "SALIO") {
					swal.fire({
						html: '<H2>El vehiculo ya salio</H2>',
					});
				} else {

					//imprimo el valor del php
					console.log(response);
					const info = $.parseJSON(response);
					//alert(info.tarifa);
					//var total = info.totalCobro+info.multa;
					var total = info.totalCobro + info.multa;
					if (info.tarifa == 1) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MULTA: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="multa"><input type="hidden" name="multa" id="multa" value="' + info.multa + '">$ ' + info.multa + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL A PAGAR: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="totalpagar" id="totalpagar">$ ' + total + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TIEMPO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Minutos</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + total + '" style="text-align:center;"  onkeyup="cambio1(' + total + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresionPerdida(' + info.id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 2) {

						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MULTA: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="multa"><input type="hidden" name="multa" id="multa" value="' + info.multa + '">$ ' + info.multa + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL A PAGAR: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="totalpagar" id="totalpagar">$ ' + total + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TIEMPO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Horas</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + total + '" style="text-align:center;"  onkeyup="cambio1(' + total + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresionPerdida(' + info.id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 3) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MULTA: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="multa"><input type="hidden" name="multa" id="multa" value="' + info.multa + '">$ ' + info.multa + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL A PAGAR: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="totalpagar" id="totalpagar">$ ' + total + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TIEMPO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Dias</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + total + '" style="text-align:center;"  onkeyup="cambio1(' + total + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresionPerdida(' + info.id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 5) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dias</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 6) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dia</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',

						});
					}

				}




			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function buscarTiketPerdido1() {
		var id1 = document.getElementById("placa").value;
		$.ajax({
			url: 'ajax.php',
			type: 'POST',
			async: true,
			data: {
				perdida1: id1
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {

					swal.fire({
						html: '<H2>NO Existe INGRESO</H2>',
					});
				} else if (response == "SALIO") {
					swal.fire({
						html: '<H2>El vehiculo ya salio</H2>',
					});
				} else {

					//imprimo el valor del php
					console.log(response);
					const info = $.parseJSON(response);
					//alert(info.tarifa);
					//var total = info.totalCobro+info.multa;
					var total = info.totalCobro + info.multa;
					if (info.tarifa == 1) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL A PAGAR: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="totalpagar" id="totalpagar">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TIEMPO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Minutos</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + total + '" style="text-align:center;"  onkeyup="cambio1(' + total + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + info.id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 2) {

						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MULTA: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL A PAGAR: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="totalpagar" id="totalpagar">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TIEMPO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Horas</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + total + '" style="text-align:center;"  onkeyup="cambio1(' + total + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresionPerdida(' + info.id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 3) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MULTA: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL A PAGAR: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="totalpagar" id="totalpagar">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TIEMPO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Dias</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + total + '" style="text-align:center;"  onkeyup="cambio1(' + total + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresionPerdida(' + info.id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 5) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dias</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 6) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dia</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',

						});
					}

				}




			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function crearVentaImpresion(val) {
		var modopago = document.getElementById("modopago").value;
		var pagacon = document.getElementById("abono1").value;
		var cambio = document.getElementById("cambio").value;
		var minutos = document.getElementById("totalminutos").value;
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				pagacon: pagacon,
				modopago: modopago,
				cambio: cambio,
				idTiket: val,
				minutos: minutos
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					const dataconst = "No hay datos";
				} else {
					swal.close();
					//location.reload(true);
					//document.getElementById("codigoBarras").focus();

					//const info = $.parseJSON(response);
					//ya convertido en JSON
					//console.log(info);
					//alert("EL DETALLE "+info);

					//limpiarCarro();
					//window.location="?controlador=detalleventa&accion=inicio&dive=l2";

				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function crearVenta(val) {
		var modopago = document.getElementById("modopago").value;
		var pagacon = document.getElementById("abono1").value;
		var cambio = document.getElementById("cambio").value;
		var minutos = document.getElementById("totalminutos").value;
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				pagacon1: pagacon,
				modopago: modopago,
				cambio: cambio,
				idTiket: val,
				minutos: minutos
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					const dataconst = "No hay datos";
				} else {
					swal.close();
					//location.reload(true);
					//document.getElementById("codigoBarras").focus();

					//const info = $.parseJSON(response);
					//ya convertido en JSON
					//console.log(info);
					//alert("EL DETALLE "+info);

					//limpiarCarro();
					//window.location="?controlador=detalleventa&accion=inicio&dive=l2";

				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function buscarTiket() {
		var id = document.getElementById("tiket").value;
		$.ajax({
			url: 'ajax.php',
			type: 'POST',
			async: true,
			data: {
				codigo: id
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					//const dataconst="No hay datos";
					swal.fire({
						html: '<H2>NO Existe INGRESO</H2>',
					});
				} else if (response == "SALIO") {
					swal.fire({
						html: '<H2>El vehiculo ya salio</H2>',
					});
				} else {


					console.log(response);
					const info = $.parseJSON(response);


					if (info.tarifa == 1) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.valorCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL MINUTOS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Minutos</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.valorCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.valorCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<hr><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 2) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL TIEMPO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Horas</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<hr><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 3) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Dias</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<hr><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 4) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dia</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<hr><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 5) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dia</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresionMes(' + id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 6) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dia</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaMes(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresionMes(' + id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',

						});
					}
				}
			},
			error: function(error) {
				console.log(error);
			}
		});

	}

	function buscarTiket1(id) {

		$.ajax({
			url: 'ajax.php',
			type: 'POST',
			async: true,
			data: {
				codigo: id
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					//const dataconst="No hay datos";
					swal.fire({
						html: '<H2>NO Existe INGRESO</H2>',
					});
				} else if (response == "SALIO") {
					swal.fire({
						html: '<H2>El vehiculo ya salio</H2>',
					});
				} else {


					console.log(response);
					const info = $.parseJSON(response);


					if (info.tarifa == 1) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.valorCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL MINUTOS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Minutos</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.valorCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.valorCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<hr><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 2) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL TIEMPO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Horas</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<hr><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 3) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' Dias</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<hr><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 4) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dia</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="placa" id="placa">PLACA: ' + info.placa + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<hr><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresion(' + id + ')" class="btn btn-success" value="Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 5) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dia</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVenta(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresionMes(' + id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',


						});
					} else if (info.tarifa == 6) {
						Swal.fire({
							html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">TOTAL A COBRAR</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h4 name="total" id="total">$ ' + info.totalCobro + '</h4></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>TOTAL DIAS: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" id="totalminutos" value="' + info.totalminuto + '"/> <h2>' + info.totalminuto + ' dia</h2></div><div class="col-sm-1"></div></div></br>' +
								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>MODO DE PAGO: </h3></div><div class="col-sm-1"></div></div><div class="col-sm-1"></div></div><br/>' +
								'<select name="modopago" id="modopago" class="form-select form-select-lg mb-3" onchange="selectCredito()" aria-label=".form-select-lg example"><?php foreach ($modopago as $key => $value) {
																																													if ($value['idModopago'] != 2) { ?>' +

								'<option value="<?php echo $value['idModopago'] ?>"><?php echo $value['nombre'] ?></option>' +
								'<?php }
																																												} ?>' +
								'</select>' +

								'<div id="esconder"><div class="row" ><div class="col-sm-1"></div><div class="col-sm-10"><h3>PAGA CON: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="' + info.totalCobro + '" style="text-align:center;"  onkeyup="cambio(' + info.totalCobro + ');" autocomplete="true" onClick="this.select()" type="text" name="abono1" id="abono1" placeholder="Paga con" ></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>CAMBIO: </h3></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" class="form-control" name="cambio" id="cambio" style="text-align:center;" value="0.0" readonly></div></div></div></br>' +

								'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" onclick="crearVentaMes(' + id + ')" class="btn btn-primary" value="Guardar"><input type="submit" onclick="crearVentaImpresionMes(' + id + ')" class="btn btn-success" value="Guardar Imprimir"></div><div class="col-sm-1"></div></div>',

							showConfirmButton: false,
							showCancelButton: false,
							cancelButtonText: 'Cancelar',

						});
					}
				}
			},
			error: function(error) {
				console.log(error);
			}
		});

	}

	function cambiarMinuto(minuto) {
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				minutocambio: minuto
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					const dataconst = "No hay datos";
				} else {

					//location.reload(true);
					//document.getElementById("codigoBarras").focus();

					const info = $.parseJSON(response);
					buscarTiket1(info);
					//ya convertido en JSON
					//console.log(info);
					//alert("EL DETALLE "+info);

					//limpiarCarro();
					//window.location="?controlador=detalleventa&accion=inicio&dive=l2";

				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function cambiarHora(hora) {
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				horacambio: hora
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					const dataconst = "No hay datos";
				} else {
					const info = $.parseJSON(response);
					buscarTiket1(info);

				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function cambiarDia(dia) {
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				diacambio: dia
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					const dataconst = "No hay datos";
				} else {
					const info = $.parseJSON(response);
					buscarTiket1(info);

				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function crearVentaImpresionPerdida(val) {

		var modopago = document.getElementById("modopago").value;
		var pagacon = document.getElementById("abono1").value;
		var cambio = document.getElementById("cambio").value;
		var minutos = document.getElementById("totalminutos").value;
		var multa = document.getElementById('multa').value;
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				pagaconperdida: pagacon,
				modopago: modopago,
				cambio: cambio,
				idTiket: val,
				minutos: minutos,
				multa: multa
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					const dataconst = "No hay datos";
				} else {
					swal.close();
					//location.reload(true);
					//document.getElementById("codigoBarras").focus();

					//const info = $.parseJSON(response);
					//ya convertido en JSON
					//console.log(info);
					//alert("EL DETALLE "+info);

					//limpiarCarro();
					//window.location="?controlador=detalleventa&accion=inicio&dive=l2";

				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function crearVentaImpresionMes(val) {
		var modopago = document.getElementById("modopago").value;
		var pagacon = document.getElementById("abono1").value;
		var cambio = document.getElementById("cambio").value;
		var minutos = document.getElementById("totalminutos").value;

		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				pagacon: pagacon,
				modopago: modopago,
				cambio: cambio,
				idTiket: val,
				minutos: minutos
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					const dataconst = "No hay datos";
				} else {
					swal.close();
					//location.reload(true);
					//document.getElementById("codigoBarras").focus();

					//const info = $.parseJSON(response);
					//ya convertido en JSON
					//console.log(info);
					//alert("EL DETALLE "+info);

					//limpiarCarro();
					//window.location="?controlador=detalleventa&accion=inicio&dive=l2";

				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function cambio(val) {

		var pago = document.getElementById("abono1").value;
		var resultado = pago - val;
		document.getElementById("cambio").value = resultado;


	}

	function cambio1(val) {

		var pago = document.getElementById("abono1").value;
		var resultado = pago - val;
		document.getElementById("cambio").value = resultado;


	}

	function cambio2() {
		var val = document.getElementById("valor").value;
		var pago = document.getElementById("abono1").value;
		var resultado = pago - val;
		document.getElementById("cambio").value = resultado;


	}

	function enviarValor() {
		var val = document.getElementById("valor").value;
		var pago = document.getElementById("abono1").value = val;
	}

	function selectCredito() {
		var select = document.getElementById("modopago").value
		if (select == 1) {
			document.getElementById("esconder").style.display = "block";

		} else {
			document.getElementById("esconder").style.display = "none";

		}
	}

	function cajon() {
		var cajon = "z";
		//alert(cajon);
		$.ajax({
			url: 'cajon.php',
			type: "POST",
			async: true,
			data: {
				cajon: cajon
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "NO") {
					const dataconst = "No hay datos";
				} else {


					window.location = "?controlador=detalleventa&accion=inicio&dive=l2";

				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}
	/*function facturarSalida(){
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async:true,
			data:{imprimir:},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "NO") {
					const dataconst="No hay datos";
				}else{


					window.location="?controlador=detalleventa&accion=inicio&dive=l2";

				}
			},
			error:function(error){
				console.log(error);
			}
		});
	}*/
</script>