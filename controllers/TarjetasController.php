<?php
class tarjetas
{
    public function index()
    {
        try {
            $response = new Response();
            $caja = new TarjetasModel();
            $result = $caja->all();
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function get($param)
    {
        try {
            $response = new Response();
            $caja = new TarjetasModel();
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function TarjetaUsuario($idUsuario)
    {
        try {
            $response = new Response();
            $caja = new TarjetasModel();
            $result = $caja->TarjetaUsuario($idUsuario);
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
}