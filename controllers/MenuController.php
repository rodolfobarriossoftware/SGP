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

    //Mantenimiento Menu

    public function GuardarMenu()
    {
        try {
            $request = new Request();
            $response = new Response();
            //Obtener json enviado
            $inputJSON = $request->getJSON();
            //Instancia del modelo
            $menu = new MenuModel();
            //Acción del modelo a ejecutar
            $result = $menu->Guardar($inputJSON);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }


    public function getMenuSeleccionado($param){
        try {
            $response = new Response();
            $caja = new MenuModel();
            $result = $caja->getMenuSeleccionado($param);
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException("No se encontro el archivo \n"+$e);
        }
    }

     
   public function DetalleMenu($IdMenu)
        {
            try {
                $response = new Response();
                //Obtener el listado del Modelo
                $caja = new MenuModel();
                $result = $caja->DetalleMenu($IdMenu);
                //Dar respuesta
                $response->toJSON($result);
            } catch (Exception $e) {
                handleException($e);
            }
        }
        
        public function ActualizarMenu()
        {
        try {
            $request = new Request();
            $response = new Response();
            // Obtener el JSON enviado en la solicitud
            $inputJSON = $request->getJSON();
            // Crear una instancia del modelo Combo
            $mm = new MenuModel();
            // Llamar al método de actualización en el modelo y pasar el objeto JSON
            $result = $mm->ActualizarEnlace($inputJSON);
    
            // Devolver la respuesta en formato JSON
            return $response->toJSON($result);
    
        } catch (Exception $e) {
            handleException($e);
        }
        }
   
}
