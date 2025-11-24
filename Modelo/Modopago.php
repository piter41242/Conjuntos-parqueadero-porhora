<?php 
	class Modopago
	{
		
		public $idModopago;
		public $nombre;
		
		
		public function __construct($idModopago,$nombre)
		{
			
			$this->idModopago=$idModopago;
			$this->nombre=$nombre;
		}
		public static function consultarTodos(){
			$listModo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * from modopago");
			foreach ($sql->fetchAll() as $modopago) {
				$listModo[]=$modopago;

			}
			return $listModo;
		}
		public static function crear($nombre){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("INSERT INTO modopago VALUES(?)");
			$sql->execute(array($nombre));
			return true;
		}
		public static function editar($idModopago,$nombre){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE modopago set nombre=? where idModopago=?");
			$sql->execute(array($nombre,$idModopago));
			return true;
		}
		public static function eliminar($idModopago){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("DELETE modopago where idModopago=?");
			$sql->execute(array($idModopago));
			return true;
		}
		public static function buscaridModopago($idModopago){
			$listModo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM modopago where idModopago = ?");
			$sql->execute(array($idModopago));
			foreach ($sql->fetchAll() as $value) {
				$listModo[]=$value;
			}
			return $listModo;
		}
		public static function buscarFiltro($idModopago){
			$listModo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM modopago WHERE idModopago LIKE ? OR nombre LIKE ? ");
			$sql->execute(array("%".$idModopago."%","%".$idModopago."%"));
			foreach ($sql->fetchAll() as $value) {
				$listModo[]=$value;
			}
			return $listModo;
		}

	}
 ?>