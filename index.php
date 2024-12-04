<?php
// Composer autoloader
require_once 'vendor/autoload.php';
/*Encabezada de las solicitudes*/
/*CORS*/
header("Access-Control-Allow-Origin:* ");
header("Access-Control-Allow-Headers:*");
header("Access-Control-Allow-Methods:*");
header('Content-Type: application/json');

/*--- Requerimientos Clases o librerías*/
require_once "controllers/core/Config.php";
require_once "controllers/core/HandleException.php";
require_once "controllers/core/Logger.php";
require_once "controllers/core/MySqlConnect.php";
require_once "controllers/core/Request.php";
require_once "controllers/core/Response.php";


/***--- Agregar todos los modelos*/
require_once "models/IngredienteModel.php";
require_once "models/ProductoModel.php";
require_once "models/CategoriaModel.php";
require_once "models/ComboModel.php";
require_once "models/MenuModel.php";
require_once "models/EstacionModel.php";
require_once "models/ProcesoPreparacionModel.php";
require_once "models/CategoriaMenuModel.php";
require_once "models/FacturaDModel.php";
require_once "models/FacturaEModel.php";
require_once "models/MetodoEntregaModel.php";
require_once "models/UsuarioModel.php";
require_once "models/MetodoPagoModel.php";
require_once "models/TarjetasModel.php";
require_once "models/ContadorModel.php";
require_once "models/EstadofacturaModel.php";
<<<<<<< HEAD
require_once "models/CocinaModel.php";
=======
require_once "models/ReporteModel.php";
>>>>>>> edf70733a0f219a9917e6c5da94ce8bc63484a97

/***--- Agregar todos los controladores*/
require_once "controllers/IngredienteController.php";
require_once "controllers/ProductoController.php";
require_once "controllers/CategoriaController.php";
require_once "controllers/ComboController.php";
require_once "controllers/MenuController.php";
require_once "controllers/EstacionController.php";
require_once "controllers/ProcesoPreparacionController.php";
require_once "controllers/CategoriaMenuController.php";
require_once "controllers/FacturaEController.php";
require_once "controllers/MetodoEntregaController.php";
require_once "controllers/UsuarioController.php";
require_once "controllers/MetodoPagoController.php";
require_once "controllers/TarjetasController.php";
require_once "controllers/ContadorController.php";
<<<<<<< HEAD
require_once "controllers/CocinaController.php";
=======
require_once "controllers/ReporteController.php";
>>>>>>> edf70733a0f219a9917e6c5da94ce8bc63484a97

//Enrutador
require_once "routes/RoutesController.php";
$index = new RoutesController();
$index->index();


