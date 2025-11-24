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
		<a name="" id="" class="btn btn-success" onclick="crear()" role="button">Agregar Gasto</a>
		<hr>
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
				</tr>
			</thead>
			<tbody>
				<form method="POST">
					<?php foreach ($gasto as $us) {?>

						

						<tr class="table-danger">
							<td data-titulo="ID:"><?php echo$us['idGasto'] ?></td>
							<td data-titulo="FECHA:"><?php echo$us['fecha'] ?></td>
							<td data-titulo="NOMBRE:"><?php echo$us['nombre'] ?></td>
							<td data-titulo="VALOR:"><?php 
							echo number_format($us['valor']) ?></td>
							<td data-titulo="USUARIO:"><?php 
							
							echo $us['nombreUsuario'] ?></td>
							
						</tr>



					<?php } ?>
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
			html: '<form method="POST" action="?controlador=gastos&accion=crear&dive=l4"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Agregar Gasto</label></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Nombre: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="nombre" placeholder="Nombre" required="true" autocomplete="true"><br/></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Valor: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="valor" placeholder="Valor" required="true" autocomplete="true"></div><div class="col-sm-1"></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Crear"></div><div class="col-sm-5"><a href="?controlador=gastos&accion=inicioVendedor&dive=l4" style="width:100%" class="btn btn-success" >Volver</a></div><div class="col-sm-1"></div></div></form>',

			showConfirmButton:false
		});
	} 
	function eliminar(id){
		//alert(id);
		$.ajax(
		{

			url: 'eliminarproducto.php',
			type: "POST",
			async:true,
			data:{id:id},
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
	function buscar(id){

		$.ajax(
		{

			url: 'buscarusuario.php',
			type: "POST",
			async:true,
			data:{id:id},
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
						html: '<form method="POST" action="?controlador=usuario&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label>Eliminar Negocio</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" name="id" readonly="true" value="'+info.idUsuario+'"><h6>Se eliminara el negocio '+info.nombre+'</h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Eliminar"></div><div class="col-sm-5"><a href="?controlador=usuario&accion=usuario&dive=l3" style="width:100%" class="btn btn-success" >Cancelar</a></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})


	}
</script>