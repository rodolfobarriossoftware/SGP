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
    public function Guardar($objeto)
    {
        try {
            //Consulta sql
            $sql = "INSERT INTO proceso_preparacion(IdProducto,IdEstacion, Orden)
                    SELECT '$objeto->IdProducto','$objeto->IdEstacion', '$objeto->Orden'";

            //Obtener ultimo insert
            $IdProceso=$this->enlace->executeSQL_DML_last($sql);
           
            //Retornar Combo
            return $this->get($IdCombo);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function Actualizar($objeto)
    {
        try {
            // Consulta SQL
            $sql = "UPDATE proceso_preparacion pp,
                    SET pp.IdProducto = '$objeto->IdProducto',
                        pp.IdEstacion = $objeto->IdEstacion,
                        pp.Orden = '$objeto->Orden',
                    WHERE pp.IdProceso = $objeto->IdProceso;";
            // Ejecutar la consulta de actualización
            $cResults = $this->enlace->executeSQL_DML($sql);
            // --- Productos ---
            // Eliminar productos asociados al Proceso de Preparacion
            //$sql = "DELETE FROM proceso_preparacion WHERE IdProceso = $objeto->IdProceso";
            //$vResultadoD = $this->enlace->executeSQL_DML($sql);
    
            // Insertar productos nuevos asociados al combo
            //foreach ($objeto->Productos as $item) {
            //    $sql = "INSERT INTO proceso_preparacion (IdProducto, IdCombo)
            //            VALUES ($item->IdProducto, $objeto->IdCombo)";
            //    $vResultadoG = $this->enlace->executeSQL_DML($sql);
            //}
    
            // Retornar Proceso actualizado
            return $this->get($objeto->IdProducto);
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
}