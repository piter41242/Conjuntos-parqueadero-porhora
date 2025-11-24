<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Producto.php");
BD::crearInstancia();
if ($_POST) {
	$codigo=$_POST['codigo'];
	$cantidad=$_POST['cantidad'];
	$busqueda=Producto::buscarId($codigo);
	Producto::modificar($busqueda->cantidad+$cantidad,$codigo);
}


 ?>