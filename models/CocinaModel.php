<?php
class CocinaModel{
    public $enlace;
    private $pusher;
    public function __construct() {

        $this->pusher = require 'send-event.php';
        $this->enlace=new MySqlConnect();
       
    }
    public function all(){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM cocina;";
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
           
				
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
            handleException($e);
		}
    }

    public function getCocina($IdCocina){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM cocina WHERE IdCocina = $IdCocina;";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
            handleException($e);
		}
    }

    public function getCocinaProductos($IdCocina) {
        try {
            // Consulta SQL para obtener los productos de la cocina
            $vSql = "SELECT 
            c.IdProducto, 
            c.IdCombo, 
            p.Nombre AS NombreProducto
         FROM 
            cocina c
         LEFT JOIN 
            producto p ON c.IdProducto = p.IdProducto
         WHERE 
            c.IdCocina = $IdCocina;";
            
            // Ejecutar la consulta
            $vResultado = $this->enlace->ExecuteSQL($vSql);
    
            // Asegúrate de convertir el resultado a un array asociativo
            $vResultado = json_decode(json_encode($vResultado), true);
    
            $productosFinales = [];
    
            foreach ($vResultado as $producto) {
                if (!empty($producto['IdCombo'])) { // Verificar si IdCombo no está vacío
                    // Si es un combo, llamar a getProductosCombo para obtener los productos del combo
                    $productosCombo = $this->getProductosCombo($producto['IdCombo']);
                    $productosFinales = array_merge($productosFinales, $productosCombo[0]);
                } else {
                     // Si no es un combo, agregar directamente el producto
                    $productosFinales[] = ['Producto' => $producto['NombreProducto']];
                }
            }
    
            // Retornar todos los productos (incluyendo productos individuales y productos dentro de combos)
            return $productosFinales;
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function getProductosCombo($IdCombo) {
        try {
            // Consulta SQL para obtener los productos del combo
            $SqlProductos = "SELECT 
                                p.Nombre AS Producto
                             FROM 
                                producto_combo pc
                             JOIN 
                                producto p ON pc.IdProducto = p.IdProducto
                             WHERE 
                                pc.IdCombo = $IdCombo";
    
            $Productos = $this->enlace->ExecuteSQL($SqlProductos);
            $Resultado[0] = $Productos ?: [];
    
            // Retornar el objeto
            return $Resultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    //Mantenimiento Factura Detalle
    public function CrearCocina($objeto) {
        try {

            foreach ($objeto->Cocina as $item) {
                $IdProducto = isset($item->IdProducto) ? $item->IdProducto : "NULL";
                $IdCombo = isset($item->IdCombo) ? $item->IdCombo : "NULL";
    
                $sql = "INSERT INTO db_sgp.cocina
                            (IdFacturaD, IdEstacion, IdCombo, IdProducto, Cantidad)
                        VALUES
                            ($objeto->IdFacturaE, $objeto->IdEstacion, $IdCombo, $IdProducto, $item->Cantidad);";
                
                $this->enlace->executeSQL_DML_last($sql);
            }

            if($this->pusher){  
               
                $this->pusher->trigger('canal-cocinas', 'evento-nueva-cocina', [
                    'message' => 'cocina',
                    'cocina' => [
                        'IdCocina' => $objeto->IdCocina,
                        'IdEstacion' => $objeto->IdEstacion
                       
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