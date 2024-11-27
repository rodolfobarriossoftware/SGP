<?php
class EstadoFacturaModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }

    public function all(){
        try {
            
            $vSql = "SELECT * FROM estadofactura";
			$vResultado = $this->enlace->ExecuteSQL ($vSql);	
			return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

    /*Obtener */
    public function get($id)
    {
        try {
			$vSql = "SELECT * FROM estadofactura WHERE IdEstadoFactura = $id";
			$vResultado = $this->enlace->ExecuteSQL( $vSql);
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

}