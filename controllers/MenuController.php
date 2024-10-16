<?php
class menu
{
    public function index()
    {
        try {
            $response = new Response();
            //Instancia menu
            $caja = new MenuModel;
            //Método del menu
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
            $caja = new MenuModel();
            //Acción del modelo a ejecutar
            $result = $caja->get($param);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException("No se encontro el archivo \n"+$e);
        }
    }

    public function getMenuInactivo(){
        try {
            $response = new Response();
            //Instancia del modelo
            $caja = new MenuModel();
            //Acción del modelo a ejecutar
            $result = $caja->getMenuInactivo();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException("No se encontro el archivo \n"+$e);
        }
    }

    public function getMenu()
    {
        try {
            $response = new Response();
            //Instancia del modelo
            $caja = new MenuModel();
            //Acción del modelo a ejecutar
            $result = $caja->getMenu();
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
            $caja = new MenuModel();
            //Acción del modelo a ejecutar
            $result = $caja->create($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    //PUT actualizar
    public function update()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $caja = new MenuModel();
            //Acción del modelo a ejecutar
            $result = $caja->update($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    */
    public function getMenuCompleto(){
        try {
            $response = new Response();
            $caja = new MenuModel();
            $result = $caja->getMenuCompleto();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function getMenuAllProducto()
    {
        try {
            $response = new Response();
            $caja = new MenuModel();
            $result = $caja->getMenuProductos();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function getMenuAllCombos(){
        try {
            $response = new Response();
            $caja = new MenuModel();
            $result = $caja->getMenuCombos();
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
   
}
