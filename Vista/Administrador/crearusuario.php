<?php 
if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>


<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<div class="card">
			<div class="card-header">
				Agregar Usuario
			</div>
			<div class="card-body">
				
				<form action="" method="post">
					<div class="mb-3">
						<label for="nombre" class="form-label">NOMBRE</label>
						<input type="text"
						class="form-control" name="nombre" id="nombre" aria-describedby="helpId" placeholder="Nombre completo" required="true">

					</div>
					<div class="mb-3">
						<label for="usuario" class="form-label">USUARIO</label>
						<input type="text"
						class="form-control" name="usuario" id="usuario" aria-describedby="helpId" placeholder="Usuario" required="true">

					</div>
					<div class="mb-3">
						<label for="clave" class="form-label">CLAVE</label>
						<input type="password"
						class="form-control" name="clave" id="clave" aria-describedby="helpId" placeholder="Clave de seguridad" required="true">

					</div>
					<div class="mb-3">
						<label for="direccion" class="form-label">DIRECCION</label>
						<input type="text"
						class="form-control" name="direccion" id="direccion" aria-describedby="helpId" placeholder="Direccion" required="true">

					</div>
					<div class="mb-3">
						<label for="telefono" class="form-label">TELEFONO</label>
						<input type="text"
						class="form-control" name="telefono" id="telefono" aria-describedby="helpId" placeholder="Telefono" required="true">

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
									<option value="<?php echo $per['idPermiso'] ?>"><?php echo $per['nombre'] ?></option>
								<?php } 
							}
							?>

						</select>
					</div>
					<div class="mb-3">
						<label for="estado" class="form-label">Estado</label>
						<select name="estado" id="estado" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" required="true">
							
							<?php
							/*include_once("../../Modelo/Permiso.php"); 

							$permiso=Permiso::consultarTodos();
							echo ($permiso);*/
							foreach($estado as $es){?>
									<option value="<?php echo $es['idEstado'] ?>"><?php echo $es['nombre'] ?></option>
								<?php  
							}
							?>

						</select>
					</div>
					
					<div class="mb-3">
						<input name="" id="" class="btn btn-primary" type="submit" value="Crear Usuario">
						<a href="?controlador=usuario&accion=usuario&dive=l3" class="btn btn-success" >Volver</a>
					</div>


				</form>
			</div>

		</div>
	</div>
	<div class="col-sm-1"></div>
</div>


