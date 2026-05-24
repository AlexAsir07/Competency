<!doctype html>
<html>
<head>
<meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
<title>Untitled Document</title>
<style>
.himage{
	margin-top:5px;
}
.vtable{
	background-color:#B3AFAF;
}
.input{
	width:100%
}
.logout{
}
#footer {
   position:absolute;
   bottom:0;
   width:100%;
   height:2%;   /* Height of the footer */
   color:#0024BD;
   font-size:9px;
}
.gridcolor:nth-child(even) {
    background-color: #FFFFFF;
	
}
.headcol{ 
	font-weight:bold;
	font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
	font-size:16px;
}
.gridcolor{
	font-size:14px;
	font-family:Constantia, "Lucida Bright", "DejaVu Serif", Georgia, serif;
	font-weight:lighter;
	text-align:left;
	vertical-align:middle;
	height:39px;
	overflow:auto;

}
.gridcolor:hover{
	background-color:#8DC5F2;
}
.gridcolor td{
	text-align:left;
	vertical-align:middle;
	height:39px;

}
.headcol td{
	text-align:left;
	vertical-align:middle;
	height:39px;

}
.logotitle{
	border-left: thin solid #B3AFAF;
	
}
.addcrew hover{
	background-color:#8DC5F2;
	
}
thead, tbody { display: block; }

tbody {
    height: 80vh;       /* Just for the demo          */
    overflow-y: auto;    /* Trigger vertical scroll    */
    overflow-x: hidden;  /* Hide the horizontal scroll */
}
.cimg{
}
.addcrew{
	margin-bottom:2px;
}
.txtadd{
	width:100%;
	height:auto;
}
.divtest {
	cursor:pointer;
}
.tab{
	margin-left:9.5%;
	margin-right:9.5%;
}
.tabscr{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
}
</style>
<script language="javascript" type="text/javascript">
$(function(){
	$(".sbutton").on('click',function(e){		
		var searchText = $("#inputsearch").val();
		if(searchText == '') {
			alert('        No Value to search \nPlease type something to search');
			$("#inputsearch").focus();
		}else{

		document.frmProductSearch.hdnFrmAddAction.value="SearchFrmListing";
		document.frmProductSearch.submit();
		}
	});
	$(".input").on('dblclick',function(e){		
		var searchText = $("#inputsearch").val();
		if(searchText === '') {
			alert('        No Value to search \nPlease type something to search');
			$("#inputsearch").focus();
		}else{
		document.frmProductSearch.hdnFrmAddAction.value="SearchFrmListing";
		document.frmProductSearch.submit();
		}
	});
	$(".addcrew").on('click',function(){
		$("#addItems").show();
		$(".tabscr").hide();
		$("#addCrewBtn").hide();
		$(".input").val('');
	});
	$(".cbutton").on('click',function(){
			window.location="divadmin.php";
	});
	$(".closecrewbutton").on('click',function(){
			window.location="divadmin.php";
	});
	$(".addclcrewbutton").on('click',function(e){
		var name = $("#txtname").val();
		var rank = $("#txtrank").val();
		var cdc = $("#txtcdc").val();
		if(name === '') {
			alert('Please Enter Crew Name');
			$("#txtname").focus();
		}
		else if(rank === '') {
			alert('Please Enter Rank');
			$("#txtrank").focus();
		}
		else if(cdc === '') {
			alert('Please Enter CDC No.');
			$("#txtcdc").focus();
		}
		else{
		$("#hdnFrmAdd").val("addcompleted");
		alert($("#hdnFrmAdd").val());
		document.formcrew.submit();
		}
	});
	$(".divtest").on('click',function(e){
		var r=confirm('Are you want to generate a username and password');
		if(r==true){
				alert($(".ss").val())
		}else{
			
		}
	});
	 $("td[contenteditable=true]").blur(function(){
        var field_userid = $(this).attr("id") ;
        var value = $(this).text() ;
        $.post('ajax.php' , field_userid + "=" + value, function(data){

				alert(data);

        });
	 });
});

</script>


</head>
<body >
When Scroll header is fixed
<div class="tabscr">
<table id="vtable" class="vtable" width="100%"  align="center"   style="border:0.2px thin #F0F0F0;"  >
	<thead>
        <tr class="headcol" bgcolor="#F0F0F0">
            <th width="6%">ID</th>
            <th width="18%">Crew name </th>
            <th width="10%">Vessel name </th>
            <th width="10%">Rank</th>
            <th width="8%">CDC No</th>
            <th width="9%">Written</th>
            <th width="9%">Orals</th> 
            <th width="10%">Result</th>
            <th width="10%">Remarks</th>
            <th width="10%">Profile</th>
        </tr>
    </thead>
    <tbody>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td >ID</td>
            <td >Crew name </td>
            <td >Vessel name </td>
            <td >Rank</td>
            <td >CDC No</td>
            <td >Written</td>
            <td >Orals</td> 
            <td >Result</td>
            <td >Remarks</td>
            <td >Profile</td>
        </tr>
     </tbody>
</table>
</div>
When no Scroll 
<div class="tabscr1">
<table id="vtable" class="vtable" width="100%"  align="center"   style="border:0.2px thin #F0F0F0;"  >
    <tr class="headcol" bgcolor="#F0F0F0">
        <td width="6%">ID</td>
        <td width="18%">Crew name </td>
        <td width="10%">Vessel name </td>
        <td width="10%">Rank</td>
        <td width="8%">CDC No</td>
        <td width="9%">Written</td>
        <td width="9%">Orals</td> 
        <td width="10%">Result</td>
        <td width="10%">Remarks</td>
        <td width="10%">Profile</td>
    </tr>
    <tr bgcolor="#F0F0F0" class="gridcolor" >
        <td >ID</td>
        <td >Crew name </td>
        <td >Vessel name </td>
        <td >Rank</td>
        <td >CDC No</td>
        <td >Written</td>
        <td >Orals</td> 
        <td >Result</td>
        <td >Remarks</td>
        <td >Profile</td>
    </tr>
    <tr bgcolor="#F0F0F0" class="gridcolor" >
        <td >ID</td>
        <td >Crew name </td>
        <td >Vessel name </td>
        <td >Rank</td>
        <td >CDC No</td>
        <td >Written</td>
        <td >Orals</td> 
        <td >Result</td>
        <td >Remarks</td>
        <td >Profile</td>
    </tr>
    <tr bgcolor="#F0F0F0" class="gridcolor" >
        <td >ID</td>
        <td >Crew name </td>
        <td >Vessel name </td>
        <td >Rank</td>
        <td >CDC No</td>
        <td >Written</td>
        <td >Orals</td> 
        <td >Result</td>
        <td >Remarks</td>
        <td >Profile</td>
    </tr>
    <tr bgcolor="#F0F0F0" class="gridcolor" >
        <td >ID</td>
        <td >Crew name </td>
        <td >Vessel name </td>
        <td >Rank</td>
        <td >CDC No</td>
        <td >Written</td>
        <td >Orals</td> 
        <td >Result</td>
        <td >Remarks</td>
        <td >Profile</td>
    </tr>
</table>
</div>
</body>
</html>