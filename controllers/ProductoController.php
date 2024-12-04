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


    public function GuardarProducto()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $producto = new ProductoModel();
            //Acción del modelo a ejecutar
            $result = $producto->Guardar($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    //Mantenimientos

    public function DetalleProducto($IdProducto)
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new ProductoModel();
            $result = $caja->DetalleProducto($IdProducto);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function ActualizarProducto()
    {
    try {
        $request = new Request();
        $response = new Response();
        $inputJSON = $request->getJSON();
        $producto = new ProductoModel();
        $result = $producto->ActualizarProducto($inputJSON);
        $response->toJSON($result);
        return $response;

    } catch (Exception $e) {
        handleException($e);
    }
    }
   
}