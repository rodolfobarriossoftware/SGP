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
        $vResultado=null;
        try {
            $facturaDM=new FacturaDModel();
            $entregaM=new MetodoEntregaModel();
            $usuarioM=new UsuarioModel();
            //Consulta sql
			$vSql = "SELECT * FROM facturaEncabezado where IdFacturaE=$id";           
			
            //Ejecutar la consulta
			$vResultado = $this->enlace->ExecuteSQL ( $vSql);
            if (!empty($vResultado)) {
                $vResultado=$vResultado[0];
                //Metodo de Entrega
                $vResultado->entrega=$entregaM->get($vResultado->IdCategoriaEntrega);
                //Usuario
                $vResultado->usuario=$usuarioM->get($vResultado->IdUsuario);
                //Lista de productos-combos
                $vResultado->facturaD=$facturaDM->getFacturaD($id);
            }
			// Retornar el objeto
			return $vResultado;
		} catch ( Exception $e ) {
			die ( $e->getMessage () );
		}
    }
    
	public function create($objeto) {
        try {
            $fechaReact = $objeto->Fecha;
            // Crear un objeto DateTime a partir de la cadena de fecha
            // Convertir la fecha al formato deseado para la base de datos
            $fechaBD = date('Y-m-d', strtotime($fechaReact));
            
            //Consulta sql
            
			$vSql = "INSERT INTO db_sgp.facturaEncabezado
                (IdCategoriaEntrega,
                IdUsuario,
                Fecha,
                PrecioVenta)
                VALUES
                ('$objeto->shop_id',
                '$objeto->IdUsuario',
                '$fechaBD',
                '$objeto->total');";
			
            //Ejecutar la consulta
			$idRental = $this->enlace->executeSQL_DML_last( $vSql);
            //Insertar peliculas
            foreach ($objeto->movies as $item) {
                $sql="INSERT INTO db_sgp.facturaDetalle
                    (rental_id,
                    movie_id,
                    price,
                    days,
                    subtotal)
                    VALUES
                    ($idRental,
                    $item->id,
                    $item->price,
                    $item->days,
                    $item->subtotal);";
                $vResultadoM= $this->enlace->executeSQL_DML($sql);
            }
			// Retornar el objeto creado
            return $this->get($idRental);
		} catch ( Exception $e ) {
			die ( $e->getMessage () );
		}
    }
}