<?php
class contador
{
    public function index()
    {
        try {
            $response = new Response();
            $caja = new ContadorModel;
            $result = $caja->all();
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException("No se encontro el archivo \n"+$e);
        }
    }

    public function Conteo()
    {
        try {
            $response = new Response();
            $contar = new ContadorModel();
            $result = $contar->Conteo();
            $response->toJSON($result);
        } catch (Exception $e) {
            handleException($e);
        }
    }
}