<?php
class Entrada
{
	public $idEntrada;
	public $fechaInicio;
	public $fechaFin;
	public $multa;
	public $diasmora;
	public $total;
	public $pagacon;
	public $cambio;
	public $vehiculo;
	public $tarifa;
	public $modopago;
	public $estadoEntrada;
	public $usuario;
	public $nombre;
	public $apartamento;
	public $torre;

	public function __construct($idEntrada, $fechaInicio, $fechaFin, $multa, $diasmora, $total, $pagacon, $cambio, $vehiculo, $tarifa, $modopago, $estadoEntrada, $usuario, $nombre, $apartamento, $torre)
	{

		$this->idEntrada = $idEntrada;
		$this->fechaInicio = $fechaInicio;
		$this->fechaFin = $fechaFin;
		$this->multa = $multa;
		$this->diasmora = $diasmora;
		$this->total = $total;
		$this->pagacon = $pagacon;
		$this->cambio = $cambio;
		$this->vehiculo = $vehiculo;
		$this->tarifa = $tarifa;
		$this->modopago = $modopago;
		$this->estadoEntrada = $estadoEntrada;
		$this->usuario = $usuario;
		$this->nombre = $nombre;
		$this->apartamento = $apartamento;
		$this->torre = $torre;
	}
	public static function consultarTodos()
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->query("SELECT * from entrada");
		foreach ($sql->fetchAll() as $entrada) {
			$listEntrada[] = $entrada;
		}
		return $listEntrada;
	}
	public static function buscarvehiculoTarifa($tarifa, $vehiculo)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE v.placa=? and e.tarifa=?");
		$sql->execute(array($vehiculo, $tarifa));
		foreach ($sql->fetchAll() as $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function buscarUsuarioFecha($usuario, $fecha)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE e.usuario=? and e.fechaFin BETWEEN ? and ?");
		$sql->execute(array($usuario, $fecha . " 00:00:00", $fecha . " 23:59:59"));
		foreach ($sql->fetchAll() as $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function buscarUsuarioFechas($usuario, $fecha1, $fecha2)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE e.usuario=? and e.fechaFin BETWEEN ? and ?");
		$sql->execute(array($usuario, $fecha1 . " 00:00:00", $fecha2 . " 23:59:59"));
		foreach ($sql->fetchAll() as $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function buscarFecha($fecha)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE e.fechaInicio BETWEEN ? and ?");
		$sql->execute(array($fecha . " 00:00:00", $fecha . " 23:59:59"));
		foreach ($sql->fetchAll() as $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function buscarFechaSalida($fecha)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE e.fechaFin BETWEEN ? and ?");
		$sql->execute(array($fecha . " 00:00:00", $fecha . " 23:59:59"));
		foreach ($sql->fetchAll() as $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function crear($vehiculo, $tarifa, $estadoEntrada, $usuario, $nombre, $apartamento, $torre)
	{
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("INSERT INTO entrada(fechaInicio,vehiculo,tarifa,modopago,estadoEntrada,usuario,nombre,apartamento,torre) VALUES(now(),?,?,1,?,?,?,?,?)");
		$sql->execute(array($vehiculo, $tarifa, $estadoEntrada, $usuario, $nombre, $apartamento, $torre));
		return true;
	}
	public static function crearMes($fechaInicio, $fechaFin, $total, $vehiculo, $tarifa, $estadoEntrada, $usuario)
	{
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("INSERT INTO entrada(fechaInicio,fechaFin,multa,total,vehiculo,tarifa,modopago,estadoentrada,usuario) VALUES(?,?,0,?,?,?,1,?,?)");
		$sql->execute(array($fechaInicio, $fechaFin, $total, $vehiculo, $tarifa, $estadoEntrada, $usuario));
		return true;
	}
	public static function editar($idEntrada, $fechaInicio, $fechaFin, $multa, $diasmora, $total, $pagacon, $cambio, $vehiculo, $tarifa, $modopago, $estadoEntrada, $usuario)
	{
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("UPDATE entrada set fechaInicio=?, fechaFin=?, multa=?, diasmora=?, total=?, pagacon=?, cambio=?, vehiculo=?, tarifa=?, modopago=?, estadoentrada=?, usuario=? where idEntrada=?");
		$sql->execute(array($idEntrada, $fechaInicio, $fechaFin, $multa, $diasmora, $total, $pagacon, $cambio, $vehiculo, $tarifa, $modopago, $estadoEntrada, $usuario));
		return true;
	}
	public static function editarTarifa($tarifa, $idTarifa)
	{
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("UPDATE entrada set tarifa=? where idEntrada=?");
		$sql->execute(array($tarifa, $idTarifa));
		return true;
	}
	public static function editarSalida($idEntrada, $multa, $total, $pagacon, $cambio, $modopago)
	{
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("UPDATE entrada set fechaFin=now(), multa=?, total=?, pagacon=?, cambio=?, modopago=? where idEntrada=?");
		$sql->execute(array($multa, $total, $pagacon, $cambio, $modopago, $idEntrada));
		return true;
	}
	public static function eliminar($idEntrada)
	{
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("DELETE FROM entrada where idEntrada = ?");
		$sql->execute(array($idEntrada));
		return true;
	}
	public static function buscaridEntrada($idEntrada)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT * FROM entrada where idEntrada = ?");
		$sql->execute(array($idEntrada));
		foreach ($sql->fetchAll() as $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function buscarFiltro($idEntrada)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT * FROM Entrada WHERE idEntrada LIKE ? OR nombre LIKE ? OR telefono LIKE ?");
		$sql->execute(array("%" . $idEntrada . "%", "%" . $idEntrada . "%", "%" . $idEntrada . "%"));
		foreach ($sql->fetchAll() as $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function buscarUsuarioDia($usuario, $fecha)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE u.idUsuario=? and e.fechaInicio BETWEEN ? and ?");
		$sql->execute(array($usuario, $fecha . ' 00:00:00', $fecha . ' 23:59:59'));
		foreach ($sql->fetchAll() as $key => $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function buscarMes($anio, $mes)
	{
		$list = [];
		$mesN = $mes + 1;
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT * FROM entrada WHERE fechaFin BETWEEN ? and ?");
		$sql->execute(array($anio . "-" . $mes . "-01 00:00:00", $anio . "-" . $mesN . "-01 00:00:00"));
		foreach ($sql->fetchAll() as $key => $value) {
			$list[] = $value;
		}
		return $list;
	}
	public static function buscarFechas($fecha1, $fecha2)
	{
		$list = [];

		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE e.fechaFin BETWEEN ? and ?");
		$sql->execute(array($fecha1 . " 00:00:00", $fecha2 . " 23:59:59"));
		foreach ($sql->fetchAll() as $key => $value) {
			$list[] = $value;
		}
		return $list;
	}
	public static function buscarTodosInner()
	{
		$list = [];

		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->query("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario ORDER BY e.fechaFin limit 50");
		$sql->execute();
		foreach ($sql->fetchAll() as $key => $value) {
			$list[] = $value;
		}
		return $list;
	}
	public static function buscarFiltroInner($nombre)
	{
		$list = [];

		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario  WHERE e.fechaInicio LIKE ? OR m.nombre LIKE ? OR t.nombre LIKE ? OR u.nombre LIKE ? OR v.placa LIKE ? ");
		$sql->execute(array("%" . $nombre . "%", "%" . $nombre . "%", "%" . $nombre . "%", "%" . $nombre . "%", "%" . $nombre . "%"));
		foreach ($sql->fetchAll() as $key => $value) {
			$list[] = $value;
		}
		return $list;
	}
	public static function ultimo($vehiculo)
	{
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT max(idEntrada) as id FROM entrada WHERE vehiculo=?");
		$sql->execute(array($vehiculo));
		$id = $sql->fetch();
		return $id;
	}
	public static function buscarId($id)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa ,t.tipotarifa as tipoTarifa,tt.nombre as nombreTipotarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN tipotarifa as tt on tt.idTipo=t.tipotarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE e.idEntrada=? ");
		$sql->execute(array($id));
		foreach ($sql->fetchAll() as $key => $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function buscarPlaca($placa)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa ,t.tipotarifa as tipoTarifa,tt.nombre as nombreTipotarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN tipotarifa as tt on tt.idTipo=t.tipotarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE v.placa=? ");
		$sql->execute(array($placa));
		foreach ($sql->fetchAll() as $key => $value) {
			$listEntrada[] = $value;
		}
		return $listEntrada;
	}
	public static function ultimoPlaca($id)
	{
		$listEntrada = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT max(e.idEntrada) as idEntrada FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE v.placa=? ");
		$sql->execute(array($id));
		$list = $sql->fetch();
		return $list;
	}
	public static function crearExtra($modopago, $pagacon, $cambio, $nombre, $valor, $usuario)
	{
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("INSERT INTO entrada(fechaInicio,fechaFin,vehiculo,tarifa,modopago,pagacon,cambio,nombre,total,estadoEntrada,usuario,multa) VALUES(now(),now(),1,11,?,?,?,?,?,1,?,0)");
		$sql->execute(array($modopago, $pagacon, $cambio, $nombre, $valor, $usuario));
		return true;
	}
	public static function buscarporvehiculo($idVehiculo)
	{
		$list = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE vehiculo = ? ORDER BY e.fechaFin limit 50");
		$sql->execute(array($idVehiculo));
		foreach ($sql->fetchAll() as $key => $value) {
			$list[] = $value;
		}
		return $list;
	}
	public static function buscarSinSalir()
	{
		$list = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE e.fechaFin IS NULL OR e.fechaFin = '' ORDER BY e.fechaInicio DESC");
		$sql->execute();
		foreach ($sql->fetchAll() as $key => $value) {
			$list[] = $value;
		}
		return $list;
	}

	public static function buscarSalidasDelDia($fecha)
	{
		$list = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE DATE(e.fechaFin) = ? ORDER BY e.fechaFin DESC");
		$sql->execute(array($fecha));
		foreach ($sql->fetchAll() as $key => $value) {
			$list[] = $value;
		}
		return $list;
	}
	public static function buscarDelDiaCompleto($fecha)
	{
		$list = [];
		$conexionBD = BD::crearInstancia();
		$sql = $conexionBD->prepare("SELECT e.idEntrada as idEntrada, e.fechaInicio as fechaInicio, e.fechaFin as fechaFin, e.multa as multa, e.diasmora as diasmora, e.total as total, e.pagacon as pagacon, e.cambio as cambio,e.nombre as nombreEntrada,e.apartamento as apartamento,e.torre as torre, e.vehiculo as vehiculo, v.placa as placa, e.tarifa as tarifa, t.nombre as nombreTarifa,t.valor as valor, e.modopago as modopago, m.nombre as nombrePago, e.estadoentrada as estadoentrada, es.nombre as nombreEstadoentrada, e.usuario as usuario, u.nombre as nombreUsuario FROM entrada as e INNER JOIN vehiculo as v on v.idVehiculo=e.vehiculo INNER JOIN tarifa as t on t.idTarifa=e.tarifa INNER JOIN modopago as m on m.idModopago=e.modopago INNER JOIN estadoentrada as es on es.idEstado=e.estadoentrada INNER JOIN usuario as u on u.idUsuario=e.usuario WHERE DATE(e.fechaInicio) = ? OR DATE(e.fechaFin) = ? ORDER BY e.fechaInicio DESC");
		$sql->execute(array($fecha, $fecha));
		foreach ($sql->fetchAll() as $key => $value) {
			$list[] = $value;
		}
		return $list;
	}
}
