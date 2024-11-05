<?php
class procesoPreparacion
{
    //Mantenimientos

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
            $result = $pp->Guardar($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    // ComboController.php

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
        $result = $pp->Actualizar($inputJSON);

        // Devolver la respuesta en formato JSON
        return $response->toJSON($result);

    } catch (Exception $e) {
        handleException($e);
    }
    }



}

