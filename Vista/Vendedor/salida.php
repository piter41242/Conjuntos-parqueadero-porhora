<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/entradaVendedor.css">
<link rel="stylesheet" href="../../Resources/css/tablalarga.css">


<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<label>ENTRADAS Y SALIDAS
		</label>
	</div>
	<div class="col-sm-1"></div>

</div>
<br />
<!--<div class="row">
	<div class="col-sm-1"></div>	
	<div class="col-sm-10">
		<a name="" id="" class="btn btn-success" onclick="crear()" role="button">Agregar Gasto</a>
		<hr>
	</div>
	<div class="col-sm-1"></div>
</div>-->

<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<table class="table">
			<thead class="table-primary">
				<tr>
					<th>ID</th>
					<th>FECHA ENTRADA</th>
					<th>FECHA SALIDA</th>
					<th>PLACA</th>
					<th>TARIFA</th>
					<th>VALOR</th>
					<th>MULTA</th>
					<th>TOTAL</th>
					<th>USUARIO</th>
					<th>NOMBRE</th>
					<th>APTO</th>
					<th>TORRE</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<form method="POST">
					<?php foreach ($entrada as $us) {
						$total = $us['total'] + $us['multa'];

						if ($us['tarifa'] == 7 || $us['tarifa'] == 8) { ?>

							<tr class="table-dark">
								<td data-titulo="ID:"><?php echo $us['idEntrada'] ?></td>
								<td data-titulo="FECHA ENTRADA:"><?php echo $us['fechaInicio'] ?></td>
								<td data-titulo="FECHA SALIDA:"><?php echo $us['fechaFin'] ?></td>
								<td data-titulo="PLACA:"><?php echo $us['placa'] ?></td>
								<td data-titulo="TARIFA:"><?php echo $us['nombreTarifa'] ?></td>
								<td data-titulo="VALOR:"><?php
															echo number_format($us['total']) ?></td>
								<td data-titulo="MULTA:"><?php
															echo number_format($us['multa']) ?></td>
								<td data-titulo="TOTAL:"><?php
															echo number_format($total) ?></td>
								<td data-titulo="USUARIO:"><?php

															echo $us['nombreUsuario'] ?></td>
								<td data-titulo="NOMBRE:"><?php

															echo $us['nombreEntrada'] ?></td>
								<td data-titulo="APTO:"><?php

														echo $us['apartamento'] ?></td>
								<td data-titulo="TORRE:"><?php

															echo $us['torre'] ?></td>
								<td><a class="btn btn-primary icon-printer" onclick="imprimirCopia(<?php echo $us['idEntrada'] ?>)"></a></td>

							</tr>
							<?php } else {
							if ($us['total'] == 0 || $us['total'] == '' || $us['total'] == null) { ?>
								<tr class="table-danger">
									<td data-titulo="ID:"><?php echo $us['idEntrada'] ?></td>
									<td data-titulo="FECHA ENTRADA:"><?php echo $us['fechaInicio'] ?></td>
									<td data-titulo="FECHA SALIDA:"><?php echo $us['fechaFin'] ?></td>
									<td data-titulo="PLACA:"><?php echo $us['placa'] ?></td>
									<td data-titulo="TARIFA:"><?php echo $us['nombreTarifa'] ?></td>
									<td data-titulo="VALOR:"><?php
																echo number_format($us['total']) ?></td>
									<td data-titulo="MULTA:"><?php
																echo number_format($us['multa']) ?></td>
									<td data-titulo="TOTAL:"><?php
																echo number_format($total) ?></td>
									<td data-titulo="USUARIO:"><?php

																echo $us['nombreUsuario'] ?></td>
									<td data-titulo="NOMBRE:"><?php

																echo $us['nombreEntrada'] ?></td>
									<td data-titulo="APTO:"><?php

															echo $us['apartamento'] ?></td>
									<td data-titulo="TORRE:"><?php

																echo $us['torre'] ?></td>
									<td><a class="btn btn-primary icon-printer" onclick="imprimirCopia(<?php echo $us['idEntrada'] ?>)"></a></td>

								</tr>
							<?php } else { ?>

						<?php }
						}

						?>







					<?php } ?>
					<?php foreach ($salida as $us) { ?>
						<tr class="table-info">
							<td data-titulo="ID:"><?php echo $us['idEntrada'] ?></td>
							<td data-titulo="FECHA ENTRADA:"><?php echo $us['fechaInicio'] ?></td>
							<td data-titulo="FECHA SALIDA:"><?php echo $us['fechaFin'] ?></td>
							<td data-titulo="PLACA:"><?php echo $us['placa'] ?></td>
							<td data-titulo="TARIFA:"><?php echo $us['nombreTarifa'] ?></td>
							<td data-titulo="VALOR:"><?php
														echo number_format($us['total']) ?></td>
							<td data-titulo="MULTA:"><?php
														echo number_format($us['multa']) ?></td>
							<td data-titulo="TOTAL:"><?php
														echo number_format($us['total'] + $us['multa']) ?></td>
							<td data-titulo="USUARIO:"><?php

														echo $us['nombreUsuario'] ?></td>
							<td data-titulo="NOMBRE:"><?php

														echo $us['nombreEntrada'] ?></td>
							<td data-titulo="APTO:"><?php

													echo $us['apartamento'] ?></td>
							<td data-titulo="TORRE:"><?php

														echo $us['torre'] ?></td>
							<td><a class="btn btn-primary icon-printer" onclick="imprimirCopia(<?php echo $us['idEntrada'] ?>)"></a></td>

						</tr>
					<?php } ?>
					<tr>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td><a class="btn btn-warning icon-printer" onclick="imprimirDetalle()"> DETALLE</a></td>
						<td></td>
						<td></td>
						<td></td>
					</tr>
				</form>
			</tbody>
		</table>
	</div>
	<div class="col-sm-1"></div>
</div>
<script>
	function imprimirCopia(a) {
		alert(a);
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				salida: a
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "ERROR") {
					Swal.fire({
						html: 'NO SE PUDO IMPRIMIR'
					});
				} else {
					Swal.fire({
						html: 'IMPRIMIENDO.....',
						timer: 3000,
						showConfirmButton: false
					});



				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}

	function imprimirDetalle() {
		var a = "";
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async: true,
			data: {
				salidaImpre: a
			},
			beforeSend: function() {

			},
			success: function(response) {
				if (response == "ERROR") {
					Swal.fire({
						html: 'NO SE PUDO IMPRIMIR'
					});
				} else {
					Swal.fire({
						html: 'IMPRIMIENDO.....',
						timer: 3000,
						showConfirmButton: false
					});



				}
			},
			error: function(error) {
				console.log(error);
			}
		});
	}
</script>