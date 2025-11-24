<?php 
	class Tarifa
	{
		
		public $idTarifa;
		public $nombre;
		public $tipoVehiculo;
		public $valor;
		public $tipotarifa;
		public $imagen;
		
		
		public function __construct($idTarifa,$nombre,$tipoVehiculo,$valor,$tipotarifa,$imagen)
		{
			
			$this->idTarifa=$idTarifa;
			$this->nombre=$nombre;
			$this->tipoVehiculo=$tipoVehiculo;
			$this->valor=$valor;
			$this->tipotarifa=$tipotarifa;
			$this->imagen=$imagen;
		}
		public static function consultarTodos(){
			$listTarifa=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * from tarifa");
			foreach ($sql->fetchAll() as $tarifa) {
				$listTarifa[]=$tarifa;

			}
			return $listTarifa;
		}
		public static function consultarTodosInner(){
			$listTarifa=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT t.idTarifa as idTarifa, t.nombre as nombre, t.tipoVehiculo as tipoVehiculo, ti.nombre as nombreTipo, t.valor as valor,t.tipotarifa as tipotarifa, tt.nombre as nombreTipotarifa, t.imagen as imagen from tarifa as t INNER JOIN tipovehiculo as ti on ti.idTipovehiculo=t.tipovehiculo INNER JOIN tipotarifa as tt on tt.idTipo=t.tipotarifa  order by t.idTarifa");
			$sql->execute();
			foreach ($sql->fetchAll() as $tarifa) {
				$listTarifa[]=$tarifa;

			}
			//print_r($listTarifa);
			return $listTarifa;
		}
		public static function crear($nombre,$tipoVehiculo,$valor,$tipotarifa,$imagen){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("INSERT INTO tarifa(nombre,tipoVehiculo,valor,tipotarifa,imagen) VALUES(?,?,?,?,?)");
			$sql->execute(array($nombre,$tipoVehiculo,$valor,$tipotarifa,$imagen));
			return true;
		}
		public static function editar($idTarifa,$nombre,$tipoVehiculo,$valor,$tipotarifa,$imagen){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE tarifa set nombre=?, tipoVehiculo=?, valor=?, tipotarifa=?, imagen=? where idTarifa=?");
			$sql->execute(array($nombre,$tipoVehiculo,$valor,$tipotarifa,$imagen,$idTarifa));
			return true;
		}
		public static function editarSinimagen($idTarifa,$nombre,$tipoVehiculo,$valor,$tipotarifa){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE tarifa set nombre=?, tipoVehiculo=?, valor=?, tipotarifa=? where idTarifa=?");
			$sql->execute(array($nombre,$tipoVehiculo,$valor,$tipotarifa,$idTarifa));
			return true;
		}
		public static function eliminar($idTarifa){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("DELETE from tarifa where 
			idTarifa = ?");
			$sql->execute(array($idTarifa));
			return true;
		}
		public static function buscaridTarifa($idTarifa){
			
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM tarifa where idTarifa = ?");
			$sql->execute(array($idTarifa));
			$tarifa=$sql->fetch();
			
			return $tarifa;
		}
		public static function buscarFiltro($idTarifa){
			$listTarifa=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT t.idTarifa as idTarifa, t.nombre as nombre, t.tipoVehiculo as tipoVehiculo, ti.nombre as nombreTipo, t.valor as valor,t.tipotarifa as tipotarifa,tt.nombre as nombreTipotarifa, t.imagen as imagen from tarifa as t INNER JOIN tipovehiculo as ti on ti.idTipovehiculo=t.tipovehiculo INNER JOIN tipotarifa as tt on tt.idTipo=t.tipotarifa WHERE t.idTarifa LIKE ? OR nombre LIKE ? ");
			$sql->execute(array("%".$idTarifa."%","%".$idTarifa."%"));
			foreach ($sql->fetchAll() as $value) {
				$listTarifa[]=$value;
			}
			return $listTarifa;
		}
		public static function buscartipoTarifa($id){
			$listTarifa=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT t.idTarifa as idTarifa, t.nombre as nombre, t.tipoVehiculo as tipoVehiculo, ti.nombre as nombreTipo, t.valor as valor,t.tipotarifa as tipotarifa,tt.nombre as nombreTipotarifa, t.imagen as imagen from tarifa as t INNER JOIN tipovehiculo as ti on ti.idTipovehiculo=t.tipovehiculo INNER JOIN tipotarifa as tt on tt.idTipo=t.tipotarifa WHERE t.idTarifa=? ");
			$sql->execute(array($id));
			$list=$sql->fetch();
			return $list;

		}

	}
 ?>