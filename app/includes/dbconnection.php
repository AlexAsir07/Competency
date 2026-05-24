<?php

// Database Connection for continentalwhoswho
/* function estDBConnForcontinentalwhoswho() {
	$dataBaseName = "testproject_db";
	$dbHostName="localhost";
	$dbUserName = "root";
	$dbPassword = "";
	$dbConnectionLink="";
	$dbConnectionLink=mysql_connect($dbHostName,$dbUserName,$dbPassword) or die("Database Connection Error");
	mysql_select_db($dataBaseName) or die("Select Database Error");
} */
// Database connection for sql_srv
function estDBConnForcontinentalwhoswho() {
	 $serverName = "SMRSPLS01\SQLEXPRESS"; //serverName\instanceName, portNumber (default is 1433)
	 $connectionInfo = array( "Database"=>"appraisal","UID"=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "competency98!" /* SECURITY: Set DB_PASSWORD environment variable */, "CharacterSet" =>"UTF-8");
	 return $conn = sqlsrv_connect( $serverName, $connectionInfo);
}
function estDBConnForcontinentalwhosone() {
	 $serverName = "SMRSPLS01\SQLEXPRESS"; //serverName\instanceName, portNumber (default is 1433)
	 $connectionInfo = array( "Database"=>"appraisal","UID"=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "competency98!" /* SECURITY: Set DB_PASSWORD environment variable */, "CharacterSet" =>"UTF-8");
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