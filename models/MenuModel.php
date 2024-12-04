<?php
class MenuModel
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
			$vSql = "SELECT m.Codigo, 
                    DATE_FORMAT(m.FechaInicio, '%d/%m/%Y') AS FechaInicio, 
                    DATE_FORMAT(m.FechaFinal, '%d/%m/%Y') AS FechaFinal, 
                     m.HoraInicio, 
                     m.HoraFinal, 
                    mc.Nombre AS CategoriaNombre
                    FROM menu m
                    JOIN menucategoria mc ON m.IdCategoria = mc.IdCategoria";
			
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
			$vSql = "SELECT * FROM menu where Codigo=$id";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado[0];
		} catch (Exception $e) {
            handleException($e);
        }
    }

    public function getMenu()
{
    try {
        // Consulta SQL para obtener el menú activo en este momento
        $vSql = "SELECT Codigo 
                 FROM menu 
                 WHERE CURDATE() 
                 BETWEEN FechaInicio AND FechaFinal AND ((HoraInicio < HoraFinal AND CURTIME() 
                 BETWEEN HoraInicio AND HoraFinal) 
                 OR (HoraInicio > HoraFinal AND (CURTIME() >= HoraInicio 
                 OR CURTIME() <= HoraFinal)))";
        
        // Ejecutar la consulta
        $vResultado = $this->enlace->ExecuteSQL($vSql);
        
        // Verificar que haya un resultado
        if (!is_array($vResultado) || empty($vResultado)) {
            throw new Exception("No se encontró ningún menú para la hora actual.");
        }

        // Retornar el Código del menú encontrado
        return $vResultado[0]->Codigo; // Asegurarse de que accedes al código correctamente
    } catch (Exception $e) {
        handleException($e);
    }
}

public function getMenuInactivo()
{
    try {
        // Consulta SQL para obtener los menús inactivos
        $vSql = "SELECT 
                    m.Codigo, 
                    mc.Nombre AS CategoriaMenu, 
                    DATE_FORMAT(m.FechaInicio, '%d/%m/%Y') AS FechaInicio,
                    DATE_FORMAT(m.FechaFinal, '%d/%m/%Y') AS FechaFinal,
                    m.HoraInicio, 
                    m.HoraFinal
                 FROM 
                    menu m
                 JOIN 
                    menuCategoria mc ON m.IdCategoria = mc.IdCategoria
                 WHERE 
                    CURDATE() NOT BETWEEN m.FechaInicio AND m.FechaFinal
                    OR (
                        CURDATE() BETWEEN m.FechaInicio AND m.FechaFinal 
                        AND (
                            (m.HoraInicio < m.HoraFinal AND CURTIME() NOT BETWEEN m.HoraInicio AND m.HoraFinal)
                            OR (m.HoraInicio > m.HoraFinal AND (CURTIME() NOT BETWEEN m.HoraInicio AND '23:59:59' 
                            AND CURTIME() NOT BETWEEN '00:00:00' AND m.HoraFinal))
                        )
                    )
                 ORDER BY 
                    m.Codigo DESC";

        // Ejecutar la consulta
        $vResultado = $this->enlace->ExecuteSQL($vSql);

        // Verificar que el resultado sea un array o iterable
        if (!is_array($vResultado) || empty($vResultado)) {
            throw new Exception("No se encontraron menús inactivos.");
        }

        // Retornar el resultado
        return $vResultado;

    } catch (Exception $e) {
        handleException($e);
    }
}



public function getMenuProductos()
{
    try {
        // Obtener el Código del menú actual
        $Codigo = $this->getMenu();

        // Consulta SQL para obtener los detalles del menú
        $vSQL = "SELECT m.Codigo, m.FechaInicio, m.FechaFinal, m.HoraInicio, m.HoraFinal, c.Nombre AS Categoria
                 FROM menu m
                 JOIN menucategoria c ON m.IdCategoria = c.IdCategoria
                 WHERE m.Codigo = '$Codigo'"; // Usa comillas simples para el Código de tipo VARCHAR
        
        // Ejecutar la consulta
        $menu = $this->enlace->executeSQL($vSQL);
        
        // Verificar que el resultado sea un array o iterable
        if (!is_array($menu) || empty($menu)) {
            throw new Exception("No se encontró ningún menú con el código proporcionado.");
        }
        
        // Inicializar el arreglo de productos
        $menu = $menu[0]; // Obtener el primer registro
        $menu->Productos = [];

        // Obtener los productos asociados al menú
        $productoM = new ProductoModel();
        $vSQLProductos = "SELECT * 
                          FROM menu_producto 
                          WHERE Codigo = '$Codigo'"; // Comillas simples para el Código
        
        $productosMenu = $this->enlace->executeSQL($vSQLProductos);

        // Verificar que productosMenu sea iterable
        if (!is_array($productosMenu) || empty($productosMenu)) {
            throw new Exception("No se encontraron productos asociados al menú.");
        }

        // Recorrer los productos del menú
        foreach ($productosMenu as $productoMenu) {
            // Obtener los detalles del producto (platillo) junto con sus ingredientes y estaciones
            $producto = $productoM->getProducto($productoMenu->id_producto);

            // Agregar el producto con todos sus detalles al menú
            $menu->Productos[] = $producto;
        }

        // Retornar el resultado como objeto o array
        return $menu;

    } catch (Exception $e) {
        handleException($e);
    }
}

public function getMenuCombos()
{
    try {
        // Obtener el Código del menú actual
        $Codigo = $this->getMenu();

        $vSQL = "SELECT m.Codigo, m.FechaInicio, m.FechaFinal, m.HoraInicio, m.HoraFinal, c.Nombre AS Categoria
                 FROM menu m
                 JOIN menucategoria c ON m.IdCategoria = c.IdCategoria
                 WHERE m.Codigo = '$Codigo'"; // Usa comillas simples para el Código de tipo VARCHAR
        
        $menu = $this->enlace->executeSQL($vSQL);
        
        // Verificar que el resultado sea un array o iterable
        if (!is_array($menu) || empty($menu)) {
            throw new Exception("No se encontró ningún menú con el código proporcionado.");
        }
        
        // Inicializar el arreglo de productos
        $menu = $menu[0]; // Obtener el primer registro
        $menu->Combos = [];

        // Obtener los productos asociados al menú
        $comboM = new ComboModel();
        $vSQLcombo ="SELECT * 
                     FROM menu_combo 
                     WHERE Codigo = '$Codigo'"; // Comillas simples para el Código
        
        $combosMenu = $this->enlace->executeSQL($vSQLcombo);

        // Verificar que combosMenu sea iterable
        if (!is_array($combosMenu) || empty($combosMenu)) {
            throw new Exception("No se encontraron productos asociados al menú.");
        }

        // Recorrer los productos del menú
        foreach ($combosMenu as $comboMenu) {
            // Obtener los detalles del combo (platillo) junto con sus productos
            $combo = $comboM->getCombo($comboMenu->id_Combo);

            // Agregar el producto con todos sus detalles al menú
            $menu->Combos[] = $combo;
        }

        // Retornar el resultado como objeto o array
        return $menu;

    } catch (Exception $e) {
        handleException($e);
    }
}

public function getMenuCompleto()
{
    
    try {
        // Obtener el Código del menú actual
        $Codigo = $this->getMenu();

        $vSQL = "SELECT m.Codigo,
                 DATE_FORMAT(m.FechaInicio, '%d/%m/%Y') AS FechaInicio,
                 DATE_FORMAT(m.FechaFinal, '%d/%m/%Y') AS FechaFin,
                 m.IdCategoria,
                 c.Nombre AS CategoriaMenu
                FROM menu m
                JOIN menucategoria c ON m.IdCategoria = c.IdCategoria
                WHERE m.Codigo = '$Codigo';";
        
        $menu = $this->enlace->executeSQL($vSQL);
        
        // Verificar que el resultado sea un array o iterable
        if (!is_array($menu) || empty($menu)) {
            throw new Exception("No se encontró ningún menú con el código proporcionado.");
        }

        // Inicializar el arreglo de productos y combos
        $menu = $menu[0]; // Obtener el primer registro
        $menu->Categoria = [];

        // Obtener los productos asociados al menú
        $productoM = new ProductoModel();
        $vSQLProductos = "SELECT p.*, c.Nombre AS Categoria
                            FROM menu_producto mp
                            JOIN producto p ON mp.IdProducto = p.IdProducto
                            JOIN categoriaproducto c ON p.IdCategoriaProducto = c.IdCategoriaProducto
                          WHERE mp.Codigo = '$Codigo'";
        
        $productosMenu = $this->enlace->executeSQL($vSQLProductos);

        // Verificar que productosMenu sea iterable
        if (is_array($productosMenu) && !empty($productosMenu)) {
            foreach ($productosMenu as $producto) {
                $categoria = $producto->Categoria;

                // Si la categoria aún no existe en el arreglo, inicializarla
                if(!isset($munu->Categoria[$categoria])){
                    $menu->Categoria[$categoria] = [
                        'Productos' => [],
                        'Combos' =>[]
                    ];
                }
                // Agregar el producto a su categoría correspondiente
                $menu->Categoria[$categoria]['Productos'][] = $producto;
            }
        }

        // Obtener los combos asociados al menú
        $comboM = new ComboModel();
        $vSQLcombo ="SELECT c.*, cat.Nombre AS Categoria
                     FROM menu_combo mc
                     JOIN combo c ON mc.IdCombo = c.IdCombo
                     JOIN categoriaproducto cat ON c.IdCategoriaProducto = cat.IdCategoriaProducto
                     WHERE mc.Codigo = '$Codigo'"; // Comillas simples para el Código
        
        $combosMenu = $this->enlace->executeSQL($vSQLcombo);

        // Verificar que combosMenu sea iterable y agrupar por categoria
        if (is_array($combosMenu) && !empty($combosMenu)) {
            foreach ($combosMenu as $combo) {
                $categoria = $combo->Categoria;

                if (!isset($menu->Categoria[$categoria])) {
                    $menu->Categorias[$categoria] = [
                        'Productos' => [],
                        'Combos' =>[]
                    ];
                }
                // Agregar el combo a su categoria correspondiente
                $menu->Categoria[$categoria]['Combos'][] = $combo; 
            }
        }

        // Retornar el resultado como objeto o array
        return $menu;

    } catch (Exception $e) {
        handleException($e);
    }
}  


    //Mantenimiento Menu
    public function Guardar($objeto)
{
    try {
        // Insertar en la tabla `menu`
        $sql = "INSERT INTO menu (Codigo, FechaInicio, FechaFinal, HoraInicio, HoraFinal, IdCategoria)
                VALUES ('$objeto->Codigo', '$objeto->FechaInicio', '$objeto->FechaFinal', 
                        '$objeto->HoraInicio', '$objeto->HoraFinal', $objeto->IdCategoria)";
        
        $this->enlace->executeSQL_DML($sql);

        // Insertar en la tabla `menu_producto`
        foreach ($objeto->Productos as $producto) {
            $sql = "INSERT INTO menu_producto (Codigo, IdProducto)
                    VALUES ('$objeto->Codigo', $producto->IdProducto)";
            $this->enlace->executeSQL_DML($sql);
        }

        // Insertar en la tabla `menu_combo`
        foreach ($objeto->Combos as $combo) {
            $sql = "INSERT INTO menu_combo (Codigo, IdCombo)
                    VALUES ('$objeto->Codigo', $combo->IdCombo)";
            $this->enlace->executeSQL_DML($sql);
        }

        // Retornar el código del menú para confirmar
        return $objeto->Codigo;
    } catch (Exception $e) {
        handleException($e);
    }
}

 // Mantenimientos

 public function DetalleMenu($objeto) {
    try {

        $SqlMenu = "SELECT 
                            m.Nombre AS Menu
                        FROM 
                            menu m
                        WHERE 
                            m.Codigo = '$objeto->Codigo'";

        $SqlProductos = "SELECT 
                            p.Nombre AS Producto
                        FROM 
                            menu_producto mp
                        JOIN 
                            producto p ON mp.IdProducto = p.IdProducto
                        WHERE 
                            mp.Codigo = '$objeto->Codigo'";

        $SqlCombos = "SELECT 
                            c.Nombre AS Combo
                        FROM 
                            menu_combo mc
                        JOIN 
                            combo c ON mc.IdCombo = c.IdCombo
                        WHERE 
                            mc.Codigo = '$objeto->Codigo'";

        $Menu = $this->enlace->ExecuteSQL($SqlMenu) ?: [];

        $Combos = $this->enlace->ExecuteSQL($SqlCombos) ?: [];

        $Productos = $this->enlace->ExecuteSQL($SqlProductos) ?: [];

        $Resultado[0] = $Menu;
        $Resultado[1] = $Combos;
        $Resultado[2] = $Productos;
        
        return $Resultado;

    } catch (Exception $e) {
        handleException($e);
    }
}



//Menu seleccionado
public function getMenuSeleccionado($Codigo)
{
    try {
        $vSQL = "SELECT m.Codigo,
                 m.FechaInicio,
                 m.FechaFinal,
                 m.HoraInicio,
                 m.HoraFinal,
                 m.IdCategoria,
                 c.Nombre AS CategoriaMenu
                FROM menu m
                JOIN menucategoria c ON m.IdCategoria = c.IdCategoria
                WHERE m.Codigo = '$Codigo';";
        
        $menu = $this->enlace->executeSQL($vSQL);
        
        if (!is_array($menu) || empty($menu)) {
            throw new Exception("No se encontró ningún menú con el código proporcionado.");
        }

        $menu = $menu[0]; // Obtener el primer registro

        // Inicializar los arreglos de productos y combos
        $menu->Productos = [];
        $menu->Combos = [];

        // Obtener los productos asociados al menú
        $vSQLProductos = "SELECT p.*
                          FROM menu_producto mp
                          JOIN producto p ON mp.IdProducto = p.IdProducto
                          WHERE mp.Codigo = '$Codigo'";
        
        $productosMenu = $this->enlace->executeSQL($vSQLProductos);

        if (is_array($productosMenu) && !empty($productosMenu)) {
            $menu->Productos = $productosMenu; // Asignar directamente los productos
        }

        // Obtener los combos asociados al menú
        $vSQLCombo = "SELECT c.*
                      FROM menu_combo mc
                      JOIN combo c ON mc.IdCombo = c.IdCombo
                      WHERE mc.Codigo = '$Codigo'";
        
        $combosMenu = $this->enlace->executeSQL($vSQLCombo);

        if (is_array($combosMenu) && !empty($combosMenu)) {
            $menu->Combos = $combosMenu; // Asignar directamente los combos
        }

        return $menu;

    } catch (Exception $e) {
        handleException($e);
    }
}


public function ActualizarEnlace($objeto)
{
    try {
        // Eliminar los registros
        $sqlDelete = "DELETE FROM menu_combo WHERE Codigo = '$objeto->Codigo' ";
        $this->enlace->executeSQL_DML($sqlDelete);

        $sqlDelete = "DELETE FROM menu_producto WHERE Codigo = '$objeto->Codigo' ";
        $this->enlace->executeSQL_DML($sqlDelete);

        // Actualizar el producto
        $vSql = "UPDATE menu
                SET 
                    FechaInicio = '$objeto->FechaInicio',
                    FechaFinal = '$objeto->FechaFinal',
                    HoraInicio = '$objeto->HoraInicio',
                    HoraFinal = '$objeto->HoraFinal',
                    IdCategoria = $objeto->IdCategoria
                WHERE Codigo  =  '$objeto->Codigo';";

        //Obtener ultimo insert
        $vResultado = $this->enlace->executeSQL_DML($vSql);

        // Insertar los nuevos Productos en menu_producto
        foreach ($objeto->Productos as $item) {
            $sqlInsert = "INSERT INTO menu_producto (Codigo, IdProducto)
                        VALUES ( '$objeto->Codigo', $item->IdProducto)";
            $this->enlace->executeSQL_DML($sqlInsert);
        }

        // Insertar los nuevos Combos en menu_combo
        foreach ($objeto->Combos as $item) {
            $sqlInsert = "INSERT INTO menu_combo (Codigo, IdCombo)
                            VALUES ('$objeto->Codigo', $item->IdCombo)";
            $this->enlace->executeSQL_DML($sqlInsert);
        }

        // Consultar el menu completo actualizado
    $sqlMenu = "SELECT * FROM menu WHERE Codigo = '$objeto->Codigo'";
    $menu = $this->enlace->executeSQL($sqlMenu);

    // Consultar los productos actualizados del menu
    $sqlProductos = "SELECT mp.IdProducto, p.Nombre AS Producto 
                        FROM menu_producto mp
                        INNER JOIN producto p ON mp.IdProducto = p.IdProducto
                        WHERE mp.Codigo = '$objeto->Codigo'";
    $productos = $this->enlace->executeSQL($sqlProductos);

    // Consultar los combos actualizados del menu
    $sqlCombos = "SELECT mc.IdCombo, c.Nombre AS Combo 
        FROM menu_combo mc
        INNER JOIN combo c ON mc.IdCombo = c.IdCombo
        WHERE mc.Codigo =  '$objeto->Codigo'";
    $combos = $this->enlace->executeSQL($sqlCombos);

    // Retornar el producto actualizado con sus ingredientes
    return [
        'Menu' => $menu[0], 
        'Productos' => $productos,
        'Combos' => $combos
    ];
} catch (Exception $e) {
    handleException($e);
}
}

}
