<?php 


include_once("../../Modelo/conexion.php");
include_once("../../Modelo/Producto.php");

include_once("../../Modelo/Categoria.php");

require_once("../../Resources/Classes/PHPExcel.php");
BD::crearInstancia();
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Toronto'));
$fechaActual = $Object->format("Y-m-d H:i:s");
$output = "";

$producto=Producto::consultarTodos();
$categoria=Categoria::consultarTodos();
	//print_r($detalle);

$output = "";
$output .= "<table border=1 >";
$output .= "<thead>";
$output .= "<tr >";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>ID</th>";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>CODIGO</th>";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>NOMBRE</th>";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR COMPRA</th>";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>VALOR VENTA</th>";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>CANTIDAD</th>";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>STOK</th>";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>IMAGEN</th>";
$output .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>CATEGORIA</th>";
$output .= "</tr>";
$output .= "</thead>";
$output .= "<tbody>";

foreach ($producto as $key => $value) {
	if ($value['cantidad']<=$value['stok']) {
		$output .= "<tr style='background-color:red'>";
		$output .= "<td>".$value['idProducto']."</td>";
		$output .= "<td>".$value['codigo']."</td>";
		$output .= "<td>".$value['nombre']."</td>";

		$output .= "<td>".$value['valorCompra']."</td>";
		$output .= "<td>".$value['valorVenta']."</td>";
		$output .= "<td>".$value['cantidad']."</td>";
		$output .= "<td>".$value['stok']."</td>";
		$output .= "<td>".$value['imagen']."</td>";
		$output .= "<td>".$value['categoria']."</td>";

		$output .= "</tr>";
	}else{
		$output .= "<tr >";
		$output .= "<td>".$value['idProducto']."</td>";
		$output .= "<td>".$value['codigo']."</td>";
		$output .= "<td>".$value['nombre']."</td>";

		$output .= "<td>".$value['valorCompra']."</td>";
		$output .= "<td>".$value['valorVenta']."</td>";
		$output .= "<td>".$value['cantidad']."</td>";
		$output .= "<td>".$value['stok']."</td>";
		$output .= "<td>".$value['imagen']."</td>";
		$output .= "<td>".$value['categoria']."</td>";

		$output .= "</tr>";
	}
}

$output .= "</tbody>";
$output .= "</table>";

//otra


echo $output;
$output2 ="";
$output2 .= "<table border=1 >";
$output2 .= "<thead>";
$output2 .= "<tr >";
$output2 .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>ID</th>";
$output2 .= "<th style='background-color: #0000FF;color:#fff;text-align:center;width:auto;'>NOMBRE</th>";
$output2 .= "</tr>";
$output2 .= "</thead>";
$output2 .= "<tbody>";
foreach ($categoria as $key => $value1) {
	$output2 .= "<tr>";
	$output2 .= "<td>".$value1['idCategoria']."</td>";
	$output2 .= "<td>".$value1['nombre']."</td>";
	

	$output2 .= "</tr>";
}

$output2 .= "</tbody>";
$output2 .= "</table>";
header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");    
header("Content-Disposition: attachment;filename=Productos_".$fechaActual.".xls");
header("Cache-Control: max-age=0");
echo $output2;





?>