<?php
class ProcesoPreparacionModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }

    // Mantenimientos

    // Insert
    public function GuardarEnlace($objeto)
    {
        try {
            foreach ($objeto->Estaciones as $item) {
   
                $sql = "INSERT INTO proceso_preparacion (IdProducto, IdEstacion, Orden)
                        VALUES ($objeto->IdProducto, $item->IdEstacion, $item->Orden);";
                $vResultadoA = $this->enlace->executeSQL_DML($sql);
            }
    
            $var = new EstacionModel();

            return $var->obtenerDetalleProceso($objeto->IdProducto);
    
        } catch (Exception $e) {
            handleException($e);
        }
    }


    public function ActualizarEnlace($objeto)
    {
        try {
            // Eliminar los registros de estaciones actuales asociados al producto
            $sqlDelete = "DELETE FROM proceso_preparacion WHERE IdProducto = $objeto->IdProducto";
            $this->enlace->executeSQL_DML($sqlDelete);
    
            // Insertar las nuevas estaciones en el proceso de preparación
            foreach ($objeto->Estaciones as $item) {
                $sqlInsert = "INSERT INTO proceso_preparacion (IdProducto, IdEstacion, Orden)
                              VALUES ($objeto->IdProducto, $item->IdEstacion, $item->Orden)";
                $this->enlace->executeSQL_DML($sqlInsert);
            }
    
            // Crear una instancia del modelo EstacionModel para obtener detalles del proceso actualizado
            $var = new EstacionModel();
            
            // Retornar el detalle actualizado del proceso de preparación
            return $var->obtenerDetalleProceso($objeto->IdProducto);
    
        } catch (Exception $e) {
            handleException($e);
        }
    }
}