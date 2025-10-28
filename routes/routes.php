<?php

require_once "models/connection.php";
require_once "controllers/get.controller.php";

/*
 * Normaliza la URI eliminando el prefijo de la carpeta donde está el proyecto.
 * Esto evita problemas cuando se accede como http://localhost/apirest-dinamica/...
 */
$scriptName = dirname($_SERVER['SCRIPT_NAME']); // e.g. /apirest-dinamica
$uri = $_SERVER['REQUEST_URI'];

if($scriptName !== '/' && $scriptName !== '\\'){
	// Quitar el prefijo del script (si existe) del comienzo de la URI
	$uri = preg_replace("#^".preg_quote($scriptName, '#')."#", '', $uri);
}

$routesArray = explode("/", $uri);
$routesArray = array_filter($routesArray);

// Reindexar. Si hay segmentos, añadimos un elemento nulo al principio
// para mantener compatibilidad con el código que usa $routesArray[1].
$routesArray = array_values($routesArray);
if(!empty($routesArray)){
	array_unshift($routesArray, null);
}



if(count($routesArray) == 0){

	$json = array(

		'status' => 404,
		'results' => 'Not Found'

	);

	echo json_encode($json, http_response_code($json["status"]));

	return;

}



if(count($routesArray) == 1 && isset($_SERVER['REQUEST_METHOD'])){

	$table = explode("?", $routesArray[1])[0];

	

	if(!isset(getallheaders()["Authorization"]) || getallheaders()["Authorization"] != Connection::apikey()){

		if(in_array($table, Connection::publicAccess()) == 0){
	
			$json = array(
		
				'status' => 400,
				"results" => "You are not authorized to make this request"
			);

			echo json_encode($json, http_response_code($json["status"]));

			return;

		}else{

			
			$response = new GetController();
			$response -> getData($table, "*",null,null,null,null);

			return;
		}
	
	}

	

	if($_SERVER['REQUEST_METHOD'] == "GET"){

		include "services/get.php";

	}

	

	if($_SERVER['REQUEST_METHOD'] == "POST"){

		include "services/post.php";

	}

	

	if($_SERVER['REQUEST_METHOD'] == "PUT"){

		include "services/put.php";

	}

	

	if($_SERVER['REQUEST_METHOD'] == "DELETE"){

		include "services/delete.php";

	}

}


