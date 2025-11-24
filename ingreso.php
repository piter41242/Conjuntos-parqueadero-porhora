<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	BIENVENIDO!
	<?php session_start();
		foreach ($_SESSION['usuario'] as $key => $value) {
			echo "\n".$value; 		
		}
	 ?>
</body>
</html>