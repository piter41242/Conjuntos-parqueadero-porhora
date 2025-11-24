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
<br/>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<input type="text" placeholder="Buscar fecha, modo pago, tarifa, placa o usuario " id="clientenombre" onkeyup="buscarSalida()" class="form-control">
	</div>
	<div class="col-sm-1"></div>
</div>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<hr></hr>	
	</div>
	<div class="col-sm-1"></div>
</div>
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

		<table class="table table-fluid" >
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
					<th></th>
				</tr>
			</thead>
			<tbody id="bodyx">
				<form method="POST">
					<?php foreach ($entrada as $us) {
						$total=$us['total']+$us['multa'];
						if ($us['tarifa']==7 || $us['tarifa']==8) {?>

							<tr class="table-dark">
								<td data-titulo="ID:"><?php echo$us['idEntrada'] ?></td>
								<td data-titulo="FECHA ENTRADA:"><?php echo$us['fechaInicio'] ?></td>
								<td data-titulo="FECHA SALIDA:"><?php echo$us['fechaFin'] ?></td>
								<td data-titulo="PLACA:"><?php echo$us['placa'] ?></td>
								<td data-titulo="TARIFA:"><?php echo$us['nombreTarifa'] ?></td>
								<td data-titulo="VALOR:"><?php 
								echo number_format($us['total']) ?></td>
								<td data-titulo="MULTA:"><?php 
								echo number_format($us['multa']) ?></td>
								<td data-titulo="TOTAL:"><?php 
								echo number_format($total) ?></td>
								<td data-titulo="USUARIO:"><?php 

								echo $us['nombreUsuario'] ?></td>
								
								<td><a class="btn btn-danger icon-cross" onclick="eliminar(<?php echo $us['idEntrada'] ?>)"></a></td>

							</tr>
						<?php }else{

							if ($us['fechaFin']=='00-00-00 00:00:00' || $us['fechaFin']=='' || $us['fechaFin']==null) {?>
								<tr class="table-danger">
									<td data-titulo="ID:"><?php echo$us['idEntrada'] ?></td>
									<td data-titulo="FECHA ENTRADA:"><?php echo$us['fechaInicio'] ?></td>
									<td data-titulo="FECHA SALIDA:"><?php echo$us['fechaFin'] ?></td>
									<td data-titulo="PLACA:"><?php echo$us['placa'] ?></td>
									<td data-titulo="TARIFA:"><?php echo$us['nombreTarifa'] ?></td>
									<td data-titulo="VALOR:"><?php 
									echo number_format($us['total']) ?></td>
									<td data-titulo="MULTA:"><?php 
									echo number_format($us['multa']) ?></td>
									<td data-titulo="TOTAL:"><?php 
									echo number_format($total) ?></td>
									<td data-titulo="USUARIO:"><?php 

									echo $us['nombreUsuario'] ?></td>
									
									<td><a class="btn btn-danger icon-cross" onclick="eliminar(<?php echo $us['idEntrada'] ?>)"></a></td>

								</tr>
							<?php }else{?>
								<tr class="table-info">
									<td data-titulo="ID:"><?php echo$us['idEntrada'] ?></td>
									<td data-titulo="FECHA ENTRADA:"><?php echo$us['fechaInicio'] ?></td>
									<td data-titulo="FECHA SALIDA:"><?php echo$us['fechaFin'] ?></td>
									<td data-titulo="PLACA:"><?php echo$us['placa'] ?></td>
									<td data-titulo="TARIFA:"><?php echo$us['nombreTarifa'] ?></td>
									<td data-titulo="VALOR:"><?php 
									echo number_format($us['total']) ?></td>
									<td data-titulo="MULTA:"><?php 
									echo number_format($us['multa']) ?></td>
									<td data-titulo="TOTAL:"><?php 
									echo number_format($total) ?></td>
									<td data-titulo="USUARIO:"><?php 

									echo $us['nombreUsuario'] ?></td>
									<td><a class="btn btn-danger icon-cross" onclick="eliminar(<?php echo $us['idEntrada'] ?>)"></a></td>

								</tr>
							<?php }
						}

						?>
						
						

						



					<?php } ?>
					<?php foreach ($salida as $key => $value){ 
						$total=$value['total']+$value['multa'];
						?>
						<tr class="table-dark">
							<td data-titulo="ID:"><?php echo$value['idEntrada'] ?></td>
							<td data-titulo="FECHA ENTRADA:"><?php echo$value['fechaInicio'] ?></td>
							<td data-titulo="FECHA SALIDA:"><?php echo$value['fechaFin'] ?></td>
							<td data-titulo="PLACA:"><?php echo$value['placa'] ?></td>
							<td data-titulo="TARIFA:"><?php echo$value['nombreTarifa'] ?></td>
							<td data-titulo="VALOR:"><?php 
							echo number_format($value['total']) ?></td>
							<td data-titulo="MULTA:"><?php 
							echo number_format($value['multa']) ?></td>
							<td data-titulo="TOTAL:"><?php 
							echo number_format($total) ?></td>
							<td data-titulo="USUARIO:"><?php 

							echo $value['nombreUsuario'] ?></td>

							<td><a class="btn btn-danger icon-cross" onclick="eliminar(<?php echo $us['idEntrada'] ?>)"></a></td>

						</tr>	
					<?php } ?>
				</form>
			</tbody>
		</table>
	</div>
	<div class="col-sm-1"></div>
</div>
<script>
	function imprimirCopia(a){
		//alert(a);
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async:true,
			data:{salida:a},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "ERROR") {
					Swal.fire({html:'NO SE PUDO IMPRIMIR'});
				}else{
					Swal.fire({
						html:'IMPRIMIENDO.....',
						timer: 3000,
						showConfirmButton:false
					});



				}
			},
			error:function(error){
				console.log(error);
			}
		});
	}
	function buscarSalida(){
		var filtro = document.getElementById("clientenombre").value;
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			dataType: 'html',
			async:true,
			data: {filtro:filtro},	
		}).done(function(respuesta){
			$("#bodyx").html(respuesta);
		}).fail(function(){
			console.log("error");
		});
	}
	function eliminar(val){
		
		$.ajax({
			url: 'ajax.php',
			type: "POST",
			async:true,
			data:{buscarEntrada:val},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "ERROR") {
					Swal.fire({html:'NO SE PUDO ELIMINAR'});
				}else{

					const info = $.parseJSON(response);
					//ya convertido en JSON
					console.log(info);
					Swal.fire({
						html: '<form method="POST" action="?controlador=entrada&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label>Eliminar Entrada</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" name="id" readonly="true" value="'+info[0]['idEntrada']+'"><h6>Se eliminara la entrada '+info[0]['idEntrada']+'</h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Eliminar"></div><div class="col-sm-5"><a href="?controlador=entrada&accion=inicioadmin&dive=l6" style="width:100%" class="btn btn-success" >Cancelar</a></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
			},
			error:function(error){
				console.log(error);
			}
		});
	}

</script>