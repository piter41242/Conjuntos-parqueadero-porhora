<?php 
	class Tipotarifa
	{
		
		public $idTipo;
		public $nombre;
		
		
		public function __construct($idTipo,$nombre)
		{
			
			$this->idTipo=$idTipo;
			$this->nombre=$nombre;
		}
		public static function consultarTodos(){
			$listTipo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * from tipotarifa");
			foreach ($sql->fetchAll() as $tipotarifa) {
				$listTipo[]=$tipotarifa;

			}
			return $listTipo;
		}
		public static function crear($nombre){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("INSERT INTO tipotarifa(nombre) VALUES(?)");
			$sql->execute(array($nombre));
			return true;
		}
		public static function editar($idTipo,$nombre){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE tipotarifa set nombre=? where idTipo=?");
			$sql->execute(array($nombre,$idTipo));
			return true;
		}
		public static function eliminar($idTipo){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("DELETE from tipotarifa where idTipo=?");
			$sql->execute(array($idTipo));
			return true;
		}
		public static function buscaridTipo($idTipo){
			$listTipo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM tipotarifa where idTipo = ?");
			$sql->execute(array($idTipo));
			foreach ($sql->fetchAll() as $value) {
				$listTipo[]=$value;
			}
			return $listTipo;
		}
		public static function buscarFiltro($idTipo){
			$listTipo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM tipotarifa WHERE idTipo LIKE ? OR nombre LIKE ? ");
			$sql->execute(array("%".$idTipo."%","%".$idTipo."%"));
			foreach ($sql->fetchAll() as $value) {
				$listTipo[]=$value;
			}
			return $listTipo;
		}
		public static function buscarNombre($nombre){
			$listTipo=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM tipotarifa WHERE nombre=?");
			$sql->execute(array($nombre));
			$tipo=$sql->fetch();
			return $tipo;
		}

	}
 ?>