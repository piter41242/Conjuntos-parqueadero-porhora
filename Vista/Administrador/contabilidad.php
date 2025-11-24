
<?php if (!$_SESSION) {
	header("Location:./../../index.php");
} ?>
<link rel="stylesheet" href="../../Resources/css/entradaAdministrador.css">
<link rel="stylesheet" href="../../Resources/css/tablaLarga.css">

<div class="row">
	<div class="col-sm-1"></div>
	<div class="col-sm-10">
		<?php 
		include_once("../../Modelo/conexion.php");
		include_once("../../Modelo/Negocio.php");
		include_once("../../Modelo/Usuario.php");
		BD::crearInstancia();
		$negocio = Negocio::consultarTodos();
		$usuarios = Usuario::consultarTodosInner($_SESSION['usuario']['negocio']);
		$contadorNegocio = count($negocio);
		$contadorUsuario = count($usuarios);
		?>
		<style>
			div div div input{
				width: 100%;
			}
		</style>
		<div class="row">
			
			<div class="row">
				
				<div class="col-sm-4">
					<input type="button" value="Ventas por fecha" onclick="ventaFechas()" class="btn btn-info" >
				</div>
				<div class="col-sm-4">
					<input type="button" value="Gastos por fecha" onclick="gastosFechas()" class="btn btn-success" >
				</div>
				<div class="col-sm-4">
					<input type="button" value="Utilidad por fecha" onclick="utilidadFechas()" class="btn btn-warning" >
				</div>
			</div>

			
		</div>
		<hr/>
		<div class="row">
			<div id="datos">
				<table class="table" >
					<thead class="table-primary" id="thead">
						
					</thead>
					<tbody id="tbody">

					</tbody>
				</table>
			</div>
		</div>
	</div>
	<script>

		function ventaFechas(){
			var x = document.getElementById("tablaId");
			if (!x) {
				Swal.fire({
					html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><label for="nacimiento">Fecha Inicio<small></small></label><input type="date" id="inicio"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-5"><label for="nacimiento">Fecha Final<small></small></label><input type="date" id="fin"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-1"></div></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="button" value="Consultar" onclick="consultarVenta()" class="btn btn-warning"></div><div class="col-sm-1"></div></div>',

					showConfirmButton:false
				});
			}else{
				x.remove();
				Swal.fire({
					html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><label for="nacimiento">Fecha Inicio<small></small></label><input type="date" id="inicio"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-5"><label for="nacimiento">Fecha Final<small></small></label><input type="date" id="fin"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-1"></div></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="button" value="Consultar" onclick="consultarVenta()" class="btn btn-warning"></div><div class="col-sm-1"></div></div>',

					showConfirmButton:false
				});
			}

		}
		function consultarVenta(){
			var venta="true";
			var fecha1 =document.getElementById("inicio").value;
			var fecha2 = document.getElementById("fin").value;
			formato = new Intl.NumberFormat('en-US');
			$.ajax({
				url: 'respuestaContabilidad.php',
				type: "POST",
				dataType: 'html',
				async:true,
				data:{venta:venta,fecha1:fecha1,fechafin:fecha2},
			}).done(function(respuesta){
				$("#datos").html(respuesta);
				swal.close();
			}).fail(function(){
				console.log("error");
			});

		}
		function gastosFechas(){

			var x = document.getElementById("tablaId");
			if (!x) {
				Swal.fire({
					html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><label for="nacimiento">Fecha Inicio<small></small></label><input type="date" id="inicio"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-5"><label for="nacimiento">Fecha Final<small></small></label><input type="date" id="fin"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-1"></div></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="button" value="Consultar" onclick="consultarGasto()" class="btn btn-warning"></div><div class="col-sm-1"></div></div>',

					showConfirmButton:false
				});
			}else{
				x.remove();
				Swal.fire({
					html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><label for="nacimiento">Fecha Inicio<small></small></label><input type="date" id="inicio"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-5"><label for="nacimiento">Fecha Final<small></small></label><input type="date" id="fin"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-1"></div></div></div></br><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="button" value="Consultar" onclick="consultarGasto()" class="btn btn-warning"></div><div class="col-sm-1"></div></div>',

					showConfirmButton:false
				});
				
			}
		}
		function consultarGasto(){
			var gasto="true";
			var fecha1 =document.getElementById("inicio").value;
			var fecha2 = document.getElementById("fin").value;
			formato = new Intl.NumberFormat('en-US');

			$.ajax({
				url: 'respuestaContabilidad.php',
				type: "POST",
				dataType: 'html',
				async:true,
				data:{gasto:gasto,fecha1:fecha1,fechafin:fecha2},
			}).done(function(respuesta){
				$("#datos").html(respuesta);
				swal.close();
			}).fail(function(){
				console.log("error");
			});
		}
		function utilidadFechas(){

			var x = document.getElementById("tablaId");

			if (!x) {
				//x.remove();
				Swal.fire({
					html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><label for="nacimiento">Fecha Inicio<small></small></label><input type="date" id="inicio"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-5"><label for="nacimiento">Fecha Final<small></small></label><input type="date" id="fin"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-1"></div></div></div></br><h6>Usuario:</h6><select name="usuario" id="usuario" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example"><option value="0" >Todos</option><?php foreach ($usuarios as $key => $value) {?>'+
					'<option value="<?php echo $value['idUsuario'] ?>"><?php echo $value['nombre'] ?></option>'+
					'<?php } ?>'+
					'</select><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="button" value="Consultar" onclick="consultarUtilidad()" class="btn btn-warning"></div><div class="col-sm-1"></div></div>',

					showConfirmButton:false
				});
			}else{
				x.remove();
				Swal.fire({
					html: '<div class="row"><div class="col-sm-1"></div><div class="col-sm-5"><label for="nacimiento">Fecha Inicio<small></small></label><input type="date" id="inicio"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-5"><label for="nacimiento">Fecha Final<small></small></label><input type="date" id="fin"  name="nacimiento"  class="sm-form-control"></div><div class="col-sm-1"></div></div></div></br><h6>Usuario:</h6><select name="usuario" id="usuario" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example"><option value="0" >Todos</option><?php foreach ($usuarios as $key => $value) {?>'+
					'<option value="<?php echo $value['idUsuario'] ?>"><?php echo $value['nombre'] ?></option>'+
					'<?php } ?>'+
					'</select><div class="row"><div class="col-sm-1"></div><div class="col-sm-10"><input type="button" value="Consultar" onclick="consultarUtilidad()" class="btn btn-warning"></div><div class="col-sm-1"></div></div>',

					showConfirmButton:false
				});



			}
			
		}
		function consultarUtilidad(){
			
			var utilidad="true";
			var fecha1 =document.getElementById("inicio").value;
			var fecha2 = document.getElementById("fin").value;
			var usuario = document.getElementById("usuario").value;
			


			$.ajax(
			{

				url: 'respuestaContabilidad.php',
				type: "POST",
				dataType: "html",
				async:true,
				data:{utilidad:utilidad,fecha1:fecha1,fechafin:fecha2,usuario:usuario},
			}).done(function(respuesta){
				$("#datos").html(respuesta);
				swal.close();
			}).fail(function(){
				console.log("error");
			});
		}
		
		function exportarExcel(){
			var exportar ="x";	
			var fecha1 =document.getElementById("fecha1").value;
			var fecha2 = document.getElementById("fecha2").value;
			var usuario = document.getElementById("usuario").value;
			window.open("../../Vista/Administrador/exportar.php?fecha1="+fecha1+"&fecha2="+fecha2+"&usuario="+usuario);


		}
	</script>
