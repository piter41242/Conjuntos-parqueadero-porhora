<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Parqueadero</title>
	<link rel="stylesheet" href="Resources/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="Resources/css/fonts.css">
	<link rel="stylesheet" href="Resources/css/index.css">
	<link rel="stylesheet" href="Resources/sweetalert/css/sweetalert2.css">
</head>
<body>
	<div class="container py-5 h-100">
		<div class="row d-flex justify-content-center align-items-center h-100">

			<div class="col col-xl-10">
				<div class="card" >
					<div class="row g-0">
						<div class="col-md-6 col-lg-5 d-none d-md-block">
							<img src="Resources/img/parking.jpg"
							alt="login form" class="img-fluid" style="width:100%; height: 100%"  />
						</div>
						<div class="col-md-6 col-lg-7 d-flex align-items-center">
							<div class="card-body p-4 p-lg-5 text-black">

								<form method="POST" action="Controlador/controlador_sesion.php">

									<div class="d-flex align-items-center mb-3 pb-1" id="log">
										<i class="fas fa-cubes fa-2x me-3" ></i>
										<span class="h1 fw-bold mb-0">SISTEMA POS PARQUEADERO</span>
									</div>
									<div class="form-outline mb-4">
										<div class="input-group-text">
											<span class="icon-user"></span>
											<input type="text" id="usuario" name="usuario" placeholder="Usuario" class="form-control form-control-lg" style="width: 100%;" />
										</div>
									</div>

									<div class="form-outline mb-4">
										<div class="input-group-text">
											<span class="icon-key"></span>
											<input type="password" id="clave" name="clave" placeholder="Clave" class="form-control form-control-lg" style="width: 100%;" />
										</div>

									</div>


									<div class="pt-1 mb-4">
										<input class="btn btn-primary "  name="btnAceptar"  id="btnAceptar" type="submit"  value="ACEPTAR"></input>
									</div>


								</form>

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="Resources/sweetalert/js/sweetalert2.all.min.js"></script>
	<script  src="Resources/js/jquery-latest.js"></script>
	<script>
		window.onload = alert1(); 
		function alert1(){
			var vars = window.location.search;
			//Creamos la instancia
			const ps = new URLSearchParams(vars);

//Accedemos a los valores
			var valor = ps.get('ps');
			
			if (!vars) {


			}else{
				if (valor=="bloqueo") {
					Swal({
						type: 'error',
						title: 'error...',
						text: 'Usuario Bloqueado',
						footer: '<a href="">Contacte al administrador?</a>'
					});	
				}else if(valor=="login"){
					Swal({
						type: 'error',
						title: 'error...',
						text: 'Usuario o clave Incorrectos!',
						footer: '<a href="">Deve registrarse en el sistema?</a>'
					})	
				}
				
			}



		}

	</script>
</body>

</html>
