<?php
class procesoPreparacion
{
    public function index()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new ProcesoPreparacionModel();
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
            $caja = new ProcesoPreparacionModel();
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    //Mantenimientos
    public function TodosProcesosPreparacion()
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new ProcesoPreparacionModel();
            $result = $caja->ProductoProcesoPreparacion();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function DetalleProcesosPreparacion($IdProducto)
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new ProcesoPreparacionModel();
            $result = $caja->ProcesosIDProducto($IdProducto);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }


    public function GuardarProceso()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $pp = new ProcesoPreparacionModel();
            //Acción del modelo a ejecutar
            $result = $pp->GuardarEnlace($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    
    public function ActualizarProceso()
    {
    try {
        $request = new Request();
        $response = new Response();
        // Obtener el JSON enviado en la solicitud
        $inputJSON = $request->getJSON();
        // Crear una instancia del modelo Combo
        $pp = new ProcesoPreparacionModel();
        // Llamar al método de actualización en el modelo y pasar el objeto JSON
        $result = $pp->ActualizarEnlace($inputJSON);

        // Devolver la respuesta en formato JSON
        return $response->toJSON($result);

    } catch (Exception $e) {
        handleException($e);
    }
    }
}

