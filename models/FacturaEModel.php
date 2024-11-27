<?php
class FacturaEModel {
    private $pusher;
    public $enlace;
    
    public function __construct() {
        $this->pusher = require 'send-event.php';
        $this->enlace = new MySqlConnect();
    }
    
    public function all() {
        try {
            // Consulta SQL
            $vSql = "SELECT * FROM facturaEncabezado ORDER BY Fecha DESC;";
            
            // Ejecutar la consulta
            $vResultado = $this->enlace->executeSQL($vSql);
            if (!empty($vResultado) && is_array($vResultado)) {
                for ($i = 0; $i <= count($vResultado) - 1; $i++) { 
                    $vResultado[$i] = $this->get($vResultado[$i]->IdFacturaE);
                }
            }
            // Retornar el objeto
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function get($id) {
        try {
            $facturaDM = new FacturaDModel();
            $entregaM  = new MetodoEntregaModel();
            $usuarioM  = new UsuarioModel();
            
            // Consulta SQL
            $vSql = "SELECT * FROM facturaEncabezado WHERE IdFacturaE = $id";           
            
            // Ejecutar la consulta
            $vResultado = $this->enlace->executeSQL($vSql);
            if (!empty($vResultado)) {
                $vResultado = $vResultado[0];
                // Método de Entrega
                $vResultado->entrega = $entregaM->get($vResultado->IdCategoriaEntrega);
                // Usuario
                $vResultado->usuario = $usuarioM->get($vResultado->IdUsuario);
                // Lista de productos o combos
                $vResultado->facturaD = $facturaDM->getFacturaD($id);
            }
            // Retornar el objeto
            return $vResultado;
        } catch (Exception $e) {
            handleException($e);
        }
    }

    //Debo de mostrar todas las facturas para el cocinero o repartidor
        public function TodasFacturas() {
          try {
            $Sql= "SELECT e.IdFacturaE, DATE_FORMAT(e.Fecha, '%d/%m/%Y') AS Fecha, e.IdUsuario, 
                          e.IdCategoriaEntrega, e.IdMetodoPago, e.PrecioVenta, e.IdEstado,
                          SUM(d.Cantidad) AS CantidadTotal
                   FROM   facturaencabezado e
                   JOIN   facturadetalle d ON e.IdFacturaE = d.IdFacturaE
                   WHERE e.IdEstado != 5
                   GROUP BY e.IdFacturaE";

            //Hay que mejorar los detalles 
            return $Resultado = $this->enlace->executeSQL($Sql);

          } catch (Exception $e) {
            handleException($e);
          }   
        }
    //Se debe mostrar todos los pedidos de un cliente
    public function MostrarFacturasCliente($IdUsuario){
        try {
            $Sql= "SELECT e.IdFacturaE, DATE_FORMAT(e.Fecha, '%d/%m/%Y') AS Fecha,
                      e.IdUsuario, e.IdCategoriaEntrega, e.IdMetodoPago,
                      e.PrecioVenta, e.IdEstado,SUM(d.Cantidad) AS CantidadTotal
                FROM  facturaencabezado e
                JOIN  facturadetalle d ON e.IdFacturaE = d.IdFacturaE
                WHERE e.IdUsuario = $IdUsuario
                AND e.IdEstado != 6
                GROUP BY e.IdFacturaE";
         $IdFacturaE = $this->enlace->executeSQL($Sql);

         
        return $IdFacturaE;

        } catch (Exception $e) {
            handleException($e);
        }
        
    }


    //Mantenimiento Factura Encabezado
    public function CrearFacturaEncabezado($objeto) {
        try {
                
            $vSql = "INSERT INTO facturaencabezado (IdFacturaE, Fecha, IdUsuario, IdCategoriaEntrega,
                                                    IdMetodoPago, PrecioVenta, IdEstado)
                     VALUES ($objeto->IdFacturaE,'$objeto->Fecha', '$objeto->IdUsuario', '$objeto->IdCategoriaEntrega', 
                              '$objeto->IdMetodoPago', '$objeto->PrecioVenta', '$objeto->IdEstado')";
                              // Ejecutar y obtener el ID de la factura

                      $IdFacturaE = $this->enlace->executeSQL_DML_last($vSql);

                      $facturaD = new FacturaDModel();
                      $facturaD -> CrearFacturaDetalle($objeto);

            return $this->get($IdFacturaE); 
            // Hay que crear una funcion para visualizar la factura
    
        } catch (Exception $e) {
             handleException($e);
        }
    }

    public function ActualizarEstadoFactura($objeto){
        try {
            $estadoActual = $objeto->IdEstado;
            switch ($estadoActual) {
                case 1:
                case 2:
                case 3:
                case 4:
                    $nuevoEstado = $estadoActual + 1;

                    $Sql = "UPDATE facturaencabezado 
                            SET IdEstado = $nuevoEstado 
                            WHERE IdFacturaE = $objeto->IdFacturaE";

                    $Resultado = $this->enlace->executeSQL_DML($Sql);

                    if($this->pusher){
                        $this->pusher->trigger('canal-facturas', 'evento-nueva-factura', [
                       'message' => 'factura',
                       'factura' => [
                       'IdFacturaE' => $objeto->IdFacturaE,
                       'IdEstado' => $nuevoEstado
                       ]
                   ]);
   
               }else{
   
                   throw new Exception('La instancia de Pusher no está inicializada');
               }
                    return $Resultado;
                default:
                    return false;
                    }

        } catch (Exception $e) {
            handleException($e);
       }
    }
}

