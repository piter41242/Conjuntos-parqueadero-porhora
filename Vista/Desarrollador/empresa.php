<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/tabla.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<label>EMPRESAS
		</label>
	</div>
	<div class="col-sm-1"></div>
	
</div>
<br/>
<div class="row">
	<div class="col-sm-1"></div>	
	<div class="col-sm-10">
		<a name="" id="" class="btn btn-success" href="?controlador=negocio&accion=crear&dive=l3" role="button">Agregar Empresa</a>
		<!--<a name="" id="" class="btn btn-success" href="?controlador=detalleventa&accion=costo&dive=l3" role="button">Agregar costo al detalle</a>-->
		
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
					<th>NIT</th>
					<th>NOMBRE</th>
					<th>DIRECCION</th>
					<th>TELEFONO</th>
					<th>CORREO</th>
					<th>LOGO</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<form method="POST">
					<?php foreach ($negocio as $neg) {?>

						

						<tr class="table-danger">
							<td data-titulo="ID:"><?php echo$neg['idNegocio'] ?></td>
							<td data-titulo="Nit:"><?php echo$neg['nit'] ?></td>
							<td data-titulo="Nombre:"><?php echo$neg['nombre'] ?></td>
							<td data-titulo="Direccion:"><?php echo$neg['direccion'] ?></td>
							<td data-titulo="Telefono:"><?php echo$neg['telefono'] ?></td>
							<td data-titulo="Correo:"><?php echo$neg['correo'] ?></td>
							<td data-titulo="Logo:"><img width="30" height="30" src="<?php echo $neg['logo'] ?>" alt=""></td>
							
							<td>

								<a class="btn btn-success"onclick="editar(<?php echo $neg['idNegocio']?>)">Editar</a>

								<a class="btn btn-danger" onclick="eliminar(<?php echo $neg['idNegocio']?>)" >Eliminar</a>
							</td>
						</tr>



					<?php } ?>
				</form>
			</tbody>
		</table>
	</div>
	<div class="col-sm-1"></div>
</div>
<!--<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-5">
		<input type="submit" style="width:50%" class="btn btn-primary" value="Crear">
	</div>
	<div class="col-sm-5">
		<a href="?controlador=negocio&accion=inicio&dive=l3" style="width:50%" class="btn btn-success" >Volver</a>
	</div>
	<div class="col-sm-1"></div>
</div>-->
<script src="../../Resources/sweetalert/js/sweetalert2.js"></script>
<script type="text/javascript">


	function agregar(){
		Swal.fire({
			html: '<form method="POST" action="?controlador=negocio&accion=crear"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Agregar Negocio</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NIT: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="nit" placeholder="Nit"></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NOMBRE: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="nombre" placeholder="Nombre"></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>DIRECCION: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="direccion" placeholder="Direccion"></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>TELEFONO: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="telefono" placeholder="Telefono"></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="btn btn-success form-data" type="file" name="archivo1[]" id="archivo1[]" single="" required="true"></div><div class="col-sm-1></div></div><div class="row"><div class="col-sm-1"></div></br><input class="btn btn-primary" type="submit" value="Crear"></div><div class="col-sm-5"></div><div class="col-sm-1"></div></div></form>',

			showConfirmButton:false
		});
	}
	function eliminar(id){

		$.ajax(
		{
			url: 'eliminarnegocio.php',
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
						html: '<form method="POST" action="?controlador=negocio&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label>Eliminar Negocio</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" name="id" readonly="true" value="'+info.idNegocio+'"><h6>Se eliminara el negocio '+info.nombre+'</h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Eliminar"></div><div class="col-sm-5"><a href="?controlador=negocio&accion=inicio&dive=l3" style="width:100%" class="btn btn-success" >Cancelar</a></div><div class="col-sm-1"></div></div></form>',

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
		$.ajax(
		{

			url: 'editarnegocio.php',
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
					//console.log(info);
					Swal.fire({
						html: '<form method="POST" enctype="multipart/form-data" action="?controlador=negocio&accion=editar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Agregar Negocio</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>ID: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" readonly="true" type="text" value="'+info.idNegocio+'"  name="id" placeholder="Codigo negocio"></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NIT: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text" value="'+info.nit+'"  name="nit" placeholder="Nit"></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NOMBRE: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="'+info.nombre+'" type="text" name="nombre" placeholder="Nombre"></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>DIRECCION: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="'+info.direccion+'" type="text" name="direccion" placeholder="Direccion"></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>TELEFONO: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" type="text" name="telefono" value="'+info.telefono+'" placeholder="Telefono"></div><div class="col-sm-1"></div></div>'+
						'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>CORREO: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control" value="'+info.correo+'" type="text" name="correo" placeholder="Correo electronico"></div><div class="col-sm-1"></div></div>'+
						'<div class="row"><div class="mb-3">'+
						'<label for="archivo" class="form-control">LOGO</label>'+
						'<input class="btn btn-success form-data" type="file" name="archivo[]" id="archivo[]" single="" required="true">'+
					'</div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Editar"></div><div class="col-sm-5"><a href="?controlador=negocio&accion=inicio&dive=l3" style="width:100%" class="btn btn-success" >Volver</a></div><div class="col-sm-1"></div></div></form>',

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