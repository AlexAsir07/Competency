<?php
//
//echo $ip = $_SERVER['REMOTE_ADDR'];
//$mac = shell_exec('arp -a'. escapeshellarg($ip));
//
////Working fine when sample client IP is provided...
////$mac = shell_exec('arp -a 192.168.0.107'); 
//
//$findme = "Physical";
//$pos = strpos($mac, $findme);
//$macp = substr($mac,($pos+42),26);
//
//if(empty($mac))
//{
//    die("No mac address for $ip not found");
//}
//
//// having it
//echo "mac address for $ip: $macp";
//

//ob_start();
//system('ipconfig /all');
//$mycom=ob_get_contents();
//ob_clean();
//$findme = 'physique';
//$pmac = strpos($mycom, $findme);
//$mac=substr($mycom,($pmac+33),17);
//echo $mac;

echo $ip=$_SERVER['REMOTE_ADDR'];
$mac_string = shell_exec("arp -a $ip");
$mac_array = explode(" ",$mac_string);
$mac = $mac_array[3];
echo($ip." - ".$mac);
?>