<?php
require_once  '../vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf();
$html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Page Title</title>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
</head>
  <body>
    <div class="container">
        <div style="width:200px">
            <a>Productiebon</a>
       <br>
<br>

<div style="width:100px;float:left"><strong>Ordernummer</strong></div>
<div style="width:100px;float:left">2018252693</div>    
<br>

                <table>
                    <tbody>
                        <tr>
                            <td>Ordernummer</td>
                            <td>:</td>
                            <td>2018252693</td>
                        </tr>

                        <tr>
                            <td>Referentie</td>
                            <td>:</td>
                            <td>gaan met de banaan</td>
                        </tr>

                        <tr>
                            <td>Leverdatum</td>
                            <td>:</td>
                            <td>29-08-2018</td>
                        </tr>

                    </tbody>
                </table
        </div>
        
        <div>
            <a>ttrepro</a><br>
            
            <a>f kaya</a><br>
            
            <a>Molensteijn  5d</a><br>
            
            <a>3454PT De Meern NL</a>
        </div>
    
    </div>
  </body>
</html>
	
		
	';


$mpdf->WriteHTML($html);
//$mpdf->Output();

//$mpdf->saveAs("1.pdf");
$mpdf->Output('productiebon.pdf','F');
?>