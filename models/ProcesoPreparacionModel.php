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

/*Obtiene toda la informacion del Proceso*/
public function getProceso($Id)
{
   try {
       //Consulta SQL
       $estacionM = new EstacionModel();
       $categoriaM = new CategoriaModel();
       $ingredienteM = new IngredienteModel();
       $vSQL = "SELECT * FROM proceso_preparacion where IdProceso=$Id";
       
       //Ejecutar la consulta
       $vResultado = $this->enlace->executeSQL($vSQL);
       if (!empty($vResultado)) {
         $vResultado = $vResultado[0];
         //Categoria
         $categoria = $categoriaM->getCategoria($vResultado->IdCategoriaProducto);
         $vResultado->IdCategoriaProducto = $categoria;
         //Ingrediente
         $ingrediente = $ingredienteM->getIngrediente($Id);
         $vResultado->ListaIngredientes = $ingrediente;
         //Estaciones
         $Proceso = $estacionM->getEstacion($Id);
         $vResultado->ProcesosPreparacion = $Proceso;
           
       }
       //Retornar el resultado
       return $vResultado;
   } catch (Exception $e) {
       handleException($e);
   }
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