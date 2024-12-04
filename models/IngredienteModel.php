<?php
class IngredienteModel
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
			$vSql = "SELECT * FROM Ingrediente ORDER BY Nombre ASC";
			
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
			$vSql = "SELECT * FROM Ingrediente WHERE IdIngrediente=$id";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

    public function getIngrediente($IdProducto)
    {
        try {
            //Consulta SQL
            $vSQL = "SELECT i.IdIngrediente, i.Nombre 
                     FROM producto_ingrediente pi, ingrediente i
                     WHERE pi.IdIngrediente = i.IdIngrediente
                     AND pi.IdProducto = $IdProducto";
            
            //Ejecutar la consulta
            $vResultado = $this->enlace->executeSQL($vSQL);
            //Retornar el resultado
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function create($objeto) {
        try {
            //Consulta sql
            //Identificador autoincrementable
            
			$vSql = "INSERT INTO ingrediente (Nombre) VALUES ('$objeto->Nombre')";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->executeSQL_DML_last( $vSql);
			// Retornar el objeto creado
            return $this->get($vResultado);
		}
        catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function update($objeto) {
        try {
            //Consulta sql
			$vSql = "UPDATE ingrediente SET Nombre = '$objeto->Nombre' WHERE IdIngrediente = $objeto->IdIngrediente";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->executeSQL_DML( $vSql);
			// Retornar el objeto actualizado
            return $this->get($objeto->id);
		} catch (Exception $e) {
            handleException($e);
        }
    }


}