<?php
class ContadorModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }

    //Listar
    public function all()
    {
        try {
            $vSql = "SELECT * FROM contador";

            //Ejecutar la consulta
            $vResultado = $this->enlace->ExecuteSQL($vSql);

            // Retornar el objeto
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function Conteo(){
        try {
            $vSql2 = "Insert contador() values()";
            $this->enlace->executeSQL_DML ($vSql2);

            $vSql = "SELECT * FROM Contador ORDER BY id DESC LIMIT 1";
			$vResultado = $this->enlace->ExecuteSQL ($vSql);	
			return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

}