<?PHP
error_reporting(0);
session_start();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$selqry="select a.crew_name,b.rank,a.cdc_no,a.result,a.add_by,a.add_date,(select ((sum(cr_ans)*100)/sum(tot)) from ".WRANSCUM." where c_id='".$_REQUEST['id']."') ans,(select top 1 test_date from ".WRANSCUM." where c_id='".$_REQUEST['id']."') wr_date,(select ((sum(ans)*100)/sum(tot)) from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as res,(select top 1 test_date from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as or_date,e.remarks,a.lastname from  ".CREWDETAILS." a  join  ".RANKMASTER." b  on a.Rank=b.id left join   ".REMARKS." e on a.c_id=e.c_id   where a.c_id='".$_REQUEST['id']."' ";
$query=showDBData($conn,$selqry);
$selqry1="select wr_test,or_test,remark,result from   ".TESTDETAIL."   where  c_id='".$_REQUEST['id']."' ";
$query1=showDBData($conn,$selqry1);

$content = '
<style>
table {
    border-collapse: collapse;
}

table, td, th {
    border: 1px solid black;
}
</style>
<table  border="0">
	<tr>
        <td>
            <table   align="center" >
                <tr>
                    <td ><img src="images/sy_logo.jpg"></td>
                    <td align="center" ><h1>Competency Report Detail</h1></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr><br>
        <td >
            <table  border="0" >
                <tr>
                    <td>
                        <table  style=" border: 1px solid black;" >
                            <tr >
                                <td>Crew name</td>
                                <td>'.$query[0]['crew_name'].'&nbsp;'.$query[0]['lastname'].'</td>
                            </tr>
                            <tr>
                                <td>Rank</td>
                                <td>'.$query[0]['rank'].'</td>
                            </tr>
                            <tr>
                                <td>CDC No.</td>
                                <td>'.$query[0]['cdc_no'].'</td>
                            </tr>
                        </table>
                    </td>
                    <td align="center">
                        
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
    	<td >Previous Test Detail <br>';
		for($icount=0;$icount<count($query1);$icount++){
		$content.=	'<table style=" border: 1px solid black;" >
				<tr>
					<td>Written Test (over all)</td>
					<td>'.$query1[$icount]['wr_test'].'%</td>
					<td>Oral Test (over all)</td>
					<td>'.$query1[$icount]['or_test'].'%</td>
				</tr>
				<tr>
					<td colspan="4">Remarks:</td>       
				</tr>
				<tr>
					<td colspan="4">'.$query1[$icount]['remark'].'</td>       
				</tr>
				<tr>
					<td>Result</td>
					<td colspan="3">'.$query1[$icount]['result'].'</td>
				</tr>
            </table> ';
		}
			$content.='<br>Current Test Detail<br><table style=" border: 1px solid black;">
                <tr>
                    <td>Written Test (over all)</td>
                    <td>'.$query[0]['ans'].'%</td>
                    <td>Oral Test (over all)</td>
                    <td>'.$query[0]['res'].'%</td>
                </tr>
                <tr>
                    <td>Written Test On</td>
                    <td>'.date_format($query[0]['wr_date'], 'd-m-Y H:i:s').'</td>
                    <td>Oral Test On</td>
                    <td>'.date_format($query[0]['or_date'], 'd-m-Y H:i:s').'</td>
                </tr>
                <tr>
                    <td colspan="4">Remarks:</td>       
                </tr>
                <tr>
                    <td colspan="4">'.$query[0]['remarks'].'</td>       
                </tr>
                <tr>
                    <td>Result</td>
                    <td colspan="3" >'.$query[0]['result'].'</td>
                </tr>
                <tr>
                    <td>By</td>
                    <td >'.$query[0]['add_by'].'</td>
					<td >On</td>
					<td >'.date_format($query[0]['add_date'], 'd-m-Y H:i:s').'</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
            
';

include "html2pdf_v4.03/html2pdf.class.php" ;
ob_clean();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
 $html2pdf = new HTML2PDF('P','A4','fr');
    $html2pdf->WriteHTML($content);
    $html2pdf->Output($query[0]['crew_name'].$query[0]['lastname'].".pdf");
	
	
	?>

