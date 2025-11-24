<?php 
include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Producto.php");

session_start();

if (isset($_POST['buscar'])) {
	$buscar=$_POST['buscar'];
	$producto=Producto::buscarNombre($buscar);
	print_r($producto);
	$html="";
	if (!$producto) {
		$html .= '<tr class="table-danger">';
		$html .= '<td data-titulo="ID:">NO HAY PRODUCTO </td>';
		$html .= '</tr>';
	}else{
		foreach ($producto as  $value) {

			$html .= '<tr class="table-danger">
			<td data-titulo="Codigo:">'.$value['id'].'</td>
			<td data-titulo="Codigo:">'.$value['codigo'].'</td>
			<td data-titulo="Nombre:">'.$value['nombre'].'</td>
			<td data-titulo="Compra:">'.number_format($value['valorCompra']).'</td>
			<td data-titulo="Valor:">'.number_format($value['valorVenta']).'</td>
			<td data-titulo="Cantidad:">'.$value['cantidad'].'</td>
			<td data-titulo="Stok:">'.$value['stok'].'</td>
			<td data-titulo="Imagen:"><img src="'.$value['imagen'].'" alt="" width="50" height="50"></td>
			<td data-titulo="Categoria:">'.$value['nombreCategoria'].'</td>

			<td>

			<a class="btn btn-success" href="?controlador=producto&accion=editar&dive=l4&id='.$value['id'].'">Editar</a>

			<a class="btn btn-danger" onclick="eliminar('.$value['id'].')" >Eliminar</a>
			<a class="btn btn-primary" onclick="agregarCantidad('.$value['id'].')" >Agregar</a>
			</td>
			</tr>';
		}
	}
	print_r($html);
}

?>