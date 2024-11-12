<?php
//class Rental
class facturaE
{
    //Listar en el API
    public function index()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $facturaE = new FacturaEModel();
            $result = $facturaE->all();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    public function getFacturaE($param)
    {

        try {
            $response = new Response();
            //Instancia del modelo
            $facturaE = new FacturaEModel();
            //Acción del modelo a ejecutar
            $result = $facturaE->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
        
    //POST Crear
    public function crear()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $facturaE = new FacturaEModel($inputJSON);
            //Acción del modelo a ejecutar
            $result = $facturaE->crear($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
}
