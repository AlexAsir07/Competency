<?php
include "includes/common.php";
include "includes/enc.php";
error_reporting(E_ERROR | E_PARSE);

function enc($eval){

	$converter = new Encryption;
	$encoded = $converter->encode($eval);
	
	return $encoded;

}

echo enc("vijay");
?>