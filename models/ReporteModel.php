<?php
class ReporteModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }

    //Productos mas comprados
    public function VistaProductosMasComprados(){
        try {
            
            $vSql = "SELECT * FROM VistaProductoMasComprado";
			$vResultado = $this->enlace->ExecuteSQL($vSql);	
			return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

    //Producto menos comprados
    public function VistaProductosMenosComprados(){
        try {
            
            $vSql = "SELECT * FROM VistaProductosMenosComprados";
			$vResultado = $this->enlace->ExecuteSQL($vSql);	
			return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

    //Combos mas comprados
    public function VistaCombosMasComprados(){
        try {
            
            $vSql = "SELECT * FROM VistaComboMasComprado";
			$vResultado = $this->enlace->ExecuteSQL($vSql);	
			return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

    //Combos menos comprados
    public function VistaCombosMenosComprados(){
        try {
            
            $vSql = "SELECT * FROM VistaCombosMenosComprados";
			$vResultado = $this->enlace->ExecuteSQL($vSql);	
			return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

    //Pedidos
    public function VistaCantidadPedidosPorEstado(){
        try {
            
            $vSql = "SELECT * FROM VistaCantidadPedidosPorEstado";
			$vResultado = $this->enlace->ExecuteSQL($vSql);	
			return $vResultado;
		} catch (Exception $e) {
            handleException($e);
        }
    }

    

}