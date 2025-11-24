<?php 

class Impresora
{
	public $nombre_impresora;

	public function __construct($nombre_impresora)
	{

		$this->nombre_impresora=$nombre_impresora;
		
	}
	public static function nombre(){
		$nombre_impresora="POS-58";
		return $nombre_impresora;
	}

}
?>