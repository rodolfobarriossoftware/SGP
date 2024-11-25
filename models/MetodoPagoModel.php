<?php
class MetodoPagoModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }
    //Listar
    public function all(){
        try {
            
            $vSql = "SELECT * FROM metodoentrega";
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
			$vSql = "SELECT * FROM metodopago WHERE IdMetodo = $id";
			$vResultado = $this->enlace->ExecuteSQL( $vSql);
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

}