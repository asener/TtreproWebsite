<?php
require_once  '../vendor/autoload.php';
include("../code/productionprocess/connection.php");
include("../code/productionprocess/fetch.php");
include("islem0.php");

$islem0 = new Doit0();

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => [100, 200],
    'orientation' => 'L',
    'margin_left' => 0,
  'margin_right' => 0,
    'margin_top' => 10,
    'margin-bottom' => 20
]);
$siparis_id             = $_POST["iid"];
$order_delivery_time    = $islem0->get_order_delivery_time($mysqli,$siparis_id);
$order_production_day   = $islem0->get_order_production_day($mysqli,$siparis_id);
$holidays               = $islem0->get_holidays($mysqli);
$shippingAddresData     = $islem0->get_shippingaddress_data($mysqli,$siparis_id);

$company_name           = $shippingAddresData["company_name"];
$customer_name          = $shippingAddresData["customer_name"];
$street                 = $shippingAddresData["street"];
$il                     = $shippingAddresData["il"];
$ilce                   = $shippingAddresData["ilce"];
$posta_kodu             = $shippingAddresData["posta_kodu"];
$telefon                = $shippingAddresData["telefon"];
$ulke                   = $shippingAddresData["ulke"];
$shipping_house_number  = $shippingAddresData["house_number"];
$shipping_toevoeging    = $shippingAddresData["toevoeging"];

$adress                 = trim($street." ".$shipping_house_number." ".$shipping_toevoeging);
$adres      =  "<b style='font-size:16px'>".$customer_name."</b><br>
                <b style='font-size:16px'>".$adress."</b><br>  
                <b style='font-size:16px'>".$ilce." ".$il." ".$posta_kodu."</b><br>
                <b style='font-size:16px'>".$telefon." ".$ulke."</b>";

$tarihtipi          = $islem0->get_shipping_type($mysqli,$siparis_id);
$sn_increment_id    = $islem0->get_snellermedia_order_id($mysqli,$siparis_id);

if ($order_production_day !== "0")
{
    $tarih          = $islem0->get_previous_date($order_delivery_time,$holidays);
}
else
{
     $tarih         = date("d/m/Y", strtotime($order_delivery_time));
}

$increment_id = $siparis_id;
$reference_no = $islem0->get_order_reference_no($mysqli,$siparis_id);
$increment_id = $islem0->get_risk_text($mysqli,$siparis_id);

  
  
$html = "<html>
<head>
<style>
div
{
	margin-left:10px;
}
</style>
</head>
	<body>
<div style='width:200mm;height:100mm;'>
<h1>".$siparis_id."</h1>";

if (strlen($sn_increment_id) > 0)
{
    $html .= "<h4>sn : ".$sn_increment_id."</h4>";
}

$html  .= "<h3 style='font-size:16px'>".$company_name."</h3>
    <div style='float:left;width:50%;;margin-left:10px'>
       ".$adres."
       <br>
       <br>
       <b> Referentie : ".$reference_no."</b>
    </div>

    <h2>".$tarihtipi ."&nbsp;&nbsp;&nbsp;".$tarih."</h2>
    
    <div style='position:absolute;left:0'>
      <div style='float:left;width:200px'><barcode code='".$siparis_id."' type='UPCA' size='1.4' height='0.3' /></div>

  </div>
  </div>
  </body>
</html>";

//$mpdf = new mPDF('utf-8','A4','','' , 0 , 0 , 0 , 0 , 0 , 0); 
$mpdf->SetDisplayMode('fullpage');
$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
$mpdf->WriteHTML($html);
//render the pdf on the browser


$file_link = "/www/wwwroot/ttrepro.nl/media/pdf/llabel_".$siparis_id.".pdf";
if (file_exists($file_link)) {
  unlink($file_link);
  $mpdf->Output($file_link ); 
}
else{
  $mpdf->Output($file_link ); 
}
echo $file_link;


$params = array("f" => "media/pdf/llabel_".$siparis_id.".pdf");
$url = $base_url.'service/dospaces/upload_pfile.php';

//httpPost($url,$params);
//sleep(1);
//unlink($file_link);
?>
