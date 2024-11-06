<?php
class ProductoModel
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
			$vSql ="SELECT p.*, cp.Nombre AS Categoria
                    FROM Producto p
                    JOIN categoriaProducto cp ON p.IdCategoriaProducto = cp.IdCategoriaProducto;";
			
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
			$vSql = "SELECT * FROM Producto where IdProducto=$id";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

    /*Obtiene toda la informacion del producto*/
   public function getProducto($Id)
   {
       try {
           //Consulta SQL
           $estacionM = new EstacionModel();
           $categoriaM = new CategoriaModel();
           $ingredienteM = new IngredienteModel();
           $vSQL = "SELECT * FROM Producto where IdProducto=$Id";
           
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

     //Obtener Productos de un combo
     public function ObtenerProductosCombo($IdCombo)
     {
         try {
             //Consulta SQL
             $vSQL = "SELECT p.IdProducto, IdCombo, Nombre, IdCategoriaProducto, Imagen, Precio, PrecioVenta, TotalIVA
                     FROM producto_combo pc, producto p
                     WHERE pc.IdProducto = p.IdProducto
                     AND pc.IdCombo = $IdCombo";
             
             //Ejecutar la consulta
             $vResultado = $this->enlace->executeSQL($vSQL);
             //Retornar el resultado
             return $vResultado;
         } catch (Exception $e) {
             handleException($e);
         }
     }

 //Mantienimientos 
   public function Guardar($objeto)
    {
        try {
            //Consulta sql
            $sql = "INSERT INTO producto (Nombre, IdCategoriaProducto, Imagen, Precio, PrecioVenta, TotalIVA)
                    SELECT '$objeto->Nombre', $objeto->IdCategoriaProducto,'$objeto->Imagen', $objeto->Precio AS Precio, $objeto->Precio + ($objeto->Precio * i.Porcentaje) AS PrecioVenta, $objeto->Precio * i.Porcentaje AS TotalIVA
                    FROM iva i
                    WHERE i.Id = 1;";

            //Obtener ultimo insert
            $IdProducto=$this->enlace->executeSQL_DML_last($sql);

              // Insertar ingredientes nuevos asociados al producto
              foreach ($objeto->Ingredientes as $item) {
                $sql = "INSERT INTO producto_ingrediente (IdIngrediente, IdProducto)
                VALUES ($item->IdIngrediente, $IdProducto)";
                $vResultadoG = $this->enlace->executeSQL_DML($sql);
              }

            //Retornar Combo
            return $this->get($IdProducto);
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function Actualizar($objeto)
    {
        try {
            //Consulta SQL
             $sql = "UPDATE producto, (SELECT Porcentaje FROM iva WHERE Id = 1) AS i
             SET producto.Nombre = '$objeto->Nombre',
                 producto.IdCategoriaProducto = $objeto->IdCategoriaProducto,
                 producto.Imagen = '$objeto->Imagen',
                 producto.Precio = $objeto->Precio,
                 producto.PrecioVenta = $objeto->Precio + ($objeto->Precio * i.Porcentaje),
                 producto.TotalIVA = $objeto->Precio * i.Porcentaje
             WHERE producto.IdProducto = $objeto->IdProducto;";
            
            //Ejecutar la consulta
            $cResults = $this->enlace->executeSQL_DML($sql);
            // --- Ingredientes ---
            // Eliminar ingredientes asociados al producto
             $sql = "DELETE FROM producto_ingrediente WHERE IdProducto = $objeto->IdProducto";
             $vResultadoD = $this->enlace->executeSQL_DML($sql);

            // Insertar ingredientes nuevos asociados al producto
            foreach ($objeto->Ingredientes as $item) {
            $sql = "INSERT INTO producto_ingrediente (IdIngrediente, IdProducto)
            VALUES ($item->IdIngrediente, $objeto->IdProducto)";
            $vResultadoG = $this->enlace->executeSQL_DML($sql);
            }
             // Retornar combo actualizado
             return $this->get($objeto->IdProducto);
        } catch (Exception $e) {
            handleException($e);
        }
    }
}
