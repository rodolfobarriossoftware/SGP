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

// Mantenimientos

public function DetalleProducto($IdProducto) {
    try {

        $SqlProducto = "SELECT 
                            p.Nombre AS Producto,
                            p.Imagen AS Foto
                        FROM 
                            producto p
                        WHERE 
                            p.IdProducto = $IdProducto";

        $SqlIngredientes = "SELECT 
                             i.Nombre AS Ingrediente
                          FROM 
                             producto_ingrediente pi
                          JOIN 
                             ingrediente i ON pi.IdIngrediente = i.IdIngrediente
                          WHERE 
                             pi.IdProducto = $IdProducto";

        $Producto = $this->enlace->ExecuteSQL($SqlProducto);

        $Ingredientes = $this->enlace->ExecuteSQL($SqlIngredientes);

        $Resultado[0] = $Producto  ?: [];
        $Resultado[1] = $Ingredientes  ?: [];
        
        return $Resultado;

    } catch (Exception $e) {
        handleException($e);
    }
}


public function ActualizarEnlace($objeto)
{
    try {
        // Eliminar los registros
        $sqlDelete = "DELETE FROM producto_ingrediente WHERE IdProducto = $objeto->IdProducto";
        $this->enlace->executeSQL_DML($sqlDelete);

        $sqlDelete = "DELETE FROM producto_combo WHERE IdProducto = $objeto->IdProducto";
        $this->enlace->executeSQL_DML($sqlDelete);

        // Actualizar el producto
        $vSql = "UPDATE producto
                SET 
                    Nombre = '$objeto->Nombre',
                    IdCategoriaProducto = $objeto->IdCategoriaProducto,
                    Imagen = '$objeto->Imagen',
                    Precio = $objeto->Precio,
                    PrecioVenta = $objeto->PrecioVenta,
                    TotalIVA = $objeto->PrecioVenta
                WHERE IdProducto = $objeto->IdProducto;";

        //Obtener ultimo insert
        $vResultado = $this->enlace->executeSQL_DML($vSql);

        // Insertar los nuevos ingredientes en producto_ingrediente
        foreach ($objeto->Ingredientes as $item) {
            $sqlInsert = "INSERT INTO producto_ingrediente (IdProducto, IdIngrediente)
                          VALUES ($objeto->IdProducto, $item->IdIngrediente)";
            $this->enlace->executeSQL_DML($sqlInsert);
        }

        // Consultar el producto completo actualizado
    $sqlProducto = "SELECT * FROM producto WHERE IdProducto = $objeto->IdProducto";
    $producto = $this->enlace->executeSQL($sqlProducto);

    // Consultar los ingredientes actualizados del producto
    $sqlIngredientes = "SELECT pi.IdIngrediente, i.Nombre AS Ingrediente 
                        FROM producto_ingrediente pi
                        INNER JOIN ingrediente i ON pi.IdIngrediente = i.IdIngrediente
                        WHERE pi.IdProducto = $objeto->IdProducto";
    $ingredientes = $this->enlace->executeSQL($sqlIngredientes);

    // Retornar el producto actualizado con sus ingredientes
    return [
        'Producto' => $producto[0], 
        'Ingredientes' => $ingredientes
    ];
} catch (Exception $e) {
    handleException($e);
}
}
}
