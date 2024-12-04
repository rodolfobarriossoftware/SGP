<?php
//class Rental
class cocina
{
    //Listar en el API
    public function index()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $cocina = new CocinaModel();
            $result = $cocina->all();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    public function getCocina($param)
    {

        try {
            $response = new Response();
            //Instancia del modelo
            $cocina = new CocinaModel();
            //Acción del modelo a ejecutar
            $result = $cocina->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function getFacturaProductos($param)
    {

        try {
            $response = new Response();
            $cocina = new CocinaModel();
            $result = $cocina->getFacturaProductos($param);
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function TodosPedidos()
    {
        try {
            $response = new Response();
            $cocina = new CocinaModel();
            $result = $cocina->TodosPedidos();
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }


    public function MostrarPedido($param)
    {
        try {
            $response = new Response();
            $cocina = new CocinaModel();
            $result = $cocina->MostrarPedido($param);
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    //Mantenimiento Factura
    public function CrearCocina()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $cocina = new CocinaModel($inputJSON);
            //Acción del modelo a ejecutar
            $result = $cocina->CrearCocina($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function ActualizarEstacionCocina()
    {
        try {
            $request = new Request();
            $response = new Response();
            $inputJSON = $request->getJSON();
            $cocina = new CocinaModel($inputJSON);
            $result = $cocina->ActualizarEstacionCocina($inputJSON);
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

   
}
