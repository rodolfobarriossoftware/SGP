<?php

use Firebase\JWT\JWT;

class UsuarioModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }
    
    public function all(){
        try {
         
         $vSql = "SELECT * FROM Usuario";
			
         	$vResultado = $this->enlace->ExecuteSQL ($vSql);
				
		   return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

    public function get($id)
	{
		try {
             
			$vSql = "SELECT * FROM Usuario where IdUsuario = $id";
			
			$vResult = $this->enlace->ExecuteSQL($vSql);
			
			return $vResult;
		} catch (Exception $e) {
			die($e->getMessage());
		}
	}

    public function getUsuario($IdUsuario)
    {
        try {
    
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


    //Gestion de Usuarios 
/*
    public function login($objeto)
	{
		try {

			$vSql = "SELECT * from usuario where Correo='$objeto->Correo'";

			$vResultado = $this->enlace->ExecuteSQL($vSql);
			if (is_object($vResultado[0])) {
				$user = $vResultado[0];
				if (password_verify($objeto->Contrasenna, $user->Contrasenna)) {
					$usuario = $this->get($user->IdUsuario);
					if (!empty($usuario)) {
					
                        $data = [
							'id' => $usuario->id,
							'email' => $usuario->email,
							'rol' => $usuario->rol,
							'iat' => time(),  // Hora de emisión
							'exp' => time() + 3600 // Expiración en 1 hora
						];

						// Generar el token JWT
						$jwt_token = JWT::encode($data, config::get('SECRET_KEY'), 'HS256');

						// Enviar el token como respuesta
						return $jwt_token;
					}
				}
			} else {
				return false;
			}
		} catch (Exception $e) {
			handleException($e);
		}
	}
	*/
    public function create($objeto)
	{
		try {
			if (isset($objeto->Contrasenna) && $objeto->Contrasenna != null) {
				$crypt = password_hash($objeto->Contrasenna, PASSWORD_BCRYPT);
				$objeto->Contrasenna = $crypt;
			}
			//Consulta sql             
			$vSql = "INSERT INTO usuario(IdUsuario, IdRol, Correo, Contrasenna, Nombre, PrimerApellido, SegundoApellido, DireccionDomicilio) 
                    VALUES ($objeto->IdUsuario,
                            $objeto->IdRol,
                            '$objeto->Correo',
                            '$objeto->Contrasenna',
                            '$objeto->Nombre',
                            '$objeto->PrimerApellido',
                            '$objeto->SegundoApellido',
                            '$objeto->DireccionDomicilio')";

			$this->enlace->executeSQL_DML_last($vSql);
			
            return $this->get($objeto->IdRol);
		} catch (Exception $e) {
			handleException($e);
		}
	}

	public function getUsuarioporFactura($IdFactura){
		try {
			
			//Consulta sql             
			$vSql = "SELECT 
    				u.IdUsuario,
    				u.IdRol,
    				u.Correo,
    				u.Nombre,
    				u.PrimerApellido,
    				u.SegundoApellido,
    				u.DireccionDomicilio
					FROM facturaencabezado f
					INNER JOIN usuario u
  					ON f.IdUsuario = u.IdUsuario
					WHERE f.IdFacturaE = $IdFactura";

			$vResult = $this->enlace->executeSQL($vSql);
            return $vResult;
		} catch (Exception $e) {
			handleException($e);
		}
	}


}