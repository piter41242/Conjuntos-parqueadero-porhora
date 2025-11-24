<?php 
if (!$_SESSION) {
	header("Location:./../../index.php");
} 
?>
<link rel="stylesheet" type="text/css" href="../../Resources/sweetalert/css/sweetalert2.css"/>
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
				Agregar Producto
			</div>
			<div class="card-body">
				
				<form action="" method="post" enctype="multipart/form-data">
					<div class="mb-3">
						<label for="codigo" class="form-label">CODIGO</label>
						<input type="text"
						class="form-control" autocomplete="off" name="codigo" id="codigo" aria-describedby="helpId" placeholder="Codigo del producto" required="true">

					</div>
					<div class="mb-3">
						<label for="nombre" class="form-label">NOMBRE</label>
						<input type="text"
						class="form-control" name="nombre" id="nombre" aria-describedby="helpId" autocomplete="off" placeholder="Nombre completo" required="true">

					</div>
					<div class="mb-3">
						<label for="valorCompra" class="form-label">VALOR COMPRA</label>
						<input type="text"
						class="form-control" name="valorCompra" id="valorCompra" aria-describedby="helpId" autocomplete="off" placeholder="Valor de compra" required="true">

					</div>
					<div class="mb-3">
						<label for="valorVenta" class="form-label">VALOR VENTA</label>
						<input type="text"
						class="form-control" name="valorVenta" id="valorVenta" aria-describedby="helpId" autocomplete="off" placeholder="Valor de Venta" required="true">

					</div>
					
					<div class="mb-3">
						<label for="cantidad" class="form-label">CANTIDAD</label>
						<input type="text"
						class="form-control" name="cantidad" id="cantidad" aria-describedby="helpId" autocomplete="off" placeholder="cantidad" required="true">

					</div>
					<div class="mb-3">
						<label for="stok" class="form-label">STOK</label>
						<input type="text"
						class="form-control" name="stok" id="stok" aria-describedby="helpId" autocomplete="off" placeholder="Stok" required="true">

					</div>
					<div class="mb-3">
						<label for="imagen" class="form-control">IMAGEN</label>
						<input class="btn btn-success form-data" type="file" name="archivo[]" id="archivo[]" single="" >
					</div>
					<div class="mb-3">
						<label for="categoria" class="form-label">Categoria</label>
						<select name="categoria" id="categoria" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">
							
							<?php
							include_once("../../Modelo/Categoria.php"); 

							$categoria=Categoria::consultarTodos();
							
							foreach($categoria as $cat){?>
								<option value="<?php echo $cat['idCategoria'] ?>"><?php echo $cat['nombre'] ?></option>
								<?php 
							}
							?>

						</select>
					</div>
					<div class="mb-3">
						<input name="" id="" class="btn btn-primary" type="submit" value="Crear Producto">
						<a href="?controlador=producto&accion=inicio&dive=l4" class="btn btn-success" >Cancelar</a>
					</div>


				</form>
			</div>

		</div>
	</div>
	<div class="col-sm-1"></div>
</div>
<script src="../../Resources/sweetalert/js/sweetalert2.js"></script>
<script  src="../../Resources/js/jquery-latest.js"></script>
<script>
	const valores = window.location.search;

	const urlParams = new URLSearchParams(valores);
	//alert(urlParams);
	var result = urlParams.get('result');

	//alert(result);
	if (result!=null) {
		//alert(result);
		if (result==="existe") {
			swal.fire(
			{
				html:'<h1>YA EXISTE</h1>'
			});

		}else{
			document.getElementById("exito").style.display= "block";
			setTimeout(function(){
				document.getElementById("exito").style.display= "none";
			}, 2000);
		}
		
		
	}else{

	}
</script>