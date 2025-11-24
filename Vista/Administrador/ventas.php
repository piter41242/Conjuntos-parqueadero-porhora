
<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<style>
	input{
		width: 100%;
	}

</style>
<link rel="stylesheet" href="../../Resources/css/tabla.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<label>VENTAS
		</label>
	</div>
	<div class="col-sm-1"></div>
	
</div>
<br/>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-8">
		<input type="text" id="filtro" onkeyup="buscarFiltro(this.value)" class="form-control" placeholder="Buscar fecha, cliente, vendedor o modo pago "><hr/>
	</div>
	<div class="col-sm-2">
		<a type="submit" class="btn btn-primary icon-search" onclick="buscarFiltroId()" style="width: 100%;" ></a><hr/>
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
					<th>TOTAL</th>
					<th>VENDEDOR</th>
					<th>CLIENTE</th>
					<th>MODO PAGO</th>
					<th></th>
				</tr>
			</thead>
			<tbody id="ventasId">
				<form  method="POST">
					<?php foreach ($ventas as $value){ ?>
						<tr class="table-danger">
							<td data-titulo="ID:"><?php echo$value['idVenta'] ?></td>
							<td data-titulo="FECHA:"><?php echo$value['fecha'] ?></td>
							<td data-titulo="TOTAL:"><?php echo$value['total'] ?></td>
							<td data-titulo="VENDEDOR:"><?php echo$value['nombreUsuario'] ?></td>
							<td data-titulo="CLIENTE:"><?php echo$value['nombreCliente'] ?></td>
							<td data-titulo="MODO PAGO:"><?php echo$value['nombreModopago'] ?></td>

							
							<td>

								<a class="btn btn-success icon-cog"onclick="detalleVenta(<?php echo $value['idVenta']?>)"></a>

								<a class="btn btn-danger icon-cross" onclick="eliminarVenta(<?php echo $value['idVenta']?>)" ></a>
							</td>
						</tr>
					<?php } ?>
				</form>
			</tbody>
		</table>
	</div>
	<div class="col-sm-1"></div>
</div>
<script>
	function buscarFiltro(filtro){
		$.ajax({
			url: 'filtro.php',
			type: "POST",
			dataType: 'html',
			async:true,
			data: {filtro:filtro},	
		}).done(function(respuesta){
			$("#ventasId").html(respuesta);

		}).fail(function(){
			console.log("error");
		});

	}
	function buscarFiltroId(){
		var filtro=document.getElementById("filtro").value;
		$.ajax({
			url: 'filtro.php',
			type: "POST",
			dataType: 'html',
			async:true,
			data: {filtro:filtro},	
		}).done(function(respuesta){
			$("#ventasId").html(respuesta);

		}).fail(function(){
			console.log("error");
		});

	}
	function detalleVenta(id){
		maquetarDetalle(id);
		Swal.fire({
			html:'<table class="table" >'+
			'<thead class="table-primary">'+
			'<tr>'+
			'<th>ID</th>'+
			'<th>PRODUCTO</th>'+
			'<th>CANTIDAD</th>'+
			'<th>SUBTOTAL</th>'+
			'<th></th>'+
			'</tr>'+
			'</thead>'+
			'<tbody id="ventasdet">'+
			'</tbody>'


		})
	}
	function eliminar(id){
		
		Swal.fire({
			html: '<label>ELIMINAR VENTA</label><form action="?controlador=detalleventa&accion=eliminar&dive=l6" method="post"><input type="hidden" name="idDetalle" readonly="true" value="'+id+'"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h2>Seguro que quiere eliminar a : '+id+'</h2><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" value="Eliminar" class="btn btn-danger" >		</div><div class="col-sm-5"><a href="?controlador=venta&accion=inicio&dive=l6"  class="btn btn-success" >Cancelar</a><div class="col-sm-1"></div></div></form>',

			showConfirmButton:false
		});
	} 
	function eliminarVenta(id){
		
		Swal.fire({
			html: '<label>ELIMINAR VENTA</label><form action="?controlador=venta&accion=eliminar&dive=l6" method="post"><input type="hidden" name="venta" readonly="true" value="'+id+'"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h2>Seguro que quiere eliminar a : '+id+'</h2><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" value="Eliminar" class="btn btn-danger" >		</div><div class="col-sm-5"><a href="?controlador=venta&accion=inicio&dive=l6"  class="btn btn-success" >Cancelar</a><div class="col-sm-1"></div></div></form>',

			showConfirmButton:false
		});
	}
	function maquetarDetalle(id){
		$.ajax({
			url: 'filtro.php',
			type: "POST",
			dataType: 'html',
			async:true,
			data: {filtroventas:id},	
		}).done(function(respuesta){
			$("#ventasdet").html(respuesta);

		}).fail(function(){
			console.log("error");
		});
	}
</script>
