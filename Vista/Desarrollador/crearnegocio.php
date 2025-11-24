<?php 
if (!$_SESSION) {
	header("Location:./../../index.php");
} 
?>

<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<div id="exito" style="display:none" class="alert alert-success" role="alert">
			Producto creado con exito!
		</div>
		<div  id="error" style="display:none" class="alert alert-danger" role="alert">
			Error al crear producto!
		</div>
	</div>
	<div class="col-sm-1"></div>
</div>
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<div class="card">
			<div class="card-header">
				Agregar Negocio
			</div>
			<div class="card-body">
				
				<form action="" method="post" enctype="multipart/form-data">
					<div class="mb-3">
						<label for="codigo" class="form-label">NIT</label>
						<input type="text"
						class="form-control" name="nit" id="Nit" aria-describedby="helpId" placeholder="Nit de la empresa" required="true">

					</div>
					<div class="mb-3">
						<label for="nombre" class="form-label">NOMBRE</label>
						<input type="text"
						class="form-control" name="nombre" id="nombre" aria-describedby="helpId" placeholder="Nombre completo" required="true">

					</div>
					<div class="mb-3">
						<label for="valorCompra" class="form-label">DIRECCION</label>
						<input type="text"
						class="form-control" name="direccion" id="direccion" aria-describedby="helpId" placeholder="Direccion" required="true">

					</div>
					<div class="mb-3">
						<label for="valorVenta" class="form-label">TELEFONO</label>
						<input type="text"
						class="form-control" name="telefono" id="telefono" aria-describedby="helpId" placeholder="Telefono" required="true">

					</div>
					<div class="mb-3">
						<label for="correo" class="form-label">CORREO</label>
						<input type="text"
						class="form-control" name="correo" id="correo" aria-describedby="helpId" placeholder="Correo" required="true">

					</div>

					<div class="mb-3">
						<label for="archivo" class="form-control">LOGO</label>
						<input class="btn btn-success form-data" type="file" name="archivo[]" id="archivo[]" single="" required="true">
					</div>
					
					<div class="mb-3">
						<input name="" id="" class="btn btn-primary" type="submit" value="Crear Negocio">
						<a href="?controlador=negocio&accion=inicio&dive=l4" class="btn btn-success" >Cancelar</a>
					</div>


				</form>
			</div>

		</div>
	</div>
	<div class="col-sm-1"></div>
</div>
<script  src="../../Resources/js/jquery-latest.js"></script>
<script>
	const valores = window.location.search;

	const urlParams = new URLSearchParams(valores);
	//alert(urlParams);
	var result = urlParams.get('result');

	//alert(result);
	if (result!=null) {
		document.getElementById("exito").style.display= "block";
		setTimeout(function(){
			document.getElementById("exito").style.display= "none";
		}, 2000);
		
	}else{

	}
</script>