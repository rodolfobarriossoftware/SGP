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
			$vSql = "SELECT fd.IdFacturaE, fd.Precio, fd.TotalIVA, p.Nombre, c.Nombre 
                    FROM facturaDetalle fd, producto p
                    where p.IdProducto = fd.IdProducto
                    and fd.IdFacturaD = $IdFacturaD";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch ( Exception $e ) {
			die ( $e->getMessage () );
		}
    }
    
}