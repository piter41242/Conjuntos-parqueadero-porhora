<?php 
	
	class Detalleentrada
	{
		
		public $idDetalle;
		public $fechaEntrada;
		public $fechaSalida;
		public $entrada;
		public $estado;
		public function __construct($idDetalle,$fechaInicio,$fechaSalida,$entrada,$estado)
		{
			
			$this->idDetalle=$idDetalle;
			$this->fechaEntrada=$fechaInicio;
			$this->fechaSalida=$fechaSalida;
			$this->entrada=$entrada;
			$this->estado=$estado;	
			
		}
		public static function consultarTodos(){
			$listDetalle=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->query("SELECT * from detalleentrada");
			foreach ($sql->fetchAll() as $detalle) {
				$listDetalle[]=$detalle;

			}
			return $listDetalle;
		}
		public static function crear($entrada,$estado){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("INSERT INTO detalleentrada(fechaEntrada,entrada,estado) VALUES(now(),?,?)");
			$sql->execute(array($entrada,$estado));
			return true;
		}
		public static function editar($idDetalle,$entrada,$estado){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("UPDATE detalleentrada set fechaSalida=now(), entrada=?, estado=? where idDetalle=?");
			$sql->execute(array($entrada,$estado,$idDetalle));
			return true;
		}
		public static function eliminar($idDetalle){
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare("DELETE FROM detalleentrada where 
			idDetalle = ?");
			$sql->execute(array($idDetalle));
			return true;
		}
		public static function buscarId($idDetalle){
			$listDetalle=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare('SELECT * FROM detalleentrada WHERE idDetalle=?');
			$sql->execute(array($idDetalle));
			$list=$sql->fetch();
			return $list;
		}
		public static function buscarFecha($fecha){
			$listDetalle=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare('SELECT * FROM detalleentrada WHERE fechaEntrada BETWEEN ? and ?');
			$sql->execute(array($fecha." 00:00:00",$fecha." 23:59:59"));
			foreach ($sql->fetchAll() as $key => $value) {
				$listDetalle[]=$value;
			}
			//print_r("MODELO ".$fecha);
			//print_r($listDetalle);
			return $listDetalle;

		}
		public static function buscarFechaInner($fecha){
			$listDetalle=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare('SELECT d.idDetalle as idDetalle, e.idEntrada as idEntrada, d.fechaEntrada as fechaInicio, d.fechaSalida as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM detalleentrada as d INNER JOIN entrada as e on d.entrada=e.idEntrada INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario  WHERE d.fechaEntrada BETWEEN ? and ?');
			$sql->execute(array($fecha." 00:00:00",$fecha." 23:59:59"));
			foreach ($sql->fetchAll() as $key => $value) {
				$listDetalle[]=$value;
			}
			//print_r("MODELO ".$fecha);
			//print_r($listDetalle);
			return $listDetalle;

		}
		public static function buscarFechaSalida($fecha){
			$listDetalle=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare('SELECT * FROM detalleentrada WHERE fechaSalida BETWEEN ? and ?');
			$sql->execute(array($fecha." 00:00:00",$fecha." s23:59:59"));
			foreach ($sql->fetchAll() as $key => $value) {
				$listDetalle[]=$value;
			}
			return $listDetalle;
		}
		public static function buscarEntrada($idEntrada){
			$listDetalle=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare('SELECT * FROM detalleentrada WHERE entrada=?');
			$sql->execute(array($idEntrada));
			foreach ($sql->fetchAll() as $key => $value) {
				$listDetalle[]=$value;
			}
			return $listDetalle;
		}
	
		public static function buscarEntradaUltimo($idEntrada){
			$listDetalle=[];
			$conexionBD=BD::crearInstancia();
			$sql=$conexionBD->prepare('SELECT max(idDetalle) as idDetalle FROM detalleentrada WHERE entrada=?');
			$sql->execute(array($idEntrada));
			$detalle=$sql->fetch();
			return $detalle['idDetalle'];
		}
		
	}

 ?>