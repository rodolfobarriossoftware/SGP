<?php
class TarjetasModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }
    //Listar
    public function all(){
        try {
            
            $vSql = "SELECT * FROM tarjetas";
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
			$vSql = "SELECT * FROM tarjetas WHERE IdTarjeta = $id";
			$vResultado = $this->enlace->ExecuteSQL( $vSql);
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

    /*Obtener la tarjeta de un usuario*/
    public function TarjetaUsuario($idUsuario)
    {
        try {
			$vSql = "SELECT * FROM tarjetas WHERE IdUsuario = $idUsuario";
			$vResultado = $this->enlace->ExecuteSQL( $vSql);
			return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

}