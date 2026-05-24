<?php 

// Include the Data Base Connection and common settings File
include "include.php";

// Include the Data Base Connection File
include "dbconnection.php";

// Include the Data Base table names  File
include_once "dbNames.php";

date_default_timezone_set("Asia/Kolkata"); 

   // Get Original File Name
$urlString = $_SERVER['QUERY_STRING'];

	ini_set('memory_limit', '40M');
	ini_get('error_reporting');
	ini_set('error_reporting', E_ALL ^ E_NOTICE);
	ini_set('session.bug_compat_42',1);
	ini_set('session.bug_compat_warm',0);
	ini_set("display_errors", 1);
	
	// Change Data format like "Mon Oct 18 2010 23:34:54"
 function changeDateFormatNew($dbDate) 
	{
		list($year, $month, $day, $hour, $min, $sec) = @split('[-: ]', $dbDate);
		$formatedDate=date("D M j Y G:i:s", mktime($hour, $min, $sec, $month, $day, $year));   
		return $formatedDate;
	}
	
	// Change Data format like "Mon Oct 18 2010 23:34"
 function changeDateFormat2($dbDate) 
	{
		list($year, $month, $day, $hour, $min, $sec) = @split('[-: ]', $dbDate);
		$formatedDate=date("D M j Y G:i:s", mktime($hour, $min, $sec, $month, $day, $year));   
		return $formatedDate;
	}
	
	// Change Data format like "Mon Oct 18 2010 23:34"
 function changeDateFormat3($dbDate) 
	{
		list($year, $month, $day, $hour, $min, $sec) = @split('[-: ]', $dbDate);
		$formatedDate=date("D M j Y", mktime($hour, $min, $sec, $month, $day, $year));   
		return $formatedDate;
	}	
/* -----------   Database Related Functions ---------------------- */

	// Getting the data from database
	function showDBData($conn,$selQuery){
		error_reporting(E_ERROR | E_PARSE);
	 $dataArray[] = array();
		$selQueryRes = sqlsrv_query($conn,$selQuery) or die("Select Query Error -> ".sqlsrv_errors());
		
		$iCount = 0;
				
			while($selQueryRec = sqlsrv_fetch_array($selQueryRes,SQLSRV_FETCH_ASSOC))
				 $dataArray[$iCount++] = $selQueryRec;						// Database datas are move to simple array format
			return $dataArray;
		
	}
	
	// Delete the DB Records
	function deleteDBData($conn,$delQuery){
		$delQueryRes = sqlsrv_query($conn,$delQuery) or die("Delete Query Error -> ".sqlsrv_errors());
		return sqlsrv_affected_rows();
	}

	// Update the DB Records
	function updateDBData($conn,$updateQuery){
		$updateQueryRes = sqlsrv_query($conn,$updateQuery) or die("Update Query Error -> ".sqlsrv_errors());
		return "true";
	}

	// Inserting Records into DB
	function insertDBData($conn,$insertQuery){
		$insertQueryRes = sqlsrv_query($conn,$insertQuery) or die("Insert Query Error -> ".sqlsrv_errors());
		return sqlsrv_insert_id();
	}

	// Get num of records
	function numDBRecords($conn,$noOfRecQuery) {
		$numOfRec=0;
		$noOfRecQueryRes = sqlsrv_query($conn,$noOfRecQuery) or die("Num of Record Query Error -> ".sqlsrv_errors());
		$numOfRec = count($noOfRecQueryRes);
		return $numOfRec;
	}

?>