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
    
    //POST Crear
    /*
    public function create()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $caja = new ComboModel();
            //Acción del modelo a ejecutar
            $result = $caja->create($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    */
    //PUT actualizar
    /*
    public function update()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $caja = new ComboModel();
            //Acción del modelo a ejecutar
            $result = $caja->update($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
*/
    public function getCombo($idComboE)
    {
        try {
            $response = new Response();
            $caja = new ComboModel();
            $result = $caja->getCombo($idComboE);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
   

}

