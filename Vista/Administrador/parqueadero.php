<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/tablaLarga.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<label id="lblTitulo">TARIFAS
		</label>
	</div>
	<div class="col-sm-1"></div>
	<?php 
	include_once('../../Modelo/Tipotarifa.php');
	include_once('../../Modelo/conexion.php'); 
	$tipotarifa=Tipotarifa::consultarTodos();
	?>
</div>
<br/>
<div class="row">
	<div class="col-sm-1"></div>	
	<div class="col-sm-10">
		<a name="" id="" class="btn btn-outline-primary" onclick="tarifas()" role="button">Tarifas</a>
		<a name="" id="" class="btn btn-success" onclick="tipoVehiculo()" role="button">Tipo Vehiculo</a>
		<hr>
	</div>
	<div class="col-sm-1"></div>
</div>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10" id="contenido">
		<input type="submit" value="Crear Tarifa" class="btn btn-primary" onclick="menucrearcategoria()">
		<table class="table" >
			<thead class="table-primary">
				<tr>
					<th>ID</th>
					<th>NOMBRE</th>
					<th>TIPO VEHICULO</th>
					<th>VALOR</th>
					<th>TIPO</th>
					<th>IMAGEN</th>

					<th></th>
				</tr>
			</thead>
			<tbody>
				
				<?php 
				foreach ($tarifa as $us) {?>

					<tr class="table-danger">
						<td data-titulo="ID:"><?php echo$us['idTarifa'] ?></td>
						<td data-titulo="Nombre:"><?php echo$us['nombre'] ?></td>
						<td data-titulo="Tipo Vehiculo:"><?php echo$us['nombreTipo'] ?></td>
						<td data-titulo="Valor:"><?php echo$us['valor'] ?></td>
						<td data-titulo="Tipo:"><?php echo$us['nombreTipotarifa'] ?></td>
						<td data-titulo="Imagen:"><img src="<?php echo$us['imagen'] ?>" width="50" height="50" alt=""></td>

						<td>
							<a class="btn btn-success" onclick="buscar1(<?php echo $us['idTarifa']?>)">Editar</a>

							<a class="btn btn-danger" onclick="eliminar(<?php echo $us['idTarifa']?>)" >Eliminar</a>
						</td>
					</tr>



				<?php } ?>
				
			</tbody>
		</table>	
	</div>
	<div class="col-sm-1"></div>
</div>
<script src="../../Resources/sweetalert/js/sweetalert2.js"></script>
<script>
	const params = new URL(location.href).searchParams;
	const parametro = params.get('parametro');
	if (parametro=='crear') {
		Swal.fire(
			'Creado con exito!',
			'Ahora cree el login!',
			'success'
			);
	}
	if(parametro=='crearError'){
		Swal.fire({
			icon: 'error',
			title: 'Error',
			text: 'Ya existe un usuario!'
			
		})
	}
	function parqueadero(){
		document.getElementById('contenido').innerHTML = '';
		document.getElementById("lblTitulo").innerHTML='';
		document.getElementById("lblTitulo").innerHTML='PARQUEADERO';
		var x ="true";
		$.ajax({
			url:'ajax.php',
			type:'POST',
			dataType:'html',
			async:true,
			data:{parqueadero:x},
		}).done(function(respuesta){

			if (respuesta==="NO") {
				alert("NO HAY PRODUCTOS");
			}else{
				$("#contenido").html(respuesta);
			}
		}).fail(function(){
			console.log("error");
		});
	}
	function tarifas(){
		document.getElementById('contenido').innerHTML = '';
		document.getElementById("lblTitulo").innerHTML='';
		document.getElementById("lblTitulo").innerHTML='TARIFAS';
		var x ="true";
		$.ajax({
			url:'ajax.php',
			type:'POST',
			dataType:'html',
			async:true,
			data:{tarifa:x},
		}).done(function(respuesta){

			if (respuesta==="NO") {
				alert("NO HAY PRODUCTOS");
			}else{
				$("#contenido").html(respuesta);
			}
		}).fail(function(){
			console.log("error");
		});
	}
	function tipoVehiculo(){
		document.getElementById('contenido').innerHTML = '';
		document.getElementById("lblTitulo").innerHTML='';
		document.getElementById("lblTitulo").innerHTML='TIPO VEHICULO';
		var x ="true";
		$.ajax({
			url:'ajax.php',
			type:'POST',
			dataType:'html',
			async:true,
			data:{tipovehiculo:x},
		}).done(function(respuesta){

			if (respuesta==="NO") {
				alert("NO HAY PRODUCTOS");
			}else{
				$("#contenido").html(respuesta);
			}
		}).fail(function(){
			console.log("error");
		});
	}
	function menucrearcategoria(){
		Swal.fire({
			html: '<form method="POST" action="?controlador=tarifa&accion=crear" enctype="multipart/form-data"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Crear Tarifa</label></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NOMBRE: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="nombre" placeholder="Nombre"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>TIPO VEHICULO</h6></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><select name="tipo" id="tipo" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">'+

			<?php
			include_once("../../Modelo/conexion.php"); 
			include_once("../../Modelo/Tipovehiculo.php"); 

			$tipoV=Tipovehiculo::consultarTodos();

			foreach($tipoV as $per){
				?>
				'<option value="<?php echo $per['idTipovehiculo'] ?>"><?php echo $per['nombre'] ?></option>'+
				<?php  
			}
			?>

			'</select></div><div class="col-sm-1"></div></div>'+
			'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>TIPO Tarifa</h6></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><select name="tipotarifa" id="tipotarifa" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">'+

			<?php


			foreach($tipotarifa as $per){?>


				'<option value="<?php echo $per['idTipo'] ?>"><?php echo $per['nombre'] ?></option>'+	


				<?php  
			}
			?>

			'</select></div><div class="col-sm-1"></div></div>'+

			'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>VALOR: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="valor" placeholder="Valor"></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>IMAGEN: </h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="btn btn-success form-data" type="file" name="archivo[]" id="archivo[]" single="" required="true"></div><div class="col-sm-1></div></div><div class="row"><div class="col-sm-1"></div></br><input class="btn btn-primary" type="submit" value="Crear"></div><div class="col-sm-5"></div><div class="col-sm-1"></div></div></form>',

			showConfirmButton:false
		});
	}
	function menucreartipo(){
		Swal.fire({
			html: '<form method="POST" action="?controlador=tipovehiculo&accion=crear" ><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Crear Tipo Vehiculo</label></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NOMBRE: </h6></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="text" placeholder="Nombre" class="form-control" name="nombre"></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="btn btn-primary" type="submit" value="Crear"></div><div class="col-sm-1"></div></div></form>',

			showConfirmButton:false
		});
	}
	function buscar1(x){
		$.ajax(
		{

			url: 'ajax.php',
			type: "POST",
			async:true,
			data:{editartarifa:x},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "NO") {
					const dataconst="No hay datos";
				}else{
					//imprimo el valor del php
					//console.log(response);
					const info = $.parseJSON(response);
					//ya convertido en JSON
					console.log(info);
					Swal.fire({
						html: '<form method="POST" action="?controlador=tarifa&accion=editar" enctype="multipart/form-data"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Crear Tarifa</label></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="hidden" value="'+info['idTarifa']+'" name="id" ></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NOMBRE: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="nombre" placeholder="Nombre" value="'+info['nombre']+'"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>TIPO VEHICULO</h6></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><select name="tipo" id="tipo" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">'+

						<?php
						include_once("../../Modelo/conexion.php"); 
						include_once("../../Modelo/Tipovehiculo.php"); 

						$tipoV=Tipovehiculo::consultarTodos();
						
						foreach($tipoV as $per){?>

							
							'<option value="<?php echo $per['idTipovehiculo'] ?>"><?php echo $per['nombre'] ?></option>'+	
							
							
							<?php  
						}
						?>

						'</select></div><div class="col-sm-1"></div></div>'+

						'</br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>TIPO Tarifa</h6></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><select name="tipotarifa" id="tipotarifa" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">'+

						<?php
						
						
						foreach($tipotarifa as $per){?>

							
							'<option value="<?php echo $per['idTipo'] ?>"><?php echo $per['nombre'] ?></option>'+	
							
							
							<?php  
						}
						?>

						'</select></div><div class="col-sm-1"></div></div>'+

						'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>VALOR: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="valor" placeholder="Valor" value="'+info['valor']+'"></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>IMAGEN: </h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="btn btn-success form-data" type="file" name="archivo[]" id="archivo[]" single="" ></div><div class="col-sm-1></div></div><div class="row"><div class="col-sm-1"></div></br><input class="btn btn-primary" type="submit" value="Editar"></div><div class="col-sm-5"></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})
	}
	function buscar2(x){
		$.ajax(
		{

			url: 'ajax.php',
			type: "POST",
			async:true,
			data:{editartipo:x},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "NO") {
					const dataconst="No hay datos";
				}else{
					//imprimo el valor del php
					//console.log(response);
					const info = $.parseJSON(response);
					//ya convertido en JSON
					console.log(info);
					Swal.fire({
						html: '<form method="POST" action="?controlador=tipovehiculo&accion=editar" ><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Crear Tipo vehiculo</label></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="hidden" value="'+info[0]['idTipovehiculo']+'" name="id" ></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NOMBRE: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="nombre" placeholder="Nombre" value="'+info[0]['nombre']+'"></div></div></br><div class="row"><div class="col-sm-1"></div></br><input class="btn btn-primary" type="submit" value="Editar"></div><div class="col-sm-5"></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});


				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})
	}
	function eliminar(x){
		$.ajax(
		{

			url: 'ajax.php',
			type: "POST",
			async:true,
			data:{editartarifa:x},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "NO") {
					const dataconst="No hay datos";
				}else{
					//imprimo el valor del php
					//console.log(response);
					const info = $.parseJSON(response);
					//ya convertido en JSON
					console.log(info);
					Swal.fire({
						html: '<form method="POST" action="?controlador=tarifa&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Eliminar Tarifa</label></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="hidden" value="'+info['idTarifa']+'" name="id" ></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>Seguro que quiere eliminar a : '+info['nombre']+
						'</h3></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input class="btn btn-primary" type="submit" value="Eliminar"></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})
	}
	function eliminar2(x){
		$.ajax(
		{

			url: 'ajax.php',
			type: "POST",
			async:true,
			data:{editartipo:x},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "NO") {
					const dataconst="No hay datos";
				}else{
					//imprimo el valor del php
					//console.log(response);
					const info = $.parseJSON(response);
					//ya convertido en JSON
					console.log(info);
					Swal.fire({
						html: '<form method="POST" action="?controlador=tipovehiculo&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Eliminar Tipo vehiculo</label></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="hidden" value="'+info[0]['idTipovehiculo']+'" name="id" ></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h3>Seguro que quiere eliminar a : '+info[0]['nombre']+
						'</h3></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input class="btn btn-primary" type="submit" value="Eliminar"></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})
	}
	function cerrar(){
		swal.close();
	}
</script>