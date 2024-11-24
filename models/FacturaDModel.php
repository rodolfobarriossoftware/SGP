<?php
class FacturaDModel{
    public $enlace;
    private $pusher;
    public function __construct() {

        $this->pusher = require 'send-event.php';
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

    public function getFacturaD($IdFacturaE){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM facturadetalle WHERE IdFacturaE = $IdFacturaE;";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
            handleException($e);
		}
    }
    


    //Mantenimiento Factura Detalle
    public function CrearFacturaDetalle($objeto) {
        try {

            foreach ($objeto->FacturaDetalle as $item) {
                $IdProducto = isset($item->IdProducto) ? $item->IdProducto : "NULL";
                $IdCombo = isset($item->IdCombo) ? $item->IdCombo : "NULL";
    
                $sql = "INSERT INTO db_sgp.facturaDetalle
                            (IdFacturaE, IdProducto, IdCombo, Cantidad, Precio, TotalIVA)
                        VALUES
                            ($objeto->IdFacturaE, $IdProducto, $IdCombo, $item->Cantidad, $item->Precio, $item->TotalIVA);";
                
                $this->enlace->executeSQL_DML_last($sql);
            }

            if($this->pusher){  
               
                $this->pusher->trigger('canal-facturas', 'evento-nueva-factura', [
                    'message' => 'factura',
                    'factura' => [
                        'IdFacturaE' => $objeto->IdFacturaE,
                        'IdEstado' => $objeto->IdEstado
                       
                    ]
                ]);
            }else{
                throw new Exception('La instancia de Pusher no está inicializada');
            }


            return "Agregado con exito";
    
        } catch (Exception $e) {
            // En caso de error, deshacer la transacción
            $this->enlace->executeSQL("ROLLBACK;");
            handleException($e);
        }
    }


}