<?php

$name="Rahul Cheriyamangad Puthiyapurayil";
echo $us=substr((strtolower(preg_replace('/\s+/', '', $name))),0,6)."</br>";

echo $altname=(preg_replace('/\s+/', '', $name))."</br>";
echo substr($altname,0,6);

?>