<?php
class metodoPago
{
    public function index()
    {
        try {
            $response = new Response();
            $caja = new MetodoPagoModel();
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
            $caja = new MetodoPagoModel();
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
}