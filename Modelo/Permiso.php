<?php 
	
	class Permiso
	{
		public $idPermiso;
		public $nombre;
		public function __construct($idPermiso,$nombre)
		{
			$this->idPermiso = $idPermiso;
			$this->nombre = $nombre;
		}
		public static function consultarTodos(){
			$list=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * FROM permiso");
			$sql->execute();
			foreach ($sql->fetchAll() as $key => $value) {
				$list[]=$value;
			}
			return $list;
		}
		public static function consultarSinDesarrollador(){
			$list=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM permiso where idPermiso <> 1");
			$sql->execute();
			foreach ($sql->fetchAll() as $key => $value) {
				$list[]=$value;
			}
			return $list;
		}
		public static function buscarId($id){
			$list=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM permiso where idPermiso == ?");
			$sql->execute(array($id));
			$permiso=$sql->fetch();
			return $permiso;
		}
	}
 ?>