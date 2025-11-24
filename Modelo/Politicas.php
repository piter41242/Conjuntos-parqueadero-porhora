<?php 

class Politicas
{
	public $politica;

	public function __construct($politica)
	{

		$this->politica=$politica;
		
	}
	public static function nombre(){
		$politica="Poliza";
		//$nombre_impresora="EPSON TM-T88V Receipt";
		return $politica;
	}

}
?>