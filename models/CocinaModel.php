<?php
class CocinaModel{
    public $enlace;
    private $pusher;
    public function __construct() {

        $this->pusher = require 'send-event.php';
        $this->enlace=new MySqlConnect();
       
    }
    public function all(){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM cocina;";
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
           
				
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
            handleException($e);
		}
    }

    public function get($IdCocina){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM cocina WHERE IdCocina = $IdCocina;";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
            handleException($e);
		}
    }

    public function TodosPedidos() {
        try {
            $Usuario = new UsuarioModel();
            $Estacion = new EstacionModel();
            $Producto = new ProductoModel(); // Asegúrate de tener este modelo implementado
    
            // Consulta SQL para obtener todos los pedidos en la tabla 'cocina'
            $Sql = "SELECT 
                        c.IdCocina, 
                        c.IdFacturaD, 
                        c.IdEstacion, 
                        c.IdProducto, 
                        c.Cantidad, 
                        e.Nombre AS NombreEstacion, 
                        p.Nombre AS NombreProducto, 
                        fe.IdUsuario, 
                        DATE_FORMAT(fe.Fecha, '%d/%m/%Y') AS FechaFactura
                    FROM cocina c
                    LEFT JOIN estacion e ON c.IdEstacion = e.IdEstacion
                    LEFT JOIN producto p ON c.IdProducto = p.IdProducto
                    LEFT JOIN facturadetalle fd ON c.IdFacturaD = fd.IdFacturaD
                    LEFT JOIN facturaencabezado fe ON fd.IdFacturaE = fe.IdFacturaE
                    WHERE fe.IdEstado IS NULL OR fe.IdEstado != 5
                    ORDER BY c.IdCocina DESC";
    
            $vResultado = $this->enlace->executeSQL($Sql);
    
            if (is_array($vResultado) || $vResultado instanceof Traversable) {
                foreach ($vResultado as &$pedido) {
                    // Validar datos antes de intentar obtener detalles
                    $pedido->Cliente = !empty($pedido->IdUsuario) ? $Usuario->get($pedido->IdUsuario) : null;
                    $pedido->Estacion = !empty($pedido->IdEstacion) ? $Estacion->get($pedido->IdEstacion) : null;
                    $pedido->Producto = !empty($pedido->IdProducto) ? $Producto->get($pedido->IdProducto) : null;
                }
            } else {
                throw new Exception("El resultado no es iterable.");
            }
    
            return $vResultado;
    
        } catch (Exception $e) {
            handleException($e);
        }
    }
    

    public function MostrarPedido($IdUsuario) {
        try {
            $Usuario = new UsuarioModel();
            $Estacion = new EstacionModel();
            $Producto = new ProductoModel(); // Supongamos que existe un modelo para manejar los productos
    
            // Consulta SQL para obtener los pedidos relacionados con un usuario
            $Sql = "SELECT 
                        c.IdCocina, 
                        c.IdFacturaD, 
                        c.IdEstacion, 
                        c.IdProducto, 
                        c.Cantidad,
                        e.Nombre AS NombreEstacion, 
                        p.Nombre AS NombreProducto
                    FROM cocina c
                    JOIN estacion e ON c.IdEstacion = e.IdEstacion
                    JOIN producto p ON c.IdProducto = p.IdProducto
                    WHERE c.IdFacturaD IN (
                        SELECT IdFacturaD 
                        FROM facturadetalle fd
                        JOIN facturaencabezado fe ON fd.IdFacturaE = fe.IdFacturaE
                        WHERE fe.IdUsuario = $IdUsuario
                    )
                    ORDER BY c.IdCocina DESC";
    
            $vResultado = $this->enlace->executeSQL($Sql);
    
            if (!empty($vResultado)) {
                // Agregar detalles adicionales si es necesario
                foreach ($vResultado as &$pedido) {
                    // Obtener detalles del usuario
                    $cliente = $Usuario->get($IdUsuario);
                    $pedido->Cliente = $cliente;
    
                    // Obtener detalles de la estación
                    $estacion = $Estacion->get($pedido->IdEstacion);
                    $pedido->Estacion = $estacion;
                }
            }
    
            return $vResultado;
    
        } catch (Exception $e) {
            handleException($e);
        }
    }

    public function getFacturaProductos($IdFacturaD) {
        try {
            // Consulta SQL para obtener los productos de la cocina
            $vSql = "SELECT 
                        fd.IdProducto, 
                        fd.IdCombo, 
                        fd.Cantidad 
             /**        p.Nombre AS NombreProducto */ 
         FROM 
                    facturaDetalle fd
      /**    LEFT JOIN 
                producto p ON fd.IdProducto = p.IdProducto*/
         WHERE 
                fd.IdFacturaD = $IdFacturaD;";
            
            // Ejecutar la consulta
            $vResultado = $this->enlace->ExecuteSQL($vSql);

            $vResultado = json_decode(json_encode($vResultado), true);
    
            $productosFinales = [];
    
            foreach ($vResultado as $producto) {
                if (!empty($producto['IdCombo'])) {
                    $productosCombo = $this->getProductosCombo($producto['IdCombo']);
                    foreach ($productosCombo as $comboProducto) {
                        $productosFinales[] = [
                            'IdProducto' => $comboProducto['IdProducto'],
                            'Cantidad' => ($comboProducto['Cantidad'] ?? 1) * $producto['Cantidad'] // Validar cantidad y multiplicar
                        ];
                    }
                } else {
                    $productosFinales[] = [
                        'IdProducto' => $producto['IdProducto'],
                        'Cantidad' => $producto['Cantidad']
                    ];
                }
            }
    
            // Retornar todos los productos (incluyendo productos individuales y productos dentro de combos)
            return $productosFinales;
        } catch (Exception $e) {
            handleException($e);
        }
    }
    
    public function getProductosCombo($IdCombo) {
        try {
            // Consulta SQL para obtener los productos del combo
            $SqlProductos = "SELECT 
                            pc.IdProducto
                        FROM 
                            producto_combo pc
                        WHERE 
                            pc.IdCombo = $IdCombo";
    
            $Productos = $this->enlace->ExecuteSQL($SqlProductos);
            return json_decode(json_encode($Productos), true);

        } catch (Exception $e) {
            handleException($e);
        }
    }

   

    public function CrearCocina($objeto) {
        try {
            // Obtener todos los productos (individuales y de combos) de la factura
            $productos = $this->getFacturaProductos($objeto->IdFacturaD);
    
            foreach ($productos as $producto) {
                $estacionModel = new EstacionModel(); 
                $estaciones = $estacionModel->getEstacion($producto['IdProducto']);

                $estaciones = json_decode(json_encode($estaciones), true);

                // Manejar acceso seguro
            if (!empty($estaciones) && isset($estaciones[0]['IdEstacion'])) {
                $idEstacionInicial = $estaciones[0]['IdEstacion'];
            } else {
                $idEstacionInicial = 1;
            }

                $sql = "INSERT INTO db_sgp.cocina
                            (IdFacturaD, IdEstacion, IdProducto, Cantidad)
                        VALUES
                            ({$objeto->IdFacturaD}, {$idEstacionInicial}, {$producto['IdProducto']}, {$producto['Cantidad']});";
    
                $this->enlace->executeSQL_DML_last($sql);
            }
    
            if ($this->pusher) {
                $this->pusher->trigger('canal-cocinas', 'evento-nueva-cocina', [
                    'message' => 'cocina',
                    'cocina' => [
                        'IdFacturaD' => $objeto->IdFacturaD,
                        'IdEstacion' => $objeto->IdEstacion
                    ]
                ]);
            } else {
                throw new Exception('La instancia de Pusher no está inicializada');
            }
    
            return "Agregado con éxito";
    
        } catch (Exception $e) {
            // En caso de error, deshacer la transacción
            $this->enlace->executeSQL("ROLLBACK;");
            handleException($e);
        }
    }

    public function ActualizarEstacionCocina($objeto)
    {
        try {
            $estacionActual = $objeto->IdEstacion;
            switch ($estacionActual) {
                case 1:
                case 2:
                case 3:
                case 4:
                    $nuevaEstacion = $estacionActual + 1;
    
                    // Actualizar el estado en la base de datos
                    $Sql = "UPDATE cocina 
                            SET IdEstacion = $nuevaEstacion 
                            WHERE IdCocina = $objeto->IdCocina";

                    $Resultado = $this->enlace->executeSQL_DML($Sql);

                    if ($this->pusher) {
                        $this->pusher->trigger('canal-cocinas', 'evento-nueva-cocina', [
                            'message' => 'cocina',
                            'cocina' => [
                                'IdCocina' => $objeto->IdCocina,
                                'IdEstacion' => $nuevaEstacion
                            ]
                        ]);
                    } else {
                        throw new Exception('La instancia de Pusher no está inicializada');
                    }                   
                    return $Resultado;
                default:
                    return false;
            }
        } catch (Exception $e) {
            handleException($e);
        }
    }


}