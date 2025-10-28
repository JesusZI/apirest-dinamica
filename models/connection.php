<?php

require_once "get.model.php";

class Connection{

	

	static public function infoDatabase(){

		$infoDB = array(

			"database" => "database-1",
			"user" => "root",
			"pass" => ""

		);

		return $infoDB;

	}

	

	static public function apikey(){

		return "c5LTA6WPbMwHhEabYu77nN9cn4VcMj";

	}

	
	static public function publicAccess(){

		$tables = ["courses","intructors"];

		return $tables;

	}

	

	static public function connect(){


		try{

			$link = new PDO(
				"mysql:host=localhost;dbname=".Connection::infoDatabase()["database"],
				Connection::infoDatabase()["user"], 
				Connection::infoDatabase()["pass"]
			);

			$link->exec("set names utf8");

		}catch(PDOException $e){

			die("Error: ".$e->getMessage());

		}

		return $link;

	}

	

	static public function getColumnsData($table, $columns){

		

		$database = Connection::infoDatabase()["database"];

		

		$validate = Connection::connect()
		->query("SELECT COLUMN_NAME AS item FROM information_schema.columns WHERE table_schema = '$database' AND table_name = '$table'")
		->fetchAll(PDO::FETCH_OBJ);

		

		if(empty($validate)){

			return null;

		}else{

			

			if($columns[0] == "*"){
				
				array_shift($columns);

			}

			

			$sum = 0;
				
			foreach ($validate as $key => $value) {

				$sum += in_array($value->item, $columns);	
				
						
			}



			return $sum == count($columns) ? $validate : null;
			
			
			
		}

	}

	

	static public function jwt($id, $email){

		$time = time();

		$token = array(

			"iat" =>  $time,//Tiempo en que inicia el token
			"exp" => $time + (60*60*24), // Tiempo en que expirará el token (1 día)
			"data" => [

				"id" => $id,
				"email" => $email
			]

		);

		return $token;
	}

	

	static public function tokenValidate($token,$table,$suffix){

		
		$user = GetModel::getDataFilter($table, "token_exp_".$suffix, "token_".$suffix, $token, null,null,null,null);
		
		if(!empty($user)){

				

			$time = time();

			if($time < $user[0]->{"token_exp_".$suffix}){

				return "ok";

			}else{

				return "expired";
			}

		}else{

			return "no-auth";

		}

	}

}