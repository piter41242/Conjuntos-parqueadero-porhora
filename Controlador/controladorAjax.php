<?php 
include_once("../Modelo/conexion.php");
include_once("../Modelo/Vehiculo.php");
include_once("../Modelo/Cliente.php");
include_once("../Modelo/Tarifa.php");
session_start();

if (isset($_POST['cliente'])) {
	$html="";
	$nombre=$_POST['cliente'];
	if ($nombre == "") {
		$clienteId=Vehiculo::consultarTodosInner();
		foreach ($clienteId as $key => $us) {
			if ($us['placa']=='CASUAL'||$us['placa']=='casual') {
				
			}else{
				$html .= '<tr class="table-danger">';

				$html .= '<td data-titulo="Nombre:">'.$us['nombreCliente'].'</td>';
				$html .= '<td data-titulo="Telefono:">'.$us['telefono'].'</td>';

				$html .= '<td data-titulo="Correo:">'.$us['correo'].'</td>';
				$html .= '<td data-titulo="Modelo:">'.$us['modelo'].'</td>';
				$html .= '<td data-titulo="Color:">'.$us['color'].'</td>';
				$html .= '<td data-titulo="Placa:">'.$us['placa'].'</td>';
				

				$html .= '<td>
				<a class="btn btn-success"
				onclick="editarCliente('.$us['idVehiculo'].')" >Editar</a><a class="btn btn-danger" onclick="eliminarCliente('.$us['idVehiculo'].')" >Eliminar</a>
				</td>';
				$html .='</tr>';	
			}
			
		}

		
		
	}else{
		$clienteId=Vehiculo::consultarTodosInnerFiltro($nombre);

		foreach ($clienteId as $key => $us) {
			if ($us['placa']=='CASUAL'||$us['placa']=='casual') {
				
			}else{
			//print_r($cliente);	
				$html .= '<tr class="table-danger">';

				$html .= '<td data-titulo="Nombre:">'.$us['nombreCliente'].'</td>';
				$html .= '<td data-titulo="Telefono:">'.$us['telefono'].'</td>';

				$html .= '<td data-titulo="Correo:">'.$us['correo'].'</td>';
				$html .= '<td data-titulo="Modelo:">'.$us['modelo'].'</td>';
				$html .= '<td data-titulo="Color:">'.$us['color'].'</td>';
				$html .= '<td data-titulo="Placa:">'.$us['placa'].'</td>';
				

				$html .= '<td>
				<a class="btn btn-success"
				onclick="editarCliente('.$us['idVehiculo'].')" >Editar</a><a class="btn btn-danger" onclick="eliminarCliente('.$us['idVehiculo'].')" >Eliminar</a>
				</td>';
				$html .='</tr>';
			}
		}
		
	}
	print_r ($html);
}

?>