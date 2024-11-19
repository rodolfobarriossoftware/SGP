<?php
class combo
{
    //GET listar
    public function index()
    {
        try {
            $response = new Response();
            //Instancia combo
            $caja = new ComboModel;
            //Método del combo
            $result = $caja->all();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException("No se encontro el archivo \n"+$e);
        }
    }

    //GET Obtener 
    public function get($param)
    {
        try {
            $response = new Response();
            //Instancia del modelo
            $caja = new ComboModel();
            //Acción del modelo a ejecutar
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException("No se encontro el archivo \n"+$e);
        }
    }
    
    public function getCombo($IdCombo)
    {
        try {
            $response = new Response();
            $caja = new ComboModel();
            $result = $caja->getCombo($IdCombo);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    //Mantenimientos

    public function GuardarCombo()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $combo = new ComboModel();
            //Acción del modelo a ejecutar
            $result = $combo->Guardar($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function DetalleCombo($IdCombo)
    {
        try {
            $response = new Response();
            //Obtener el listado del Modelo
            $caja = new ComboModel();
            $result = $caja->DetalleCombo($IdCombo);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function ActualizarCombo()
    {
    try {
        $request = new Request();
        $response = new Response();
        // Obtener el JSON enviado en la solicitud
        $inputJSON = $request->getJSON();
        // Crear una instancia del modelo Combo
        $cm = new ComboModel();
        // Llamar al método de actualización en el modelo y pasar el objeto JSON
        $result = $cm->ActualizarEnlace($inputJSON);

        // Devolver la respuesta en formato JSON
        return $response->toJSON($result);

    } catch (Exception $e) {
        handleException($e);
    }
    }



}

