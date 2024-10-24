<?php
class CategoriaModel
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
            //Consulta sql
            $vSql = "SELECT * FROM categoriaProducto;";

            //Ejecutar la consulta
            $vResultado = $this->enlace->ExecuteSQL($vSql);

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
            $vSql ="SELECT * 
                    FROM categoriaProducto 
                    WHERE IdCategoriaProducto = $id";

            //Ejecutar la consulta
            $vResultado = $this->enlace->ExecuteSQL($vSql);
            // Retornar el objeto
            return $vResultado[0];
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function getCategoria($objeto){
        try {
            //Consulta sql
            $vSql ="SELECT cp.IdCategoriaProducto, cp.Nombre 
                    FROM producto p
                    JOIN categoriaProducto cp 
                    ON p.IdCategoriaProducto = cp.IdCategoriaProducto
                    WHERE p.IdProducto = $objeto;";

            //Ejecutar la consulta
            $vResultado = $this->enlace->ExecuteSQL($vSql);
            // Retornar el objeto
            return $vResultado[0];
        } catch (Exception $e) {
            handleException($e);
        }
    }

   
}
