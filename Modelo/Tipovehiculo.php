<?php 
	class Tipovehiculo
	{
		
		public $idTipovehiculo;
		public $nombre;
		
		
		public function __construct($idTipovehiculo,$nombre)
		{
			
			$this->idTipovehiculo=$idTipovehiculo;
			$this->nombre=$nombre;
		}
		public static function consultarTodos(){
			$listTipo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * from tipovehiculo");
			foreach ($sql->fetchAll() as $tipovehiculo) {
				$listTipo[]=$tipovehiculo;

			}
			return $listTipo;
		}
		public static function crear($nombre){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("INSERT INTO tipovehiculo(nombre) VALUES(?)");
			$sql->execute(array($nombre));
			return true;
		}
		public static function editar($idTipovehiculo,$nombre){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE tipovehiculo set nombre=? where idTipovehiculo=?");
			$sql->execute(array($nombre,$idTipovehiculo));
			return true;
		}
		public static function eliminar($idTipovehiculo){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("DELETE from tipovehiculo where idTipovehiculo=?");
			$sql->execute(array($idTipovehiculo));
			return true;
		}
		public static function buscaridTipovehiculo($idTipovehiculo){
			$listTipo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM tipovehiculo where idTipovehiculo = ?");
			$sql->execute(array($idTipovehiculo));
			foreach ($sql->fetchAll() as $value) {
				$listTipo[]=$value;
			}
			return $listTipo;
		}
		public static function buscarFiltro($idTipovehiculo){
			$listTipo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM tipovehiculo WHERE idTipovehiculo LIKE ? OR nombre LIKE ? ");
			$sql->execute(array("%".$idTipovehiculo."%","%".$idTipovehiculo."%"));
			foreach ($sql->fetchAll() as $value) {
				$listTipo[]=$value;
			}
			return $listTipo;
		}
		public static function buscarNombre($nombre){
			$listTipo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM tipovehiculo WHERE nombre=?");
			$sql->execute(array($nombre));
			$tipo=$sql->fetch();
			return $tipo;
		}

	}
 ?>