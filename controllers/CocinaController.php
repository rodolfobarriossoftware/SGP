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
    public function getFacturaE($param)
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

    public function getCocinaProductos($param)
    {

        try {
            $response = new Response();
            $cocina = new CocinaModel();
            $result = $cocina->getCocinaProductos($param);
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function TodasFacturas()
    {
        try {
            $response = new Response();
            $facturaE = new FacturaEModel();
            $result = $facturaE->TodasFacturas();
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }


    public function MostrarFacturaCliente($param)
    {
        try {
            $response = new Response();
            $facturaE = new FacturaEModel();
            $result = $facturaE->MostrarFacturasCliente($param);
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    //Mantenimiento Factura
    public function CrearFactura()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $facturaE = new FacturaEModel($inputJSON);
            //Acción del modelo a ejecutar
            $result = $facturaE->CrearFacturaEncabezado($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function ActualizarEstadoFactura()
    {
        try {
            $request = new Request();
            $response = new Response();
            $inputJSON = $request->getJSON();
            $facturaE = new FacturaEModel($inputJSON);
            $result = $facturaE->ActualizarEstadoFactura($inputJSON);
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

   
}
