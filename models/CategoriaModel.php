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
            $vSql = "SELECT * FROM categoriaplatillo;";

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
                    FROM categoriaplatillo 
                    WHERE IdCategoriaPlatillo = $id";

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
            $vSql ="SELECT cp.IdCategoriaPlatillo, cp.Nombre 
                    FROM producto p
                    JOIN categoriaplatillo cp 
                    ON p.IdCategoriaPlatillo = cp.IdCategoriaPlatillo
                    WHERE p.IdPlatilloE = 1;";

            //Ejecutar la consulta
            $vResultado = $this->enlace->ExecuteSQL($vSql);
            // Retornar el objeto
            return $vResultado[0];
        } catch (Exception $e) {
            handleException($e);
        }
    }

   
}
