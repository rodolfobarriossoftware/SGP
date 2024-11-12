<?php
class usuario
{
    public function index()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new UsuarioModel();
            $result = $caja->all();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    public function get($param)
    {
        try {
            $response = new Response();
            $caja = new UsuarioModel();
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    public function getUsuario($IdUsuario)
    {
        try {
            $response = new Response();
            $caja = new UsuarioModel();
            $result = $caja->getUsuario($IdUsuario);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

   
}