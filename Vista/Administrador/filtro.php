<?php 
include_once('../../Controlador/ticket/autoload.php');
include_once('../../Modelo/conexion.php');
include_once('../../Modelo/Negocio.php');
include_once('../../Modelo/Venta.php');
include_once('../../Modelo/Detalleventa.php');
include_once('../../Modelo/Cliente.php');
include_once('../../Modelo/Producto.php');
include_once('../../Modelo/Credito.php');
include_once('../../Modelo/Detallecredito.php');
session_start();
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
if (isset($_POST['filtro'])) {
	$filtro=$_POST['filtro'];
	$html="";
	$venta=Venta::buscarFiltroInner($filtro);
	$html .= '<form  method="POST">';
	foreach ($venta as $value) {
		$html .= '<tr class="table-danger">';
		$html .= '<td data-titulo="ID:">'.$value['idVenta'].'</td>';
		$html .= '<td data-titulo="FECHA:">'.$value['fecha'].'</td>';
		$html .= '<td data-titulo="TOTAL:">'.$value['total'].'</td>';
		$html .= '<td data-titulo="VENDEDOR:">'.$value['nombreUsuario'].'</td>';
		$html .= '<td data-titulo="CLIENTE:">'.$value['nombreCliente'].'</td>';
		$html .= '<td data-titulo="MODO PAGO:">'.$value['nombreModopago'].'</td>';
		$html .= '<td><a class="btn btn-success icon-cog" onclick="detalleVenta('.$value['idVenta'].')"></a>';
		$html .= '<a class="btn btn-danger icon-cross" onclick="eliminar('.$value['idVenta'].'"></a></td>';
		$html .= '</tr>';


	}
	$html .= '</form>';
	print_r($html);
}
if (isset($_POST['filtroventas'])) {
	$id=$_POST['filtroventas'];
	$venta=Detalleventa::buscarVentaInner($id);
	$html="";
	foreach ($venta as $value) {
		$html .= '<tr class="table-danger">';
		$html .= '<td data-titulo="ID:">'.$value['venta'].'</td>';
		$html .= '<td data-titulo="PRODUCTO:">'.$value['nombreProducto'].'</td>';
		$html .= '<td data-titulo="CANTIDAD:">'.$value['cantidad'].'</td>';
		$html .= '<td data-titulo="SUBTOTAL:">'.$value['subtotal'].'</td>';
	
		$html .= '<td><a class="btn btn-danger icon-cross" onclick="eliminar('.$value['idDetventa'].')"></a></td>';

		$html .= '</tr>';


	}

	print_r($html);
}
if (isset($_POST['eliminarid'])) {
	$id=$_POST['eliminarid'];
	$venta=Detalleventa::consultarId($id);
	$html="";
	foreach ($venta as $value) {
		$html .= '<tr class="table-danger">';
		$html .= '<td data-titulo="ID:">'.$value['venta'].'</td>';
		$html .= '<td data-titulo="PRODUCTO:">'.$value['nombreProducto'].'</td>';
		$html .= '<td data-titulo="CANTIDAD:">'.$value['cantidad'].'</td>';
		$html .= '<td data-titulo="SUBTOTAL:">'.$value['subtotal'].'</td>';
	
		$html .= '<td><a class="btn btn-danger icon-cross" onclick="eliminar('.$value['idDetventa'].')"></a></td>';

		$html .= '</tr>';


	}

	print_r($html);
}
?>