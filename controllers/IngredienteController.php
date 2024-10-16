<?php
class ingrediente
{
    public function index()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new IngredienteModel();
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
            $caja = new IngredienteModel();
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
   
}