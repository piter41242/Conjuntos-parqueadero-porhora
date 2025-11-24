<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/tablaLarga.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<label>GASTOS
		</label>
	</div>
	<div class="col-sm-1"></div>
	
</div>
<br/>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<input type="text" placeholder="Buscar Nombre Usuario o fecha" id="clientenombre" onkeyup="buscarCliente()" class="form-control">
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



<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<table class="table" >
			<thead class="table-primary">
				<tr>
					<th>ID</th>
					<th>FECHA</th>
					<th>NOMBRE</th>
					<th>VALOR</th>
					<th>USUARIO</th>
					<th></th>
					
				</tr>
			</thead>
			<tbody id="bodyx">
				<form method="POST">
					<?php $total=0; foreach ($gasto as $us) {$total+=$us['valor']?>

						

						<tr class="table-danger">
							<td data-titulo="ID:"><?php echo$us['idGasto'] ?></td>
							<td data-titulo="FECHA:"><?php echo$us['fecha'] ?></td>
							<td data-titulo="NOMBRE:"><?php echo$us['nombre'] ?></td>
							<td data-titulo="VALOR:"><?php 
							echo number_format($us['valor']) ?></td>
							<td data-titulo="USUARIO:"><?php 
							
							echo $us['nombreUsuario'] ?></td>
							<td>
							<a title="Modificar gasto" class="btn btn-info icon-pencil2" onclick="editar(<?php echo $us['idGasto']?>)"></a>
							<a title="Eliminar Gasto" class="btn btn-danger icon-cross" onclick="eliminar(<?php echo $us['idGasto']?>)"></a></td>
							
							
						</tr>



					<?php } ?>
					<tr class="table-primary"><td></td><td></td><td>TOTAL: $ </td><td><?php echo number_format($total); ?></td><td></td></tr>
				</form>
			</tbody>
		</table>
	</div>
	<div class="col-sm-1"></div>
</div>
<script src="../../Resources/sweetalert/js/sweetalert2.js"></script>
<script type="text/javascript">
	
	function crear(){
		Swal.fire({
			html: '<form method="POST" action="?controlador=gastos&accion=crear&dive=l3"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Agregar Gasto</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Nombre: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="nombre" placeholder="Nombre" required="true" autocomplete="true"><br/></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Valor: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="valor" placeholder="Valor" required="true" autocomplete="true"></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Crear"></div><div class="col-sm-5"><a href="?controlador=gastos&accion=inicioVendedor&dive=l3" style="width:100%" class="btn btn-success" >Volver</a></div><div class="col-sm-1"></div></div></form>',

			showConfirmButton:false
		});
	} 
	function eliminar(id){
		//alert(id);
		var buscar ="";
		$.ajax(
		{

			url: 'buscargasto.php',
			type: "POST",
			async:true,
			data:{buscar:buscar,id:id},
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
						html: '<form method="POST" action="?controlador=gastos&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label>Eliminar Producto</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" name="id" readonly="true" value="'+info.idGasto+'"><h6>Se eliminara el Gasto '+info.nombre+'</h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-danger" value="Eliminar"></div><div class="col-sm-5"></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})


	}
	function editar(id){
		//alert(id);
		var buscar="";
		$.ajax({

			url: 'buscargasto.php',
			type: "POST",
			async:true,
			data:{buscar:buscar,id:id},
			beforeSend: function(){

			},
			success: function(response){
				
					
					const info = $.parseJSON(response);
					//ya convertido en JSON
					console.log(info);
					Swal.fire({
						html: '<form method="POST" action="?controlador=gastos&accion=editarAdmin&dive=l3"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Editar Gasto</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Nombre: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="hidden"  name="idGasto" value="'+info.idGasto+'"><input class="form-control"  type="text"  name="nombre" placeholder="Nombre" required="true" autocomplete="true" value="'+info.nombre+'"><br/></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Valor: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="valor" placeholder="Valor" required="true" autocomplete="true" value="'+info.valor+'"></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Editar"></div><div class="col-sm-5"></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				
				
			},
			error:function(error){
				console.log(error);
			}
			
		})
	}
	function buscarGasto(id){
		var buscar="";
		$.ajax(
		{

			url: 'buscargasto.php',
			type: "POST",
			async:true,
			data:{buscar:buscar,id:id},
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
						html: '<form method="POST" action="?controlador=producto&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label>Eliminar Producto</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" name="id" readonly="true" value="'+info.idProducto+'"><h6>Se eliminara el Producto '+info.nombre+'</h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Eliminar"></div><div class="col-sm-5"><a href="?controlador=producto&accion=inicio&dive=l4" style="width:100%" class="btn btn-success" >Cancelar</a></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})
	}
	function buscarCliente(){
		var usuario=document.getElementById("clientenombre").value;
		$.ajax({
			url: 'buscargasto.php',
			type: "POST",
			dataType: 'html',
			async:true,
			data: {usuario:usuario},	
		}).done(function(respuesta){
			$("#bodyx").html(respuesta);
		}).fail(function(){
			console.log("error");
		});


	}
</script>