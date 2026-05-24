<?PHP
//error_reporting(0);
session_start();

$content = '<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#0054A8">
				
				<p align="left"> <b>Dear Synergyians</b>,<br> </p>
				
				<br>
				
				<img src="PHPMailer-master\examples\images\newyear.jpg" alt="Smiley face" height="480" width="620" align="middle" >
				<p align="left">Warm Regards,<br><b>Synergy Maritime Recruitment Services Private Limited <br>Synergy Group<br></b></p>
				<img src="PHPMailer-master\examples\images\logo.jpg" alt="Smiley face" height="48" width="62"  align="middle" >
				</body>
				</html>
            
';


    


include "html2pdf_v4.03/html2pdf.class.php" ;
$date = date('Y-m-d');
ob_clean();
 $html2pdf = new HTML2PDF('P','A4','fr');
    $html2pdf->WriteHTML($content);
switch($content){
  case 'PAGE_BREAK': //custom-tag
  case 'NEWPAGE': //custom-tag
      $this->blockjustfinished = true;
      $this->AddPage();
      break; 
	  }
	if (!file_exists("document")) {
	echo "vj";
		mkdir("document", 0777, true);
	}	  
	 
		 $html2pdf->Output('document/newyear.pdf', 'F');	
 	    

	?>

