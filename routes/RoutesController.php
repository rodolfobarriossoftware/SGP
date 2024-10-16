<?php
class RoutesController
{
    public function index()
    {
        // include "routes/routes.php"; // Este comentario indica que aquí podría incluirse un archivo externo de rutas, pero está comentado.

        if (isset($_SERVER['REQUEST_URI']) && !empty($_SERVER['REQUEST_URI'])) {
            // Si existe una solicitud URI, se procede con el manejo de la ruta.

            // Gestión de imágenes
            if (strpos($_SERVER['REQUEST_URI'], '/uploads/') === 0) {
                $filePath = __DIR__ . $_SERVER['REQUEST_URI'];
                
                // Verificar si el archivo existe
                if (file_exists($filePath)) {
                    // Establecer el tipo de contenido según el tipo MIME del archivo y devolver el archivo
                    header('Content-Type: ' . mime_content_type($filePath));
                    readfile($filePath);
                    exit; // Finalizar el script después de devolver la imagen.
                } else {
                    // Si el archivo no se encuentra, se envía un código 404
                    http_response_code(404);
                    echo 'Archivo no encontrado.';
                }
            }
            // Fin Gestión de imágenes

            // Separar la URL en partes utilizando el "/" como delimitador
            $routesArray = explode("/", $_SERVER['REQUEST_URI']);
            // Eliminar elementos vacíos del array
            $routesArray = array_filter($routesArray);

            // Si el array de rutas tiene menos de 2 elementos, se devuelve un error 404
            if (count($routesArray) < 2) {
                $json = array(
                    'status' => 404,
                    'result' => 'Controlador no especificado'
                );
                echo json_encode($json, http_response_code($json["status"]));
                return;
            }

            // Si se ha enviado un método HTTP (GET, POST, etc.)
            if (isset($_SERVER['REQUEST_METHOD'])) {
                // Definir el controlador, acción y parámetros de la URL si están disponibles
                $controller = $routesArray[2] ?? null; // Nombre del controlador
                $action = $routesArray[3] ?? null; // Nombre de la acción
                $param1 = $routesArray[4] ?? null; // Primer parámetro
                $param2 = $routesArray[5] ?? null; // Segundo parámetro

                if ($controller) {
                    try {
                        // Verificar si la clase del controlador existe
                        if (class_exists($controller)) {
                            $response = new $controller(); // Crear una instancia del controlador
                            
                            // Switch para manejar el método HTTP
                            switch ($_SERVER['REQUEST_METHOD']) {
                                case 'GET':
                                    // Si hay parámetros, llama a la acción con esos parámetros
                                    if ($param1 && $param2) {
                                        $response->$action($param1, $param2);
                                    } elseif ($param1 && !isset($action)) {
                                        $response->get($param1); // Si solo hay un parámetro y no hay acción, se asume que es un GET
                                    } elseif ($param1 && isset($action)) {
                                        $response->$action($param1); // Llamar a la acción con un parámetro
                                    } elseif (!isset($action)) {
                                        $response->index(); // Si no hay acción, se llama al index por defecto
                                    } elseif ($action) {
                                        // Verificar si el método existe en el controlador
                                        if (method_exists($controller, $action)) {
                                            $response->$action(); // Ejecutar la acción
                                        } elseif (count($routesArray) == 3) {
                                            $response->get($action); // Llamar a la acción get con el nombre de la acción como parámetro
                                        } else {
                                            // Si no se encuentra la acción, devolver un error 404
                                            $json = array(
                                                'status' => 404,
                                                'result' => 'Acción no encontrada'
                                            );
                                            echo json_encode($json, http_response_code($json["status"]));
                                        }
                                    } else {
                                        $response->index(); // Llamar al index por defecto si no hay acción ni parámetros
                                    }
                                    break;

                                case 'POST':
                                case 'OPTIONS':
                                    // Si hay una acción definida, verificar si existe y ejecutarla
                                    if ($action) {
                                        if (method_exists($controller, $action)) {
                                            $response->$action();
                                        } else {
                                            // Si la acción no existe, devolver un error 404
                                            $json = array(
                                                'status' => 404,
                                                'result' => 'Acción no encontrada'
                                            );
                                            echo json_encode($json, http_response_code($json["status"]));
                                        }
                                    } else {
                                        $response->create(); // Llamar a la acción "create" por defecto para POST
                                    }
                                    break;

                                case 'PUT':
                                case 'PATCH':
                                    // Para PUT o PATCH, si hay un parámetro, se usa para actualizar
                                    if ($param1) {
                                        $response->update($param1);
                                    } elseif ($action) {
                                        if (method_exists($controller, $action)) {
                                            $response->$action();
                                        } else {
                                            $json = array(
                                                'status' => 404,
                                                'result' => 'Acción no encontrada'
                                            );
                                            echo json_encode($json, http_response_code($json["status"]));
                                        }
                                    } else {
                                        $response->update(); // Llamar a la acción update por defecto
                                    }
                                    break;

                                case 'DELETE':
                                    // Para DELETE, se elimina el recurso con el parámetro dado
                                    if ($param1) {
                                        $response->delete($param1);
                                    } elseif ($action) {
                                        if (method_exists($controller, $action)) {
                                            $response->$action();
                                        } else {
                                            $json = array(
                                                'status' => 404,
                                                'result' => 'Acción no encontrada'
                                            );
                                            echo json_encode($json, http_response_code($json["status"]));
                                        }
                                    } else {
                                        $response->delete(); // Llamar a la acción delete por defecto
                                    }
                                    break;

                                default:
                                    // Si el método HTTP no está permitido, devolver un error 405
                                    $json = array(
                                        'status' => 405,
                                        'result' => 'Método HTTP no permitido'
                                    );
                                    echo json_encode($json, http_response_code($json["status"]));
                                    break;
                            }
                        } else {
                            // Si el controlador no existe, devolver un error 404
                            $json = array(
                                'status' => 404,
                                'result' => 'Controlador no encontrado'
                            );
                            echo json_encode($json, http_response_code($json["status"]));
                        }
                    } catch (\Throwable $th) {
                        // Manejar excepciones lanzadas durante la ejecución
                        $json = array(
                            'status' => 404,
                            'result' => $th->getMessage()
                        );
                        echo json_encode($json, http_response_code($json["status"]));
                    }
                } else {
                    // Si no se especifica un controlador, devolver un error 404
                    $json = array(
                        'status' => 404,
                        'result' => 'Controlador o acción no especificados'
                    );
                    echo json_encode($json, http_response_code($json["status"]));
                }
            }
        }
    }
}
