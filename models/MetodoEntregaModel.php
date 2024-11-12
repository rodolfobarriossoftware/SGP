<?php
class MetodoEntregaModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }
    //Listar
    public function all(){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM MetodoEntrega;";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ($vSql);
				
			// Retornar el objeto
		    return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

    /*Obtener */
    public function get($id)
    {
        try {
            //Consulta sql
			$vSql = "SELECT * FROM MetodoEntrega WHERE IdCategoriaEntrega = $id";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

    public function getMetodoEntrega($IdCategoriaEntrega)
    {
        try {
            //Consulta SQL
            $vSQL = "SELECT Detalle FROM metodoentrega
            WHERE IdCategoriaEntrega = $IdCategoriaEntrega";
            
            //Ejecutar la consulta
            $vResultado = $this->enlace->executeSQL($vSQL);
            //Retornar el resultado
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }

}