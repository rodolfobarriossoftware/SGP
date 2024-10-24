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
    
}
