<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/tabla.css">
<style>
	label{
		padding: 1px;
		background-color: #1061BD ; 
		color: #FFFFFF;
		padding: 10px;
		font-size:20px;
		width: 100%;
	}
	table{
		padding: 1px;
		border-collapse: collapse;
		width: 100%;
	}
	td, th{
		padding: 5px 10px;
	}
	@media(max-width: 65em){
		table{
			border-radius:10px;
			width: 100%;
		}
		table tr{
			display: flex;
			flex-direction:column;
			border:1px solid grey;
			padding: 1em;
			margin-bottom: 1em;
		}
		table td,table th{
			border: none;
		}
		table td[data-titulo]{
			display: flex;
		}
		table td[data-titulo]::before{
			content: attr(data-titulo);
			width: 90px;
			font-weight: bold;
			color: silver;
		}
		table thead{
			display: none;
		}
	}
</style>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<label>CLIENTES
		</label>
	</div>
	<div class="col-sm-1"></div>
	
</div>
<br/>
<div class="row">
	<div class="col-sm-1"></div>	
	<div class="col-sm-10">
		<div class="row">
			<div class="col-sm-3">
				<a name="" id="" class="btn btn-success" onclick="crearCliente()" role="button">Agregar CLiente</a>
			</div>
			<div class="col-sm-3"></div>
			<div class="col-sm-3"></div>
			<div class="col-sm-3">
				


			</div>
		</div>
		<hr>
	</div>
	<div class="col-sm-1"></div>
</div>



<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<input type="text" placeholder="Buscar Nombre Cliente" id="clientenombre" onkeyup="buscarCliente()" class="form-control">
	</div>
	<div class="col-sm-1"></div>
</div>

<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10"><hr/></div>
	<div class="col-sm-1"></div>
</div>

<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<table class="table" >
			<thead class="table-primary">
				<tr>
					<th>NOMBRE</th>
					<th>TELEFONO</th>
					<th>CORREO</th>
					<th>MODELO</th>
					<th>COLOR</th>
					<th>PLACA</th>
					<th></th>
				</tr>
			</thead>
			<tbody id="contentIDT">
				
				<?php foreach ($cliente as $us) {
					if ($us['placa']=='CASUAL'||$us['placa']=='casual'||$us['cliente']==1) {
						
					}else{?>



					<tr class="table-danger">
						
						<td data-titulo="Nombre:"><?php echo$us['nombreCliente'] ?></td>
						<td data-titulo="Telefono:"><?php echo$us['telefono'] ?></td>
						<td data-titulo="Correo:"><?php echo$us['correo'] ?></td>
						<td data-titulo="Modelo:"><?php echo$us['modelo'] ?></td>
						<td data-titulo="Color:"><?php echo$us['color'] ?></td>
						<td data-titulo="Placa:"><?php echo$us['placa'] ?></td>

						<td>
							<a class="btn btn-success"
							onclick="editarCliente(<?php echo $us['idVehiculo']?>)" >Editar</a>

							<a class="btn btn-danger" onclick="eliminarCliente(<?php echo $us['idVehiculo']?>)" >Eliminar</a>
						</td>
					</tr>



				<?php }} ?>
				
			</tbody>
		</table>
	</div>
	<div class="col-sm-1"></div>
</div>


<script src="../../Resources/sweetalert/js/sweetalert2.js"></script>
<script type="text/javascript">
	//window.onload=buscar();
	function eliminar(id){

		$.ajax(
		{

			url: 'eliminarcliente.php',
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
						html: '<form method="POST" action="?controlador=usuario&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label>Eliminar Negocio</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" name="id" readonly="true" value="'+info.idCliente+'"><h6>Se eliminara el Usuario '+info.nombre+'</h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Eliminar"></div><div class="col-sm-5"><a href="?controlador=usuario&accion=usuario&dive=l3" style="width:100%" class="btn btn-success" >Cancelar</a></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})


	}
	function buscar1(){
		var id=document.getElementById("buscar").value;
		var negocio = <?php echo $_SESSION['usuario']['negocio'] ?>;
		//alert(negocio);	
		$.ajax({
			url: 'buscarusuario.php',
			type: "POST",
			dataType: 'html',
			async:true,
			data: {id:id,negocio:negocio},	
		}).done(function(respuesta){
			$("#content").html(respuesta);
		}).fail(function(){
			console.log("error");
		});


	}
	function crearCliente(){
		//alert("olo mundo");
		Swal.fire({
			html: '<label>CREAR CLIENTE</label><form action="?controlador=cliente&accion=crear&dive=l3" method="post"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>PLACA:</h6><input type="text" name="placa" class="form-control" placeholder="Placa"></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>MODELO:</h6><input type="text" name="modelo" class="form-control" placeholder="Modelo"></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>COLOR:</h6><input type="text" name="color" class="form-control" placeholder="Color"></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>NOMBRE CLIENTE:</h6><input type="text" name="nombre" class="form-control" placeholder="Nombre cliente"></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>TELEFONO:</h6><input type="text" name="telefono" class="form-control" placeholder="telefono">		</div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" value="Crear" class="btn btn-primary" style="width:100%">		</div><div class="col-sm-1"></div></div></form>',

			showConfirmButton:false
		});
	}
	function editarCliente(id){
		$.ajax(
		{

			url: 'buscarCliente.php',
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
						html: '<label>MODIFICAR CLIENTE</label><form action="?controlador=cliente&accion=editar&dive=l3" method="post"><input type="hidden" name="idVehiculo" readonly="true" value="'+info[0]['idVehiculo']+'"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>PLACA:</h6><input type="text" name="placa" class="form-control" value="'+info[0]['placa']+'" placeholder="Placa">		</div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>MODELO:</h6><input type="text" name="modelo" class="form-control" value="'+info[0]['modelo']+' "placeholder="Nombre">		</div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>COLOR:</h6><input type="text" name="color" class="form-control" value="'+info[0]['color']+'" placeholder="Color">		</div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>CLIENTE:</h6><input type="text" name="cliente" class="form-control" readonly="true" value="'+info[0]['cliente']+'" placeholder="cliente">		</div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="submit" value="Modificar" class="btn btn-primary" style="width:100%">		</div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})


	}
	function eliminarCliente(id){
		$.ajax(
		{

			url: 'buscarCliente.php',
			type: "POST",
			async:true,
			data:{id:id},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "NO") {
					Swal.fire({
						icon: 'error',
						title: 'Oops...',
						text: 'No se puede eliminar por que ya tiene ventas!',
						footer: '<a href=""></a>'
					});
					window.location.reload();
				}else{
					//imprimo el valor del php
					//console.log(response);
					const info = $.parseJSON(response);
					//ya convertido en JSON
					console.log(info);
					Swal.fire({
						html: '<label>ELIMINAR CLIENTE</label><form action="?controlador=cliente&accion=eliminar&dive=l3" method="post"><input type="hidden" name="idVehiculo" readonly="true" value="'+info[0]['idVehiculo']+'"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h2>Seguro que quiere eliminar a : Placa = '+info[0]['placa']+' '+info[0]['modelo']+' '+info[0]['color']+'</h2><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" value="Eliminar" class="btn btn-danger" >		</div><div class="col-sm-5"><a href="?controlador=cliente&accion=inicio&dive=l3"  class="btn btn-success" >Cancelar</a><div class="col-sm-1"></div></div></form>',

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
		var usuarionombre = document.getElementById("clientenombre").value;
			//alert(usuarionombre);
		$.ajax({
			
			url:'../../Controlador/controladorAjax.php',
			type: "POST",
			dataType: 'html',
			async:true,
			data: {cliente:usuarionombre},
		}).done(function(respuesta){
			$("#contentIDT").html(respuesta);
				//alert(respuesta);
		}).fail(function(){
			console.log("error");
		})
	}
</script>