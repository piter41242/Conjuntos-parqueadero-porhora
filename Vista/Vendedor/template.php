<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="../../Resources/sweetalert/css/sweetalert2.css"/>
        
        <link rel="stylesheet" href="../../Resources/css/inicio.css"/>
        <link rel="stylesheet" type="text/css" href="../../Resources/css/menu.css"/>
        <link rel="stylesheet" type="text/css" href="../../Resources/css/fonts.css"/>
        <link rel="shortcut icon"  style="border-radius: 15px;"  href="../../Resources/img/logotipo.ico"/>
    <link rel="stylesheet" href="../../Resources/bootstrap/css/bootstrap.min.css"/>
    <title>POS VENTA</title>
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"/>
</head>
<body >
	<header >
        <div class="menu_bar">
            <a href="#" class="bt-menu"><span class="icon-list2"></span>Menu</a>
        </div>
        <nav >
            
            <ul >
                <li class="l1"  ><img src="../../Resources/img/1.ico" style="margin-top: 10%;" width="50" height="50"/></li>
                <li class="l2" ><a href="?controlador=usuario&accion=inicio&dive=l2"><span class="icon-home3"></span>Inicio</a></li>
                <!--<li class="l3" ><a href="?controlador=cliente&accion=inicio&dive=l3"><span class="icon-users"></span>Clientes</a></li>-->
                <li class="l4" ><a href="?controlador=gastos&accion=inicioVendedor&dive=l4"><span class="icon-exit"></span>Gastos</a></li>

                <li class="l5" ><a href="?controlador=cierre&accion=inicioVendedor&dive=l5"><span class="icon-bell"></span>Cierre</a></li>
                <!--<li class="l6" ><a href="?controlador=credito&accion=inicio&dive=l6"><span class="icon-coin-dollar"></span>C X C</a></li>-->
                <li class="l7" ><a href="?controlador=entrada&accion=inicio&dive=l7"><span class="icon-clipboard"></span>Salidas</a></li>
                <li class="l8" ><a href=""><span class="icon-user-plus"></span><?php echo $_SESSION['usuario']['nombre'] ?></a></li>
                <li class="sesion l9"><a href="?controlador=usuario&accion=cerrarSesion"><span class="icon-switch"></span>Cerrar sesión</a></li>              
            </ul>
        </nav>
    </header>
    
    <div id="idForm">
             <?php include_once("ruteador.php");?>
        

    </div>
    <script src="../../Resources/sweetalert/js/sweetalert2.js"></script>
    
    <script  src="../../Resources/js/jquery-latest.js"></script>
    <script src="../../Resources/bootstrap/js/bootstrap.js"></script>
    <script  src="../../Resources/js/menu.js"></script>
    <script>
        window.onload = color();
        function color() {

            var a = document.getElementsByClassName("<?php echo $_GET['dive'] ?>");
            a[0].style.backgroundColor = "#090B61";
        }
    </script>
	
</body>
</html>