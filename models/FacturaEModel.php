<?php
class FacturaEModel{
    public $enlace;
    public function __construct() {
        
        $this->enlace=new MySqlConnect();
       
    }
    public function all(){
        try {
            //Consulta sql
			$vSql = "SELECT * FROM facturaEncabezado order by Fecha desc;";
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
            if(!empty($vResultado) && is_array($vResultado)){
                for ($i=0; $i <= count($vResultado)-1; $i++) { 
                    $vResultado[$i]=$this->get($vResultado[$i]->id);
                }
                
            }
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
			die ( $e->getMessage () );
		}
    }

    public function get($id){
        try {

            $facturaDM = new FacturaDModel();
            $entregaM  = new MetodoEntregaModel();
            $usuarioM  = new UsuarioModel();
            //Consulta sql
			$vSql = "SELECT * FROM facturaEncabezado where IdFacturaE=$id";           
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ($vSql);
            if (!empty($vResultado)) {
                $vResultado=$vResultado[0];
                //Metodo de Entrega
                $vResultado->entrega=$entregaM->get($vResultado->IdCategoriaEntrega);
                //Usuario
                $vResultado->usuario=$usuarioM->get($vResultado->IdUsuario);
                //Lista de productos o combos
                $vResultado->facturaD=$facturaDM->getFacturaD($id);
            }
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
			die ( $e->getMessage () );
		}
    }
    
	public function crear($objeto) {
        try {
            $fechaReact = $objeto->Fecha;
            // Crear un objeto DateTime a partir de la cadena de fecha
            // Convertir la fecha al formato deseado para la base de datos
            $fechaBD = date('Y-m-d', strtotime($fechaReact));
            
            //Consulta sql
            
            //Para probar esto primero tengo que crear un usuario
            //Ya hay categorias de entrega
            //Tengo que fijarme si hay metodo de pago
            //Tengo que ver si hay estados
			$vSql = "INSERT INTO db_sgp.facturaEncabezado
                (Fecha,
                IdUsuario, 
                IdCategoriaEntrega,
                IdMetodoPago,
                PrecioVenta,
                IdEstado)
                VALUES
                ('$fechaBD',
                '$objeto->IdUsuario',
                '$objeto->IdCategoriaEntrega',
                '$objeto->IdMetodoPago',
                '$objeto->PrecioVenta',
                '$objeto->IdEstado');";
			
            //Ejecutar la consulta
			$IdFacturaE = $this->enlace->executeSQL_DML_last( $vSql);
            //Insertar peliculas
            foreach ($objeto->movies as $item) {
                $sql="INSERT INTO db_sgp.facturaDetalle
                    (IdFacturaE,
                    IdProducto,
                    Precio,
                    TotalIVA)
                    VALUES
                    ($IdFacturaE,
                    $item->IdProducto,
                    $item->Precio,
                    $item->TotalIVA);";
                $vResultadoM= $this->enlace->executeSQL_DML($sql);
            }
			// Retornar el objeto creado
            return $this->get($IdFacturaE);
		} catch ( Exception $e ) {
			die ( $e->getMessage () );
		}
    }
}