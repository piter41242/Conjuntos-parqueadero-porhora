<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/tablaLarga.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<label>PRODUCTOS       Inversión $ <?php
		include_once("../../Modelo/conexion.php");
		include_once("../../Modelo/Producto.php");
		BD::crearInstancia();
		 $inversion=0;$contador=0;  $inver=Producto::consultarTodos();
			foreach ($inver as $value) {
			 	$inversion+=$value['valorCompra']*$value['cantidad'];
			 	$contador+=$value['cantidad'];
			 } echo number_format($inversion); ?>    Cantidad Productos  <?php 
				echo $contador;
			 ?>
		</label>
	</div>
	<div class="col-sm-1"></div>
	
</div>
<br/>
<div class="row">
	<div class="col-sm-1"></div>	
	<div class="col-sm-10">
		<a name="" id="" class="btn btn-success" href="?controlador=producto&accion=crear&dive=l4" role="button">Agregar Producto</a>
		<a name="" id="" class="btn btn-success" onclick="crearCategoria()" role="button">Agregar Categoria</a>
		<a name="" id="" class="btn btn-primary" onclick="exportar()" role="button">Exportar Excel</a>

		<div id="exito" style="display:none" class="alert alert-success" role="alert">
			Categoria creada con exito!
		</div>
		<hr>
	</div>
	<div class="col-sm-1"></div>
</div>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<div class="input-group mb-3">
			<input style="float: right;" type="text" class="form-control" placeholder="Buscar" id="buscar" name="buscar" onkeyup="buscar1()" autocomplete="off">
			<div class="input-group-append" >
				<span class="input-group-text icon-search"  id="basic-addon2"></span>
			</div>
		</div>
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
					<th>CODIGO</th>
					<th>NOMBRE</th>
					<th>VALOR COMPRA</th>
					<th>VALOR VENTA</th>
					<th>CANTIDAD</th>
					<th>STOCK</th>
					<th>IMAGEN</th>
					<th>CATEGORIA</th>
					<th></th>
				</tr>
			</thead>
			<tbody id="tbodyProductos">
				<form method="POST">
					<?php foreach ($producto as $us) {?>

						

						<tr class="table-danger">
							<td data-titulo="ID:"><?php echo$us['id'] ?></td>
							<td data-titulo="Codigo:"><?php echo$us['codigo'] ?></td>
							<td data-titulo="Nombre:"><?php echo$us['nombre'] ?></td>
							<td data-titulo="Compra:"><?php echo number_format($us['valorCompra']) ?></td>
							<td data-titulo="Valor:"><?php echo number_format($us['valorVenta'] )?></td>
							<td data-titulo="Cantidad:"><?php echo$us['cantidad'] ?></td>
							<td data-titulo="Stok:"><?php echo$us['stok'] ?></td>
							<td data-titulo="Imagen:"><img src="<?php echo $us['imagen'] ?>" alt="" width="50" height="50"></td>
							<td data-titulo="Categoria:"><?php echo$us['nombreCategoria'] ?></td>
							

							
							<td>

								<a class="btn btn-success" href="?controlador=producto&accion=editar&dive=l4&id=<?php echo $us['id'] ?>">Editar</a>

								<a class="btn btn-danger" onclick="eliminar(<?php echo $us['id']?>)" >Eliminar</a>
								<a class="btn btn-primary" onclick="agregarCantidad(<?php echo $us['id']?>)" >Agregar</a>
							</td>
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
	const valores = window.location.search;

	const urlParams = new URLSearchParams(valores);
	//alert(urlParams);
	var result = urlParams.get('result');

	//alert(result);
	if (result==="existe") {
			swal.fire(
			{
				html:'<h1>YA EXISTE</h1>'
			});

		}
	if (result!=null) {
		document.getElementById("exito").style.display= "block";
		setTimeout(function(){
			document.getElementById("exito").style.display= "none";
		}, 2000);
		
	}else{

	}
	function agregarCantidad(val){
		Swal.fire({
			html: '<div class="row"><label>AGREGAR</label><div class="col-sm-1"></div><div class="col-sm-10"><br/><input readonly="true" type="hidden" value="'+val+'" class="form-control" id="codigo" placeholder="Codigo"></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input  class="form-control" type="text" id="cantidad" autocomplete="true" placeholder="cantidad" autofocus></div><div class="col-sm-1"></div></div><br/><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="button" onclick="agregar()" value="Aceptar" class="btn btn-primary"></div><div class="col-sm-1"></div></div>',

			showConfirmButton:false
		});
	}
	function exportar(){
		window.open("../../Vista/Administrador/exportarbase.php");
	}
	function agregar(){
		var codigo = document.getElementById("codigo").value;
		var cantidad = document.getElementById("cantidad").value;
		//alert(codigo+" "+cantidad);
		$.ajax(
		{

			url: 'agregarcantidad.php',
			type: "POST",
			async:true,
			data:{codigo:codigo,cantidad:cantidad},
			beforeSend: function(){

			},
			success: function(response){
				if (response == "NO") {
					const dataconst="No hay datos";
				}else{
					//imprimo el valor del php
					//console.log(response);
					//const info = $.parseJSON(response);
					//ya convertido en JSON
					//console.log(info);
					window.location="?controlador=producto&accion=inicio&dive=l4";

				}
				
			},
			error:function(error){
				console.log(error);
			}
			
		})
	}
	function crearCategoria(){
		Swal.fire({
			html: '<form method="POST" action="?controlador=categoria&accion=crear"><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><label for="">Agregar Categoria</label></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><h6>Nombre: </h6></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input class="form-control"  type="text"  name="nombre" placeholder="Nombre"></div><div class="col-sm-1"></div></div><div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><input type="submit" style="width:100%" class="btn btn-primary" value="Crear"></div><div class="col-sm-5"><a href="?controlador=producto&accion=inicio&dive=l4" style="width:100%" class="btn btn-success" >Volver</a></div><div class="col-sm-1"></div></div></form>',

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
	function buscar1(){
		//alert("Buscar");
		var x = document.getElementById("buscar").value;
		//alert(x);
		$.ajax({
			url:'buscarproducto.php',
			type:'POST',
			dataType:'html',
			async:true,
			data:{buscar:x},
		}).done(function(respuesta){

			if (respuesta==="NO") {
				alert("NO HAY PRODUCTOS");
			}else{
				$("#tbodyProductos").html(respuesta);
			}
		}).fail(function(){
			console.log("error");
		});
	}
</script>