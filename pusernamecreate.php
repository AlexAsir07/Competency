<?php 

error_reporting(0);
$id=$_REQUEST['cId'];
$country=$_REQUEST['country'];
$mrank_arr=array(200);
$qnrank_arr=array(12,16,17,24,42);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');

$sql ="SELECT  e.c_id,e.crew_id,e.crew_name,e.vessel,e.DOJ,e.Rank,e.cdc_no,e.usertype,e.lastname,e.d FROM
 (select top 1  a.c_id,a.crew_id,a.crew_name,a.vessel,a.DOJ,a.Rank,a.cdc_no,a.usertype,a.lastname,b.c_id as d from ".CREWVIEW."  as a left join  ".LOGINDETAILS."  as b on a.c_id=b.c_id where a.c_id='".$id."'
 ) e
union
SELECT  f.c_id,f.crew_id,f.crew_name,f.vessel,f.DOJ,f.Rank,f.cdc_no,f.usertype,f.lastname,f.d FROM
 (select top 1  a.c_id,a.crew_id,a.crew_name,a.vessel,a.DOJ,a.Rank,a.cdc_no,a.usertype,a.lastname,b.c_id as d from ".CREWDATA."  as a left join  ".LOGINDETAILS."  as b on a.c_id=b.c_id where a.c_id='".$id."'
 ) f";
//$sql ="select distinct a.c_id,a.crew_name,a.cdc_no,b.c_id as d from ".CREWDETAILS."  as a left join  ".LOGINDETAILS."  as b on a.c_id=b.c_id where a.c_id='".$id."'  ";
$query=showDBData( $conn, $sql );
if($_REQUEST['rank']==''){
$selQry11="select pr_rank  from  ".RANKMASTER." where id='".$query[0]['Rank']."' ";
$query11=showDBData( $conn, $selQry11 );
$rnk=$query11[0]['pr_rank'];
}else{
$rnk=$_REQUEST['rank'];
}
$name=$_REQUEST['name'];
if(in_array($rnk,$mrank_arr)){
			$cid=$query[0]['c_id'];
			$crew_id=$query[0]['crew_id'];
			$username=$query[0]['crew_name'];
			$lastname=$query[0]['lastname'];
			$vessel=$query[0]['vessel'];
			$dob=$query[0]['DOJ'];
			$rank=$rnk;
			$password=$query[0]['cdc_no'];
			$user="user";
			$unam=	ltrim($username);
			$us1=explode(" ", $unam);
			$us=$us1[0];
			$ps=strtolower(preg_replace('/\s+/', '', $password));
			$insqry1="insert into ".CREWDETAILS." (c_id,crew_id,crew_name,vessel,DOJ,Rank,cdc_no,usertype,lastname,country_id) values (?,?,?,?,?,?,?,?,?,?) ";
			$var1 = array($cid, $crew_id, $username, $vessel, $dob, $rank, $password, $user,$lastname,$country);
			if (!sqlsrv_query($conn, $insqry1, $var1)){
				header("Location: divadmin.php?error=already");
			}else{
				header("Location: oraltest.php?id=$id&rank=$rnk&name=$name");
			}

}else if(in_array($rnk,$qnrank_arr)){
	header("Location: divadmin.php?error=notest&name=$name");

}else{
	if($query[0]['d']==""){
			$cid=$query[0]['c_id'];
			$crew_id=$query[0]['crew_id'];
			$username=$query[0]['crew_name'];
			$lastname=$query[0]['lastname'];
			$vessel=$query[0]['vessel'];
			$dob=$query[0]['DOJ'];
			$rank=$rnk;
			$password=$query[0]['cdc_no'];
			$user="user";
			$unam=	ltrim($username);
			$us1=explode(" ", $unam);
			$us=$us1[0];
			$ps=strtolower(preg_replace('/\s+/', '', $password));
			$insqry1="insert into ".CREWDETAILS." (c_id,crew_id,crew_name,vessel,DOJ,Rank,cdc_no,usertype,lastname,country_id) values (?,?,?,?,?,?,?,?,?,?) ";
			$var1 = array($cid, $crew_id, $username, $vessel, $dob, $rank, $password, $user,$lastname,$country);
			sqlsrv_query($conn, $insqry1, $var1);
			
			$insqry="insert into ".LOGINDETAILS." (c_id,username,password,usertype,stat,add_by,add_on) values (?,?,?,?,?,?,?) ";
			$var = array($cid,$us, $ps, $user,'A',$_SESSION["name"],$date);
			if (!sqlsrv_query($conn, $insqry, $var)){
				header("Location: divadmin.php?error=already");
			}else{
				header("Location: divadmin.php?user=$us&pass=$ps&name=$name");
			}
	}else{
		header("Location: divadmin.php?error=already");
	}
}
?>