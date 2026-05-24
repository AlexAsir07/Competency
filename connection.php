<?php

 $serverName = "SYS565\SQLEXPRESS"; //serverName\instanceName, portNumber (default is 1433)
 $connectionInfo = array( "Database"=>"cmwork","UID"=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "password12*" /* SECURITY: Set DB_PASSWORD environment variable */);
 $conn = sqlsrv_connect( $serverName, $connectionInfo);

if($conn) {
	echo "conn";
}else{
	echo "not";
}

?>