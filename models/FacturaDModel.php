<?php
class FacturaDModel{
    public $enlace;
    public function __construct() {
        
        $this->enlace=new MySqlConnect();
       
    }
    public function all(){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM facturaDetalle;";
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
           
				
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
			die ( $e->getMessage () );
		}
    }

    public function getFacturaD($IdFacturaD){
        try {
            //Consulta sql
			$vSql = "SELECT 
                    fd.IdFacturaE, 
                    fd.Precio, 
                    fd.TotalIVA, 
                    fd.Cantidad, 
                    p.Nombre AS ProductoNombre, 
                    c.Nombre AS ComboNombre
                FROM 
                    facturaDetalle fd
                JOIN 
                    producto p ON p.IdProducto = fd.IdProducto
                LEFT JOIN 
                    combo c ON c.IdCombo = fd.IdCombo
                WHERE 
                    fd.IdFacturaD = $IdFacturaD;";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch ( Exception $e ) {
			die ( $e->getMessage () );
		}
    }
    
}