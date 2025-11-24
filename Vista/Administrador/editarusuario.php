<?php 
if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>


<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<div class="card">
			<div class="card-header">
				Editar Usuario
			</div>
			<div class="card-body">
				
				<form action="" method="post">
					<div class="mb-3">
						<label for="nombre" class="form-label">ID</label>
						<input type="text"
						class="form-control" name="nombre" id="nombre" aria-describedby="helpId" placeholder="Nombre completo" value="<?php echo $usuario->idUsuario?>" readonly="true">

					</div>
					<div class="mb-3">
						<label for="nombre" class="form-label">NOMBRE</label>
						<input type="text"
						class="form-control" name="nombre" id="nombre" aria-describedby="helpId" value="<?php echo $usuario->nombre ?>" placeholder="Nombre completo" required="true">

					</div>
					<div class="mb-3">
						<label for="usuario" class="form-label">USUARIO</label>
						<input type="text"
						class="form-control" name="usuario" id="usuario" aria-describedby="helpId" value="<?php echo $usuario->usuario ?>" placeholder="Apellidos del usuario" required="true">

					</div>
					<div class="input-grou mb-3">
						<label for="clave" class="form-label">CLAVE</label>
						<div class="input-group mb-3">
							<input type="password" name="clave" id="clave" class="form-control" placeholder="Recipient's username" aria-label="Recipient's username" value="<?php echo $usuario->clave?>" aria-describedby="basic-addon2">
							<div class="input-group-append" onclick="mostrarClave()">
								<span class="input-group-text icon-eye" id="basic-addon2"></span>
							</div>
						</div>

					</div>
					<div class="mb-3">
						<label for="telefono" class="form-label">TELEFONO</label>
						<input type="text"
						class="form-control" name="telefono" id="telefono" aria-describedby="helpId" value="<?php echo $usuario->telefono ?>" placeholder="Telefono" required="true">

					</div>
					<div class="mb-3">
						<label for="direccion" class="form-label">DIRECCION</label>
						<input type="text"
						class="form-control" name="direccion" id="direccion" aria-describedby="helpId" value="<?php echo $usuario->direccion ?>" placeholder="Direccion" required="true">
						

					</div>
					<div class="mb-3">
						<label for="permiso" class="form-label">Permiso</label>
						<select name="permiso" id="permiso" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">
							
							<?php
							/*include_once("../../Modelo/Permiso.php"); 

							$permiso=Permiso::consultarTodos();
							echo ($permiso);*/
							foreach($permiso as $per){
								if ($per['idPermiso']==1) { }else{?>
									<?php if ($per['idPermiso']==$usuario->permiso){ ?>
										<option value="<?php echo $per['idPermiso'] ?>" selected><?php echo $per['nombre'] ?></option>	
									<?php }else{ ?>
										<option value="<?php echo $per['idPermiso'] ?>"><?php echo $per['nombre'] ?></option>
									<?php }
								} 
							}
							?>

						</select>
					</div>
					<div class="mb-3">
						<label for="estado" class="form-label">Estado</label>
						<select name="estado" id="estado" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">
							
							<?php
							foreach($estado as $es){
								if ($es['idEstado']==$usuario->estado) {?>
									<option value="<?php echo $es['idEstado'] ?>" selected><?php echo $es['nombre'] ?></option>									
								<?php }else{ ?>
									<option value="<?php echo $es['idEstado'] ?>"><?php echo $es['nombre'] ?></option>
								<?php }
							}
							?>

						</select>
					</div>
					<div class="mb-3">
						<input name="" id="" class="btn btn-primary" type="submit" value="Modificar Usuario">
						<a href="?controlador=usuario&accion=usuario&dive=l3" class="btn btn-success" >Cancelar</a>
					</div>


				</form>
			</div>

		</div>
	</div>
	<div class="col-sm-1"></div>
</div>
<script>
	function mostrarClave(){
		var tipo = document.getElementById("clave");
		if(tipo.type == "password"){
			tipo.type = "text";
		}else{
			tipo.type = "password";
		}
	}
</script>

