<?php
class producto
{
    public function index()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new ProductoModel();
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
            $caja = new ProductoModel();
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function getProducto($IdProducto)
    {
        try {
            $response = new Response();
            $caja = new ProductoModel();
            $result = $caja->getProducto($IdProducto);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function getProcesoProducto($IdProducto)
    {
        try {
            $response = new Response();
            $caja = new PreparacionModel();
            $result = $caja->ObtenerProcesoProducto($IdProducto);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
   
}