<?php
class metodoEntrega
{
    public function index()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new MetodoEntregaModel();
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
            $caja = new MetodoEntregaModel();
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function getMetodoEntrega($param)
    {
        try {
            $response = new Response();
            $caja = new MetodoEntregaModel();
            $result = $caja->getMetodoEntrega($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
}