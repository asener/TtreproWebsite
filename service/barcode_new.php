<?php
require_once  '../vendor/autoload.php';






$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => [57, 76],
    'margin_left' => 1,
    'margin_right' => 0,
    'margin_top' => 4,
    'margin-bottom' => 0
]);


//any errors would spoil the pdf



$increment_id = "2021004557";
//$reference_no_srg = "select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'";
//$reference_no = $readConnection->fetchOne($reference_no_srg);

$reference_no = "1_1_ttr3554";

$html = "<html>
<head>
<style>
div
{
	margin:0px;
}
tr 
{
    margin:0;
    border:none;
}
tr td 
{
    margin:0
}
        table {
  width: 100%;
  border-collapse: collapse;
}
</style>
</head>
	<body style='margin:0'>
<div style='width:76mm;height:50mm;left:0;right:0;top:0;bottom:0;'>
    <div style='height:25mm;width:100%;margin-left:0;margin-top:10px'>
        <div style='width:76mm;height:20mm;float:left;margin-left:0mm;text-align:center'>
            <img src='https://www.scribodisplay.com/media/catalog/product/cache/1/image/380x516.19644723093/9df78eab33525d08d6e5fb8d27136e95/b/e/beachflag-drop.jpg' style='width:25mm;height:20mm' /> 
        </div>
        <div style='width:40mm;height:25mm;float:left;margin-top:-1mm;margin-left:10px'>
            <h1 style='font-size:15px'>".$increment_id."</h1>
            <table style='width:100%'>
            <tr>
                <td><b style='font-size:10px'>Size</b></td>
                <td><a>:</a></td>
                <td><b style='font-size:10px;font-weight:normal'>100 x 250cm</b></td>
            </tr>
            <tr>
                <td><b style='font-size:10px'>Ref.</b></td>
                <td><a>:</a></td>
                <td><b style='font-size:10px;font-weight:normal'>ref main</b></td>
            </tr>
            <tr>
                <td><b style='font-size:10px'>p.ref</b></td>
                <td><a>:</a></td>
                <td><b style='font-size:10px;font-weight:normal'>1_1_ttr3554</b></td>
            </tr>
         </table>
         <div style='text-align:center'><b style='font-size:18px;'>1 / 10</b></div>
        </div>

    </div> 
   
</div>
  </body>
</html>";

//$mpdf = new mPDF('utf-8','A4','','' , 0 , 0 , 0 , 0 , 0 , 0); 
$mpdf->SetDisplayMode('fullpage');
$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
$mpdf->WriteHTML($html);





//render the pdf on the browser


$file_link = "/www/wwwroot/ttrepro.nl/media/pdf/labelnew_".$increment_id.".pdf";
if (file_exists($file_link)) {
  unlink($file_link);
  $mpdf->Output($file_link ); 
}
else{
  $mpdf->Output($file_link ); 
}

echo "https://ttrepro.nl/media/pdf/labelnew_".$increment_id.".pdf";
?>
