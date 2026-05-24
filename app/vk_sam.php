<?php


$content ='<html>
<head>

</head>
<body>
<p> vijayakumar</p>
</body>
</html>';
include "html2pdf_v4.03/html2pdf.class.php" ;
ob_clean();

 $html2pdf = new HTML2PDF('P','A4','fr');
    $html2pdf->WriteHTML($content);
switch($content){
  case 'PAGE_BREAK': //custom-tag
  case 'NEWPAGE': //custom-tag$this->blockjustfinished = true;$this->AddPage();break; 
	  }
	 
 	     $html2pdf->Output("vk.pdf"); 

?>