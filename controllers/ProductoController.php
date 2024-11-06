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

    public function ActualizarProducto()
    {
        try {
            $request = new Request();
            $response = new Response();
            // Obtener el JSON enviado en la solicitud
            $inputJSON = $request->getJSON();
            // Crear una instancia del modelo Combo
            $productoModel = new ProductoModel();
            // Llamar al método de actualización en el modelo y pasar el objeto JSON
            $result = $productoModel->Actualizar($inputJSON);

            // Devolver la respuesta en formato JSON
            return $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    //public function getProcesoProducto($IdProducto)
    //{
    //    try {
    //        $response = new Response();
    //        $caja = new ProductoModel();
    //        $result = $caja->ObtenerProcesoProducto($IdProducto);
    //        //Dar respuesta
    //        $response->toJSON($result);
    //    } catch (Exception $e) {
    //        handleException($e);
    //    }
    //}
   
}