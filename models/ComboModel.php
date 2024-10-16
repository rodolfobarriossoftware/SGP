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
                    JOIN categoriaplatillo cp ON c.IdCategoriaPlatillo = cp.IdCategoriaPlatillo;";
			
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
			$vSql = "SELECT * FROM Combo where IdComboE=$id";
			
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
          $vSQL = "SELECT * FROM Combo where IdComboE=$Id";
           
          //Ejecutar la consulta
          $vResultado = $this->enlace->executeSQL($vSQL);
          if (!empty($vResultado)) {
            $vResultado = $vResultado[0];
            //Categoria
             $categoria = $categoriaM->get($vResultado->IdCategoriaPlatillo);
             $vResultado->IdCategoriaPlatillo = $categoria;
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
    


}
