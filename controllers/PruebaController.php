<?php
//localhost:81/apimovie/prueba
class prueba{
    public function index(){
        //echo "Mensaje";
        $nombre="Guillermo Barrantes";
        $result="El nombre es: $nombre";
        $result2='El nombre es $nombre';
        //echo $result;
        //print ($result2);
        $array=array(); //$array=[];
        $array['Nombre']='Miguel';
        $array['Edad']=36;
        $array['Tags']=array('php','web','dev');
        $array['Contacto']=array(
            'Sitio'=>'migueldev.com',
            'Direccion'=>NULL
        );
        $response=new Response();
        $response->toJSON($array);

    }
}