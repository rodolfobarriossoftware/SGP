<?php

require_once "vendor/autoload.php";

use Firebase\JWT\JWT;

class usuario
{
    private $secret_key = 'c7645d3c2e098c0efc9ebc0f025b0481190d702ebb714e9cea678fe67d365417';
   
    public function index()
    {
        try {
            $response = new Response();
 
            $caja = new UsuarioModel();
            $result = $caja->all();
 
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function get($param)
    {
        $response = new Response();
        $usuario = new UsuarioModel();
        $result = $usuario->get($param);
        
        $response->toJSON($result);
    }

    public function getUsuario($IdUsuario)
    {
        try {
            $response = new Response();
            $caja = new UsuarioModel();
            $result = $caja->getUsuario($IdUsuario);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }


    //Gestion Usuario
    /*
    public function login()
    {
        $response = new Response();
        $request = new Request();
        //Obtener json enviado
        $inputJSON = $request->getJSON();
        $usuario = new UsuarioModel();
        $result = $usuario->login($inputJSON);
        if (isset($result) && !empty($result) && $result != false) {
            $response->toJSON($result);
        } else {
            $response->toJSON($response, "Usuario no valido");
        }
    }*/

    public function create()
    {
        $response = new Response();
        $request = new Request();
        $inputJSON = $request->getJSON();
        $usuario = new UsuarioModel();
        $result = $usuario->create($inputJSON);
        //Dar respuesta
        $response->toJSON($result);
    }

    public function getUsuarioPorFactura($IdFactura)
    {
        try {
            $response = new Response();
            $caja = new UsuarioModel();
            $result = $caja->getUsuarioPorFactura($IdFactura);
            //Dar respuesta
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }

   
}