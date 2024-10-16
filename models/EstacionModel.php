<?php
class EstacionModel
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
			$vSql = "SELECT * FROM Estacion;";
			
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
			$vSql = "SELECT * FROM Estacion WHERE Id = $id";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

    public function getEstacion($IdProducto)
    {
        try {
            //Consulta SQL
            $vSQL ="SELECT 
            e.Id AS IDEstacion, 
            e.Nombre AS NombreEstacion, 
            pp.Orden AS Orden
            FROM proceso_preparacion pp
            JOIN estacion e ON pp.id_estacion = e.Id
            JOIN producto p ON pp.id_producto = p.IdPlatilloE
            WHERE p.IdPlatilloE = $IdProducto
            ORDER BY pp.Orden DESC";
            
            //Ejecutar la consulta
            $vResultado = $this->enlace->executeSQL($vSQL);
            //Retornar el resultado
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }

}