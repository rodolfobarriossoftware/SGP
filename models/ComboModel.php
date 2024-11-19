<?php
class ComboModel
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
			$vSql = "SELECT c.*, cp.Nombre AS Categoria
                    FROM Combo c
                    JOIN categoriaProducto cp ON c.IdCategoriaProducto = cp.IdCategoriaProducto;";
			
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
			$vSql = "SELECT * FROM Combo where IdCombo=$id";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

    /*Obtener los Productos de un combo*/
    public function getCombo($Id){
      try {
          //Consulta SQL
          $productoM = new ProductoModel();
          $categoriaM= new CategoriaModel();
          $vSQL = "SELECT * FROM Combo where IdCombo=$Id";
           
          //Ejecutar la consulta
          $vResultado = $this->enlace->executeSQL($vSQL);
          if (!empty($vResultado)) {
            $vResultado = $vResultado[0];
            //Categoria
             $categoria = $categoriaM->get($vResultado->IdCategoriaProducto);
             $vResultado->IdCategoriaProducto = $categoria;
            //Productos
            $producto = $productoM->ObtenerProductosCombo($Id);
            $vResultado->id_producto = $producto;
          }
          //Retornar el resultado
          return $vResultado;
      } catch (Exception $e) {
          handleException($e);
      }
    }

    // Mantenimientos

    // Insert
    public function Guardar($objeto)
    {
        try {
            //Consulta sql
            $sql = "INSERT INTO combo(Nombre, IdCategoriaProducto, Imagen, Precio, PrecioVenta, TotalIVA)
                    SELECT '$objeto->Nombre', $objeto->IdCategoriaProducto,'$objeto->Imagen', $objeto->Precio AS Precio, $objeto->Precio + ($objeto->Precio * i.Porcentaje) AS PrecioVenta, $objeto->Precio * i.Porcentaje AS TotalIVA
                    FROM iva i
                    WHERE i.Id = 1;";

            //Obtener ultimo insert
            $IdCombo=$this->enlace->executeSQL_DML_last($sql);
             //--- Productos ---
            //Enlace de productos
            foreach ($objeto->Productos as $item) {
                $sql="INSERT INTO producto_combo (IdProducto, IdCombo)
                      VALUES ($item->IdProducto,$IdCombo);";
                $vResultadoA=$this->enlace->executeSQL_DML($sql);
            }
            //Retornar Combo
            return $this->get($IdCombo);
        } catch (Exception $e) {
            handleException($e);
        }
    }

        // Mantenimientos

        public function DetalleCombo($IdCombo) {
            try {

                $SqlCombo = "SELECT 
                                    c.Nombre AS Combo,
                                    c.Imagen AS Foto
                                FROM 
                                    combo c
                                WHERE 
                                    c.IdCombo = $IdCombo";

                $SqlProductos = "SELECT 
                                    p.Nombre AS Producto
                                FROM 
                                    producto_combo pc
                                JOIN 
                                    producto p ON pc.IdProducto = p.IdProducto
                                WHERE 
                                    pc.IdCombo = $IdCombo";

                $Combo = $this->enlace->ExecuteSQL($SqlCombo);

                $Productos = $this->enlace->ExecuteSQL($SqlProductos);

                $Resultado[0] = $Combo  ?: [];
                $Resultado[1] = $Productos  ?: [];
                
                return $Resultado;

            } catch (Exception $e) {
                handleException($e);
            }
        }


        public function ActualizarEnlace($objeto)
        {
            try {
                // Eliminar los registros
                $sqlDelete = "DELETE FROM producto_combo WHERE IdCombo = $objeto->IdCombo";
                $this->enlace->executeSQL_DML($sqlDelete);

                // Actualizar el producto
                $vSql = "UPDATE combo
                        SET 
                            Nombre = '$objeto->Nombre',
                            IdCategoriaProducto = $objeto->IdCategoriaProducto,
                            Imagen = '$objeto->Imagen',
                            Precio = $objeto->Precio,
                            PrecioVenta = $objeto->PrecioVenta,
                            TotalIVA = $objeto->PrecioVenta 
                        WHERE IdCombo = $objeto->IdCombo;";

                //Obtener ultimo insert
                $vResultado = $this->enlace->executeSQL_DML($vSql);

                // Insertar los nuevos Productos en producto_combo
                foreach ($objeto->Productos as $item) {
                    $sqlInsert = "INSERT INTO producto_combo (IdCombo, IdProducto)
                                VALUES ($objeto->IdCombo, $item->IdProducto)";
                    $this->enlace->executeSQL_DML($sqlInsert);
                }

                // Consultar el combo completo actualizado
            $sqlCombo = "SELECT * FROM combo WHERE IdCombo = $objeto->IdCombo";
            $combo = $this->enlace->executeSQL($sqlCombo);

            // Consultar los productos actualizados del combo
            $sqlProductos = "SELECT pc.IdProducto, p.Nombre AS Producto 
                                FROM producto_combo pc
                                INNER JOIN producto p ON pc.IdProducto = p.IdProducto
                                WHERE pc.IdCombo = $objeto->IdCombo";
            $productos = $this->enlace->executeSQL($sqlProductos);

            // Retornar el producto actualizado con sus ingredientes
            return [
                'Combo' => $combo[0], 
                'Productos' => $productos
            ];
        } catch (Exception $e) {
            handleException($e);
        }
        }
    
}
