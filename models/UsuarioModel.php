<?php
class UsuarioModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }
    //Listar

    //Lista de todos los usuario cliente
    public function all(){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM Usuario 
                     where usuario.IdRol";
			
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
            $vSQL = "SELECT  u.Nombre, u.PrimerApellido, r.Nombre AS RolNombre, u.Correo, u.DireccionDomicilio      
                     FROM usuario u
                     JOIN rol r ON r.IdRol = u.IdRol
                     WHERE u.IdUsuario = $IdUsuario";
            
            $vResultado = $this->enlace->executeSQL($vSQL);
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }



    //Mantenimiento Usuario

    /*Guardar Usuario
    public function Guardar($objeto){
        try {

            $Sql = "INSERT INTO usuario(IdUsuario, IdRol, Correo, Contrasenna, Nombre, PrimerApellido, SegundoApellido, DireccionDomicilio) 
VALUES (118460089, 1, 'Kebarriosca@est.utn.ac.cr', 'ContraseñaHola', 'Kendal', 'Barrios', 'Calderon', 'Esto es un ejemplo de la direccion');"
            
        } catch (Exception $e) {
            handleException($e);
        }
    }*/

}