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
            handleException($e);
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
            handleException($e);
		}
    }
    


    //Mantenimiento Factura Detalle
    public function CrearFacturaDetalle($objeto) {
        try {
                
            foreach ($objeto->FacturaDetalle as $item) {
                $idProducto = isset($item->IdProducto) ? $item->IdProducto : "NULL";
                $idCombo = isset($item->IdCombo) ? $item->IdCombo : "NULL";
    
                $sql = "INSERT INTO db_sgp.facturaDetalle
                            (IdFacturaE, IdProducto, IdCombo, Cantidad, Precio, TotalIVA)
                        VALUES
                            ($objeto->IdFacturaE, $idProducto, $idCombo, $item->Cantidad, $item->Precio, $item->TotalIVA);";
                
                $this->enlace->executeSQL_DML($sql);
            }

            return "Agregado con exito";
    
        } catch (Exception $e) {
            // En caso de error, deshacer la transacción
            $this->enlace->executeSQL("ROLLBACK;");
            handleException($e);
        }
    }


}