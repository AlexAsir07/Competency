<?php

include "demo/includes/dbconnection.php";
$conn=estDBConnForcontinentalwhoswho();
$json = array();
$selQry="SELECT distinct
    qus_id,
    (
        SELECT options+','
        FROM Competency.dbo.cpt_questions_bank_options_ans t2
        WHERE t2.qus_id = t1.qus_id
        FOR XML PATH('')
    ) Concatenated
FROM Competency.dbo.cpt_questions_bank t1 ";
$query=sqlsrv_query( $conn, $selQry );
while($row=sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC))
	$json[]=$row;
 json_encode($json);

?>