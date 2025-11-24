<?php 
	class Cliente
	{
	
		public $idCliente;
		public $nit;
		public $nombre;
		public $direccion;
		public $telefono;
		public $correo;
		public function __construct($idCliente,$nit,$nombre,$direccion,$telefono,$correo)
		{
			
			$this->idCliente=$idCliente;
			$this->nit=$nit;
			$this->nombre=$nombre;
			$this->direccion=$direccion;
			$this->telefono=$telefono;
			$this->correo=$correo;
		}
		public static function consultarTodos(){
			$listCliente=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * from cliente");
			foreach ($sql->fetchAll() as $cliente) {
				$listCliente[]=$cliente;

			}
			return $listCliente;
		}
		public static function crear($nit,$nombre,$direccion,$telefono,$correo){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("INSERT INTO cliente (nit,nombre,direccion,telefono,correo)VALUES(?,?,?,?,?)");
			$sql->execute(array($nit,$nombre,$direccion,$telefono,$correo));
			return true;
		}
		public static function editar($idCliente,$nit,$nombre,$direccion,$telefono,$correo){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE cliente set nit=?, nombre=?, direccion=?, telefono=?, correo=? where idCliente=?");
			$sql->execute(array($nit,$nombre,$direccion,$telefono,$correo,$idCliente));
			return true;
		}
		public static function eliminar($idCliente){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("DELETE FROM cliente where 
			idCliente = ?");
			$sql->execute(array($idCliente));
			return true;
		}
		public static function buscaridCliente($idCliente){
			$listCliente=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM cliente where idCliente = ?");
			$sql->execute(array($idCliente));
			foreach ($sql->fetchAll() as $value) {
				$listCliente[]=$value;
			}
			return $listCliente;
		}
		public static function buscarNombre($nombre){
			$listCliente=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM cliente where nombre = ?");
			$sql->execute(array($nombre));
			foreach ($sql->fetchAll() as $value) {
				$listCliente[]=$value;
			}
			return $listCliente;
		}
		public static function buscarFiltro($idCliente){
			$listCliente=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("SELECT * FROM cliente WHERE idCliente LIKE ? OR nombre LIKE ? OR telefono LIKE ?");
			$sql->execute(array("%".$idCliente."%","%".$idCliente."%","%".$idCliente."%"));
			foreach ($sql->fetchAll() as $value) {
				$listCliente[]=$value;
			}
			return $listCliente;
		}

	}
 ?>