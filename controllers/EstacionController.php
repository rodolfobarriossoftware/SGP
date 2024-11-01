<?php
class estacion
{
    public function index()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new EstacionModel();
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
            $caja = new EstacionModel();
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function getEstacion($param)
    {
        try {
            $response = new Response();
            $caja = new EstacionModel();
            $result = $caja->getEstacion($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function listarProcesosPreparacion()
    {
        try {
            $response = new Response();
            $caja = new EstacionModel();
            $result = $caja->listarProcesosPreparacion();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function obtenerDetalleProceso($param)
    {
        try {
            $response = new Response();
            $caja = new EstacionModel();
            $result = $caja->obtenerDetalleProceso($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }


   
}