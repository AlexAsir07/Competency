if($query[$icount]['test_id']==10) { 
				 
				 
				$selQry8="select sum(rgt_wrg) as mark,count(rgt_wrg) as tot from ".MRES."  where  c_id='".$_SESSION['SESS_ADMIN_ID']."' ";
				$query8=showDBData( $conn, $selQry8 ); ?>
                <div class="left-page">
                    <h5><?php echo $query[$icount]['test_name'];?></h5>
                    <p><?php echo number_format(($query8[0]['mark']/$query8[0]['tot'])*100,2); ?> %</p>
                </div>
            	<div class="right-page">
                 <div style="align-self:center;margin-top:12%;margin-bottom:12%;" >
				 <img  src="images/done.jpg" width="60%" height="60" />
				 </div>
                 </div>		
