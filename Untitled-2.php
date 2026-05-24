<?php


select a.crew_id,a.crew_name,a.vessel,a.Rank,a.CDC_no,b.pasword  from Competency.dbo.cpt_crew_detail as a left join  Competency.dbo.cpt_login_detail as b on a.CDC_no =b.pasword where b.usertype='user'

select a.crew_id,a.crew_name,a.vessel,a.Rank,a.CDC_no,b.pasword  from Competency.dbo.cpt_crew_detail as a left join  Competency.dbo.cpt_login_detail as b  where b.usertype='user'
?>
<?php  $selqry3="select distinct L_Id from Competency.dbo.cpt_login_detail where pasword='".$row[0]."'";
	   $query3=sqlsrv_query( $conn, $selQry3 );
	   $row_count3 = sqlsrv_has_rows($query3); if( $row_count3==true)  {
	   echo "Start in progress"; }else {?>
       <a href="usernamecreate.php?id=<?php echo $row[0];?>&uname=<?php echo $uname; ?>"><?php echo "Start Test"; ?></a><?php } ?>



select  a.questions,b.options  from  Competency.dbo.cpt_questions_bank  a join  Competency.dbo.cpt_questions_bank_options_ans  b on a.qus_id=b.qus_id 


select GROUP_CONCAT( `options` ) options from  Competency.dbo.cpt_questions_bank_options_ans group by qus_id


SELECT distinct
    qus_id,
    (
        SELECT options+','
        FROM Competency.dbo.cpt_questions_bank_options_ans t2
        WHERE t2.qus_id = t1.qus_id
        FOR XML PATH('')
    ) Concatenated
FROM Competency.dbo.cpt_questions_bank t1

select count(b.test_id),count(a.id) from Competency.dbo.cpt_test_master as a ,Competency.dbo.cpt_test_ans_cum_detail as b where b.cdc_no='mum113558' and a.rank in('common')
select count(a.id),(select count(b.test_id) from Competency.dbo.cpt_test_ans_cum_detail as b where b.cdc_no='cdc12367' ) as id from Competency.dbo.cpt_test_master as a where a.rank in('common')







(select count(a.id)  from Competency.dbo.cpt_test_master as a where a.rank in('common','".$row[5]."') )as id


select count(b.test_id) as count,(sum(cr_ans)/sum(tot))*100 as total from Competency.dbo.cpt_test_ans_cum_detail as b where b.cdc_no='".$row[6]."'   

"select qus_id,qus,ans from  Competency.dbo.cpt_or_questions_bank  where ran_id='".rand(1,3)."' ";

				$selqry6="select sum(ans),sum(tot) from Competency.dbo.cpt_or_test_ans_detail where cdc_no='".$row[6]."' ";
				$query6=sqlsrv_query( $conn, $selqry6 );				   
				while ($row6 = sqlsrv_fetch_array($query6, SQLSRV_FETCH_NUMERIC)){  
                
                
                
                
                
  select  a.pasword,b.cdc_no,c.cdc_no from Competency.dbo.cpt_login_detail as a,Competency.dbo.cpt_test_ans_cum_detail as b,Competency.dbo.cpt_or_test_ans_detail as c where a.pasword=b.cdc_no=c.cdc_no and a.pasword='cdc12367'

?>

select  a.pasword,b.cdc_no,c.cdc_no from Competency.dbo.cpt_login_detail as a left outer join Competency.dbo.cpt_test_ans_cum_detail as b on a.pasword=b.cdc_no  left outer join Competency.dbo.cpt_or_test_ans_detail as c on a.pasword=c.cdc_no where a.pasword='ds'