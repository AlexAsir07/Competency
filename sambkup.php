<?php
header('content-type: text/plain;charset=UTF-8');




//one
$query = "
DECLARE @BackupFolderPath VARCHAR(250) =  'C:\sqlserverbackup\' 
 DECLARE @foldername varchar(50) = REPLACE(CONVERT(varchar(50), GETDATE(), 100), ':', '')

DECLARE @foldercmd VARCHAR(500) = '' + @BackupFolderPath + '' + @foldername 
  EXEC master.dbo.xp_create_subdir @foldercmd 
  
  DECLARE @BackupFilePath VARCHAR(500) = @foldercmd + '\' +'competency.bak'
  



BACKUP DATABASE working TO DISK = @BackupFilePath 
WITH NOFORMAT, NOINIT, NAME = N'working  Database Backup Test', 
SKIP, NOREWIND, NOUNLOAD


";

$conn = sqlsrv_connect('SMRSPLS01\SQLEXPRESS',array('UID'=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "competency98!" /* SECURITY: Set DB_PASSWORD environment variable */,'Database'=>'working','CharacterSet'=>'UTF-8'));

if ( !$conn )
{
	print_r(sqlsrv_errors());
	exit;
}

sqlsrv_configure("WarningsReturnAsErrors", 0);
if ( ($stmt = sqlsrv_query($conn, $query)) )
{
	do 
	{
		print_r(sqlsrv_errors());
		echo " * ---End of result --- *\r\n";
	} while ( sqlsrv_next_result($stmt) ) ;
	sqlsrv_free_stmt($stmt);
}
sqlsrv_configure("WarningsReturnAsErrors", 1);
sqlsrv_close($conn);

//two
$query = "
DECLARE @BackupFolderPath VARCHAR(250) =  'C:\sqlserverbackup\' 
 DECLARE @foldername varchar(50) = REPLACE(CONVERT(varchar(50), GETDATE(), 100), ':', '')

DECLARE @foldercmd VARCHAR(500) = '' + @BackupFolderPath + '' + @foldername 
  EXEC master.dbo.xp_create_subdir @foldercmd 
  
  
        
  DECLARE @BackupFilePath1 VARCHAR(500) = @foldercmd + '\' +'manning.bak'  
    


BACKUP DATABASE manning TO DISK = @BackupFilePath1 
WITH NOFORMAT, NOINIT, NAME = N'manning Database Backup Test', 
SKIP, NOREWIND, NOUNLOAD


";

$conn = sqlsrv_connect('SMRSPLS01\SQLEXPRESS',array('UID'=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "competency98!" /* SECURITY: Set DB_PASSWORD environment variable */,'Database'=>'manning','CharacterSet'=>'UTF-8'));

if ( !$conn )
{
	print_r(sqlsrv_errors());
	exit;
}

sqlsrv_configure("WarningsReturnAsErrors", 0);
if ( ($stmt = sqlsrv_query($conn, $query)) )
{
	do 
	{
		print_r(sqlsrv_errors());
		echo " * ---End of result --- *\r\n";
	} while ( sqlsrv_next_result($stmt) ) ;
	sqlsrv_free_stmt($stmt);
}
sqlsrv_configure("WarningsReturnAsErrors", 1);
sqlsrv_close($conn);

//three
$query = "
DECLARE @BackupFolderPath VARCHAR(250) =  'C:\sqlserverbackup\' 
 DECLARE @foldername varchar(50) = REPLACE(CONVERT(varchar(50), GETDATE(), 100), ':', '')

DECLARE @foldercmd VARCHAR(500) = '' + @BackupFolderPath + '' + @foldername 
  EXEC master.dbo.xp_create_subdir @foldercmd 
  

   DECLARE @BackupFilePath2 VARCHAR(500) = @foldercmd + '\' +'appraisal.bak'  
 



BACKUP DATABASE appraisal TO DISK = @BackupFilePath2 
WITH NOFORMAT, NOINIT, NAME = N'appraisal Database Backup Test', 
SKIP, NOREWIND, NOUNLOAD



";

$conn = sqlsrv_connect('SMRSPLS01\SQLEXPRESS',array('UID'=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "competency98!" /* SECURITY: Set DB_PASSWORD environment variable */,'Database'=>'appraisal','CharacterSet'=>'UTF-8'));

if ( !$conn )
{
	print_r(sqlsrv_errors());
	exit;
}

sqlsrv_configure("WarningsReturnAsErrors", 0);
if ( ($stmt = sqlsrv_query($conn, $query)) )
{
	do 
	{
		print_r(sqlsrv_errors());
		echo " * ---End of result --- *\r\n";
	} while ( sqlsrv_next_result($stmt) ) ;
	sqlsrv_free_stmt($stmt);
}
sqlsrv_configure("WarningsReturnAsErrors", 1);
sqlsrv_close($conn);

//four
$query = "
DECLARE @BackupFolderPath VARCHAR(250) =  'C:\sqlserverbackup\' 
 DECLARE @foldername varchar(50) = REPLACE(CONVERT(varchar(50), GETDATE(), 100), ':', '')

DECLARE @foldercmd VARCHAR(500) = '' + @BackupFolderPath + '' + @foldername 
  EXEC master.dbo.xp_create_subdir @foldercmd 
  
  
   DECLARE @BackupFilePath3 VARCHAR(500) = @foldercmd + '\' +'FeedBack.bak'  





BACKUP DATABASE FeedBack TO DISK = @BackupFilePath3 
WITH NOFORMAT, NOINIT, NAME = N'FeedBack Database Backup Test', 
SKIP, NOREWIND, NOUNLOAD

";

$conn = sqlsrv_connect('SMRSPLS01\SQLEXPRESS',array('UID'=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "competency98!" /* SECURITY: Set DB_PASSWORD environment variable */,'Database'=>'FeedBack','CharacterSet'=>'UTF-8'));

if ( !$conn )
{
	print_r(sqlsrv_errors());
	exit;
}

sqlsrv_configure("WarningsReturnAsErrors", 0);
if ( ($stmt = sqlsrv_query($conn, $query)) )
{
	do 
	{
		print_r(sqlsrv_errors());
		echo " * ---End of result --- *\r\n";
	} while ( sqlsrv_next_result($stmt) ) ;
	sqlsrv_free_stmt($stmt);
}
sqlsrv_configure("WarningsReturnAsErrors", 1);
sqlsrv_close($conn);

//five
$query = "
DECLARE @BackupFolderPath VARCHAR(250) =  'C:\sqlserverbackup\' 
 DECLARE @foldername varchar(50) = REPLACE(CONVERT(varchar(50), GETDATE(), 100), ':', '')

DECLARE @foldercmd VARCHAR(500) = '' + @BackupFolderPath + '' + @foldername 
  EXEC master.dbo.xp_create_subdir @foldercmd 
  
 
   DECLARE @BackupFilePath4 VARCHAR(500) = @foldercmd + '\' +'efr.bak' 


BACKUP DATABASE efr TO DISK = @BackupFilePath4 
WITH NOFORMAT, NOINIT, NAME = N'efr Database Backup Test', 
SKIP, NOREWIND, NOUNLOAD
";

$conn = sqlsrv_connect('SMRSPLS01\SQLEXPRESS',array('UID'=>getenv("DB_USER") ?: "sa" /* SECURITY: Set DB_USER env var */, "PWD" => getenv("DB_PASSWORD") ?: "competency98!" /* SECURITY: Set DB_PASSWORD environment variable */,'Database'=>'efr','CharacterSet'=>'UTF-8'));

if ( !$conn )
{
	print_r(sqlsrv_errors());
	exit;
}

sqlsrv_configure("WarningsReturnAsErrors", 0);
if ( ($stmt = sqlsrv_query($conn, $query)) )
{
	do 
	{
		print_r(sqlsrv_errors());
		echo " * ---End of result --- *\r\n";
	} while ( sqlsrv_next_result($stmt) ) ;
	sqlsrv_free_stmt($stmt);
}
sqlsrv_configure("WarningsReturnAsErrors", 1);
sqlsrv_close($conn);


?>