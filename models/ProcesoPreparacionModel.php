<?php
class ProcesoPreparacionModel
{
    public $enlace;
    public function __construct()
    {
        $this->enlace = new MySqlConnect();
    }

/*Listar */
public function all(){
    try {
        //Consulta sql
        $vSql ="SELECT * FROM proceso_preparacion;";
        
        //Ejecutar la consulta
        $vResultado = $this->enlace->ExecuteSQL ($vSql);
            
        // Retornar el objeto
        return $vResultado;
    } catch (Exception $e) {
        handleException($e);
    }
}


/*Obtener */
public function get($id)
{
    try {
        //Consulta sql
        $vSql = "SELECT * FROM proceso_preparacion where IdProceso=$id";
        
        //Ejecutar la consulta
        $vResultado = $this->enlace->ExecuteSQL ( $vSql);
        // Retornar el objeto
        return $vResultado[0];
    } catch (Exception $e) {
        handleException($e);
    }
}

    // Mantenimientos

    //Mostrar El nombre del producto 
    //Cantidad Pasos: cantidad total de estaciones que componen su proceso de preparación
    
    public function ProductoProcesoPreparacion(){
        try {
            $Sql = "SELECT p.IdProducto,
                           p.Nombre AS Producto,
                           p.Imagen AS Foto,
                           COUNT(pp.Orden) AS CantidadEstaciones
                    FROM producto p
                    LEFT JOIN proceso_preparacion pp ON p.IdProducto = pp.IdProducto
                    GROUP BY p.IdProducto, p.Nombre, p.Imagen
                    ORDER BY CantidadEstaciones DESC";

            $vResultado = $this->enlace->ExecuteSQL ($Sql);
             return $vResultado;

        } catch (Exception $e) {
            handleException($e);
        }
        
    }

    public function ProcesosIDProducto($IdProducto) {
        try {

            $SqlProducto = "SELECT 
                                p.Nombre AS Producto,
                                p.Imagen AS Foto
                            FROM 
                                producto p
                            WHERE 
                                p.IdProducto = $IdProducto";

            $SqlEstaciones = "SELECT 
                                 e.Nombre AS NombreEstacion,
                                 e.Detalle AS DetalleEstacion,
                                 pp.Orden AS OrdenProceso
                              FROM 
                                 proceso_preparacion pp
                              JOIN 
                                 estacion e ON pp.IdEstacion = e.IdEstacion
                              WHERE 
                                 pp.IdProducto = $IdProducto
                              ORDER BY 
                                 pp.Orden DESC";
    
            $Producto = $this->enlace->ExecuteSQL($SqlProducto);
    
            $Estaciones = $this->enlace->ExecuteSQL($SqlEstaciones);

            $Resultado[0] = $Producto;
            $Resultado[1] = $Estaciones;
            
            return $Resultado;
    
        } catch (Exception $e) {
            handleException($e);
        }
    }
    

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