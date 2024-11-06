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
			$vSql = "SELECT * FROM Estacion WHERE IdEstacion = $id";
			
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
            e.IdEstacion AS IDEstacion, 
            e.Nombre AS NombreEstacion, 
            pp.Orden AS Orden
            FROM proceso_preparacion pp
            JOIN estacion e ON pp.IdEstacion = e.IdEstacion
            JOIN producto p ON pp.IdProducto = p.IdProducto
            WHERE p.IdProducto = $IdProducto
            ORDER BY pp.Orden DESC";
            
            //Ejecutar la consulta
            $vResultado = $this->enlace->executeSQL($vSQL);
            //Retornar el resultado
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }


    public function listarProcesosPreparacion()
    {
    try {
        // Consulta SQL
        $vSQL = "SELECT 
                p.Nombre AS NombreProducto,
                p.Imagen AS ImagenProducto,
                COUNT(pp.IdEstacion) AS CantidadPasos
            FROM proceso_preparacion pp
            JOIN producto p ON pp.IdProducto = p.IdProducto
            GROUP BY p.IdProducto
            ORDER BY p.Nombre DESC";
        
        // Ejecutar la consulta
        $vResultado = $this->enlace->executeSQL($vSQL);
        // Retornar el resultado
        return $vResultado;
    } catch (Exception $e) {
        handleException($e);
    }
}

public function obtenerDetalleProceso($IdProducto)
{
    try {
        // Consulta SQL
        $vSQL = "SELECT 
                p.Nombre AS NombreProducto,
                e.Nombre AS NombreEstacion,
                pp.Orden AS OrdenEstacion
            FROM proceso_preparacion pp
            JOIN estacion e ON pp.IdEstacion = e.IdEstacion
            JOIN producto p ON pp.IdProducto = p.IdProducto
            WHERE p.IdProducto = $IdProducto
            GROUP BY pp.Orden, e.IdEstacion
			ORDER BY pp.Orden DESC;";
        
        // Ejecutar la consulta
        $vResultado = $this->enlace->executeSQL($vSQL);
        
        // Retornar el resultado
        return $vResultado;
    } catch (Exception $e) {
        handleException($e);
    }
}
}