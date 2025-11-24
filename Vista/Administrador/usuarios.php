<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/tablaLarga.css">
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
		<label>USUARIOS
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
				<a name="" id="" class="btn btn-success" onclick="formularioCrearUsuario()" role="button">Agregar Usuario</a>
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
		<table class="table" >
			<thead class="table-primary">
				<tr>
					<th>ID</th>
					<th>NOMBRE</th>
					<th>USUARIO</th>
					<th>CLAVE</th>
					<th>TELEFONO</th>
					<th>DIRECCION</th>
					<th>PERMISO</th>
					
					<th></th>
				</tr>
			</thead>
			<tbody id="content">
				
				<?php 
				foreach ($usuario as $us) {?>



					<tr class="table-danger">
						<td data-titulo="ID:"><?php echo$us['idUsuario'] ?></td>
						<td data-titulo="Nombre:"><?php echo$us['nombre'] ?></td>
						<td data-titulo="Usuario:"><?php echo$us['usuario'] ?></td>
						<td data-titulo="Clave:"><?php echo$us['clave'] ?></td>
						<td data-titulo="Telefono:"><?php echo$us['telefono'] ?></td>
						<td data-titulo="Direccion:"><?php echo$us['direccion'] ?></td>

						<td data-titulo="Permiso:"><?php echo$us['nombrePermiso'] ?></td>
						



						<td>

							<a class="btn btn-success" onclick="buscar1(<?php echo $us['idUsuario']?>)">Editar</a>

							<a class="btn btn-danger" onclick="eliminar(<?php echo $us['idUsuario']?>)" >Eliminar</a>
						</td>
					</tr>



				<?php } ?>
				
			</tbody>
		</table>
	</div>
	<div class="col-sm-1"></div>
</div>
<script src="../../Resources/sweetalert/js/sweetalert2.js"></script>
<script type="text/javascript">
	function formularioCrearUsuario(){
		Swal.fire({
			html:'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><div class="card"><div class="card-header"><label>Agregar Usuario</label></div><div class="card-body"><div class="mb-3">NOMBRE<input type="text"class="form-control" name="nombre" id="nombre" aria-describedby="helpId" placeholder="Nombre completo" required></div><div class="mb-3">USUARIO<input type="text"class="form-control" name="usuario" id="usuario" aria-describedby="helpId" placeholder="Usuario" required></div><div class="mb-3">CLAVE<input type="password"class="form-control" name="clave" id="clave" aria-describedby="helpId" placeholder="Clave de seguridad" required"></div><div class="mb-3">DIRECCION<input type="text"class="form-control" name="direccion" id="direccion" aria-describedby="helpId" placeholder="Direccion" ></div><div class="mb-3">TELEFONO<input type="text"class="form-control" name="telefono" id="telefono" aria-describedby="helpId" placeholder="Telefono" required></div><div class="mb-3">Permiso<select name="permiso" id="permiso" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">'+

			<?php
			include_once("../../Modelo/conexion.php"); 
			include_once("../../Modelo/Permiso.php"); 

			$permiso=Permiso::consultarSinDesarrollador();
							//echo ($permiso);
			foreach($permiso as $per){
				?>
				'<option value="<?php echo $per['idPermiso'] ?>"><?php echo $per['nombre'] ?></option>'+
				<?php  
			}
			?>

			'</select></div>'+
			'<div class="mb-3">Estado<select name="estado" id="estado" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">'+

			<?php
			include_once("../../Modelo/conexion.php"); 
			include_once("../../Modelo/Estado.php"); 

			$estado=Estado::consultarTodos();
							//echo ($permiso);
			foreach($estado as $es){
				?>
				'<option value="<?php echo $es['idEstado'] ?>"><?php echo $es['nombre'] ?></option>'+
				<?php  
			}
			?>

			'</select></div>'+
			'<div class="mb-3"><input name="" id="" class="btn btn-primary" type="submit" onclick="crearUsuario()" value="Crear Usuario"><a href="?controlador=usuario&accion=usuario&dive=l3" class="btn btn-success" >Volver</a></div></div></div></div><div class="col-sm-1"></div></div>',
			showConfirmButton:false,
		})
	}
	function crearUsuario(){
		var crearusuario = "";
		var nombre = document.getElementById("nombre").value;
		var usuario = document.getElementById("usuario").value;
		var clave = document.getElementById("clave").value;
		var direccion = document.getElementById("direccion").value;
		var telefono = document.getElementById("telefono").value;
		var permiso = document.getElementById("permiso").value;
		var estado = document.getElementById("estado").value;
		$.ajax({
			url: '../../Controlador/controladorUsuario.php',
			type:'POST',
			async:true,
			data:{crearusuario:crearusuario,usuario:usuario,nombre:nombre,clave:clave,direccion:direccion,telefono:telefono,permiso:permiso,estado:estado},
			beforeSend: function(){

			},
			success: function(response){
				console.log(response);
				if (response=="EXISTE") {
					Swal.fire({
						
						type: 'error',
						title: 'ERROR...',
						text: 'Ya existe ese usuario!',
						footer: '<a>Debe probar con otro usuario</a>'
					});
					
				}else{
					if (response=="ERROR") {
						Swal.fire({

							type: 'error',
							title: 'ERROR...',
							text: 'Ocurrioo un error al crear!',
							footer: '<a>Debe probar con otro usuario</a>'
						});
					}else{
						const info = $.parseJSON(response);
						
						swal.close();
						window.location.reload();
					}
				}
				
				
			},
			error:function(error){
				console.log(error);
			}
		});
	}
	//window.onload=buscar();
	function eliminar(id){

		$.ajax(
		{

			url: 'eliminarusuario.php',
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
						html: '<form method="POST" action="?controlador=usuario&accion=eliminar"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label>Eliminar Negocio</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="hidden" name="id" readonly="true" value="'+info.idUsuario+'"><h6>Se eliminara el Usuario '+info.nombre+'</h6></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Eliminar"></div><div class="col-sm-5"><a href="?controlador=usuario&accion=usuario&dive=l3" style="width:100%" class="btn btn-success" >Cancelar</a></div><div class="col-sm-1"></div></div></form>',

						showConfirmButton:false
					});

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})


	}
	function buscar1(id){
		
		//alert(id);	
		$.ajax({
			url: 'buscarusuario.php',
			type: "POST",
			dataType: 'html',
			async:true,
			data: {id:id},	
			beforeSend: function(){

			},
			success: function(response){
				if (response=="ERROR") {
					alert("ERROR");
				}else{
					const info = $.parseJSON(response);
					Swal.fire({
						html:'<div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><div class="card"><div class="card-header"><label>Editar Usuario</label><input type="hidden"class="form-control" name="idUsuario" id="idUsuario" aria-describedby="helpId" placeholder="Nombre completo" value="'+info.idUsuario+'"></div><div class="card-body"><div class="mb-3">NOMBRE<input type="text"class="form-control" name="nombre" id="nombre" aria-describedby="helpId" placeholder="Nombre completo" value="'+info.nombre+'" required></div><div class="mb-3">USUARIO<input type="text"class="form-control" name="usuario" id="usuario" aria-describedby="helpId" placeholder="Usuario" value="'+info.usuario+'" required></div><div class="mb-3">CLAVE<input type="password" class="form-control" name="clave" id="clave" aria-describedby="helpId" placeholder="Clave de seguridad" value="'+info.clave+'"required"> <div class="input-group-append"><span  style="cursor:pointer" class="input-group-text icon-eye" id="basic-addon2" onclick="mostrar()"></span></div></div><div class="mb-3">DIRECCION<input type="text"class="form-control" name="direccion" id="direccion" aria-describedby="helpId" placeholder="Direccion" value="'+info.direccion+'"></div><div class="mb-3">TELEFONO<input type="text"class="form-control" name="telefono" id="telefono" aria-describedby="helpId" placeholder="Telefono" value="'+info.telefono+'" required></div><div class="mb-3">PERMISO<select name="permiso" id="permiso" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">'+

						<?php
						include_once("../../Modelo/conexion.php"); 
						include_once("../../Modelo/Permiso.php"); 

						$permiso=Permiso::consultarSinDesarrollador();
							//echo ($permiso);
						foreach($permiso as $per){
							?>
							'<option value="<?php echo $per['idPermiso'] ?>"><?php echo $per['nombre'] ?></option>'+
							<?php  
						}
						?>

						'</select></div>'+
						'<div class="mb-3">ESTADO<select name="estado" id="estado" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">'+

						<?php
						include_once("../../Modelo/conexion.php"); 
						include_once("../../Modelo/Estado.php"); 

						$estado=Estado::consultarTodos();
							//echo ($permiso);
						foreach($estado as $es){
							?>
							'<option value="<?php echo $es['idEstado'] ?>"><?php echo $es['nombre'] ?></option>'+
							<?php  
						}
						?>

						'</select></div>'+
						'<div class="mb-3"><input name="" id="" class="btn btn-primary" type="submit" onclick="editarUsuario()" value="Editar Usuario"></div></div></div></div><div class="col-sm-1"></div></div>',
						showConfirmButton:false,
					});
				}
				
			}
		})
	}
	function mostrar(){
		id=document.getElementById("idUsuario").value;
		var x = document.getElementById("clave");
		if (x.type=="text") {
			$.ajax({
				url: 'buscarusuario.php',
				type: "POST",
				dataType: 'html',
				async:true,
				data: {id:id},	
				beforeSend: function(){

				},
				success: function(response){
					
						const info = $.parseJSON(response);
						x.value=info.clave;
						x.type="password";
					
					
				}
			})
		}else{
			$.ajax({
				url: 'buscarusuario.php',
				type: "POST",
				dataType: 'html',
				async:true,
				data: {idEncriptado:id},	
				beforeSend: function(){

				},
				success: function(response){
					
						const info = $.parseJSON(response);
						x.value=info;
						x.type="text";
					

				}
			})
			
		}
		
	}
	function editarUsuario(){
		var editar="";
		var id=document.getElementById("idUsuario").value;
		var nombre=document.getElementById("nombre").value;
		var usuario=document.getElementById("usuario").value;
		var clave=document.getElementById("clave").value;
		var direccion=document.getElementById("direccion").value;
		var telefono=document.getElementById("telefono").value;
		var permiso=document.getElementById("permiso").value;
		var estado=document.getElementById("estado").value;
		//alert("id = "+id+"nombre = "+nombre+"usuario = "+usuario+"clave = "+clave+"direccion = "+direccion+"telefono = "+telefono+"permiso = "+permiso);
		$.ajax({
			url: '../../Controlador/controladorUsuario.php',
			type:'POST',
			async:true,
			data:{editarusuario:editar,id:id,usuario:usuario,nombre:nombre,clave:clave,direccion:direccion,telefono:telefono,permiso:permiso,estado:estado},
			beforeSend: function(){

			},
			success: function(response){
				console.log(response);
				if (response=="EXISTE") {
					Swal.fire({
						
						type: 'error',
						title: 'ERROR...',
						text: 'Ya existe ese usuario!',
						footer: '<a>Debe probar con otro usuario</a>'
					});
					
				}else{
					
					const info = $.parseJSON(response);

					swal.close();
					window.location.reload();
					
				}
				
				
			},
			error:function(error){
				console.log(error);
			}
		});
	}
</script>