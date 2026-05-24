<?php


// Database connection for sql_srv
function estDBConnForcontinentalwhoswho() {
	 $serverName = "SMRSPLS01\SQLEXPRESS"; //serverName\instanceName, portNumber (default is 1433)
	 $connectionInfo = array( "Database"=>"working","UID"=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "competency98!" /* SECURITY: Set DB_PASSWORD environment variable */, "CharacterSet" =>"UTF-8");
	 return $conn = sqlsrv_connect( $serverName, $connectionInfo);
}
function estDBConnForcontinentalwhotwo() {
	 $serverName = "172.16.18.23"; //serverName\instanceName, portNumber (default is 1433)
	 $connectionInfo = array( "Database"=>"Shippalm","UID"=>getenv("DB_USER") ?: "crew" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "crew" /* SECURITY: Set DB_PASSWORD environment variable */, "CharacterSet" =>"UTF-8");
	 return $conn = sqlsrv_connect( $serverName, $connectionInfo);
}

// Call the DB Connection for continentalwhoswho
//estDBConnForcontinentalwhoswho();
//estDBConnForcontinentalwhotwo();

?>