<?php 
	class Vehiculo
	{
		
		public $idVehiculo;
		public $placa;
		public $modelo;
		public $color;
		public $cliente;

		
		public function __construct($idVehiculo,$placa,$modelo,$color,$cliente)
		{
			
			$this->idVehiculo=$idVehiculo;
			$this->placa=$placa;
			$this->modelo=$modelo;
			$this->color=$color;	
			$this->cliente=$cliente;
		}
		public static function consultarTodos(){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * from vehiculo");
			foreach ($sql->fetchAll() as $vehiculo) {
				$listVehiculo[]=$vehiculo;

			}
			return $listVehiculo;
		}
		public static function consultarTodosInner(){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT v.idVehiculo as idVehiculo, v.placa as placa, v.modelo as modelo, v.color as color, v.cliente as cliente, c.nombre as nombreCliente , c.telefono as telefono, c.correo as correo from vehiculo as v INNER JOIN cliente as c on c.idCliente=v.cliente");
			foreach ($sql->fetchAll() as $vehiculo) {
				$listVehiculo[]=$vehiculo;

			}
			return $listVehiculo;
		}
		public static function consultarTodosInnerFiltro($nombre){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT v.idVehiculo as idVehiculo, v.placa as placa, v.modelo as modelo, v.color as color, v.cliente as cliente, c.nombre as nombreCliente , c.telefono as telefono, c.correo as correo from vehiculo as v INNER JOIN cliente as c on c.idCliente=v.cliente WHERE c.nombre LIKE ? OR v.placa LIKE ?");
			$sql->execute(array("%".$nombre."%","%".$nombre."%"));
			foreach ($sql->fetchAll() as $vehiculo) {
				$listVehiculo[]=$vehiculo;

			}
			return $listVehiculo;
		}
		public static function crear($placa,$modelo,$color,$cliente){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("INSERT INTO vehiculo(placa,modelo,color,cliente) VALUES(?,?,?,?)");
			$sql->execute(array($placa,$modelo,$color,$cliente));
			return true;
		}
		public static function buscarPlacaCliente($placa,$id){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM vehiculo WHERE placa=? and cliente=?");
			$sql->execute(array($placa,$id));
			$vehiculo=$sql->fetch();
			return $vehiculo;
		}
		public static function buscarPlacaClienteMes($placa,$id){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM vehiculo WHERE placa=? and cliente=? ");
			$sql->execute(array($placa,$id));
			$vehiculo=$sql->fetch();
			return $vehiculo;
		}
		public static function buscarPlaca($placa){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM vehiculo WHERE placa=?");
			$sql->execute(array($placa));
			$vehiculo=$sql->fetch();
			return $vehiculo;
		}
		public static function editar($idVehiculo,$placa,$modelo,$color,$cliente){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE vehiculo set placa=?, modelo=?, color=?, cliente=? where idVehiculo=?");
			$sql->execute(array($placa,$modelo,$color,$cliente,$idVehiculo));
			return true;
		}
		public static function eliminar($idVehiculo){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("DELETE FROM vehiculo where idVehiculo = ?");
			$sql->execute(array($idVehiculo));
			return true;
		}
		public static function buscaridVehiculo($idVehiculo){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM vehiculo where idVehiculo = ?");
			$sql->execute(array($idVehiculo));
			foreach ($sql->fetchAll() as $value) {
				$listVehiculo[]=$value;
			}
			return $listVehiculo;
		}
		public static function buscarcliente($idVehiculo){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM vehiculo where cliente = ?");
			$sql->execute(array($idVehiculo));
			foreach ($sql->fetchAll() as $value) {
				$listVehiculo[]=$value;
			}
			return $listVehiculo;
		}
		public static function buscarFiltro($idVehiculo){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM vehiculo WHERE idVehiculo LIKE ? OR placa LIKE ? OR cliente LIKE ?");
			$sql->execute(array("%".$idVehiculo."%","%".$idVehiculo."%","%".$idVehiculo."%"));
			foreach ($sql->fetchAll() as $value) {
				$listVehiculo[]=$value;
			}
			return $listVehiculo;
		}
		public static function buscarporvehiculo($placa){
			$listVehiculo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM vehiculo WHERE placa LIKE ?");
			$sql->execute(array("%".$placa."%"));
			foreach ($sql->fetchAll() as $value) {
				$listVehiculo[]=$value;
			}
			return $listVehiculo;
		}

	}
 ?>