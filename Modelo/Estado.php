<?php 
	class Estado
	{
		
		public $idEstado;
		public $nombre;
		
		
		public function __construct($idEstado,$nombre)
		{
			
			$this->idEstado=$idEstado;
			$this->nombre=$nombre;
		}
		public static function consultarTodos(){
			$listEstado=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * from estado");
			foreach ($sql->fetchAll() as $estado) {
				$listEstado[]=$estado;

			}
			return $listEstado;
		}
		public static function crear($nombre){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("INSERT INTO estado VALUES(?)");
			$sql->execute(array($nombre));
			return true;
		}
		public static function editar($idEstado,$nombre){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE estado set nombre=? where idEstado=?");
			$sql->execute(array($nombre,$idEstado));
			return true;
		}
		public static function eliminar($idEstado){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("DELETE estado where idEstado=?");
			$sql->execute(array($idEstado));
			return true;
		}
		public static function buscaridEstado($idEstado){
			$listEstado=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM estado where idEstado = ?");
			$sql->execute(array($idEstado));
			foreach ($sql->fetchAll() as $value) {
				$listEstado[]=$value;
			}
			return $listEstado;
		}
		public static function buscarFiltro($idEstado){
			$listEstado=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM estado WHERE idEstado LIKE ? OR nombre LIKE ? ");
			$sql->execute(array("%".$idEstado."%","%".$idEstado."%"));
			foreach ($sql->fetchAll() as $value) {
				$listEstado[]=$value;
			}
			return $listEstado;
		}

	}
 ?>