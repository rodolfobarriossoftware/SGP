<?php
class UsuarioModel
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
			$vSql = "SELECT * FROM Usuario;";
			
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
			$vSql = "SELECT * FROM Usuario WHERE IdUsuario=$id";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

    public function getUsuario($IdUsuario)
    {
        try {
            //Consulta SQL
            $vSQL = " SELECT  
                            u.Nombre, 
                            u.PrimerApellido, 
                            r.Nombre AS RolNombre, 
                            u.Correo, 
                            u.DireccionDomicilio
                        FROM 
                            usuario u
                        JOIN 
                            rol r ON r.IdRol = u.IdRol
                        WHERE 
                            u.IdUsuario = $IdUsuario;";
            
            //Ejecutar la consulta
            $vResultado = $this->enlace->executeSQL($vSQL);
            //Retornar el resultado
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }


}