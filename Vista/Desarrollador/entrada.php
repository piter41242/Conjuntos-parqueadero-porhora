
<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/entradaDesarrollador.css">
<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<?php 
		include_once("../../Modelo/conexion.php");
		include_once("../../Modelo/Negocio.php");
		include_once("../../Modelo/Usuario.php");
		BD::crearInstancia();
		$negocio = Negocio::consultarTodos();
		$usuarios = Usuario::consultarTodos();
		$contadorNegocio = count($negocio);
		$contadorUsuario = count($usuarios);
		 ?>
		 <div class="row">
		 	<div class="col-sm-1"></div>
		 	<div id="divN" class="col-sm-5">
		 		<h1>NEGOCIOS</h1>
		 		<br/>
		 		<h3> <?php echo $contadorNegocio ?></h3>
		 	</div>
		 	<div id="divU" class="col-sm-5">
		 		<h1>USUARIOS</h1>
		 		<br/>
		 		<h3> <?php echo $contadorUsuario ?></h3>
		 	</div>
		 	<div class="col-sm-1"></div>
		 </div>
	</div>
	<div class="col-sm-1"></div>
</div>
