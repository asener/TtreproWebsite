<?php
require_once  '../vendor/autoload.php';
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);

function get_day_before($tarih)
{
      
}

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => [100, 200],
    'orientation' => 'L',
    'margin_left' => 0,
  'margin_right' => 0,
    'margin_top' => 10,
    'margin-bottom' => 20
]);



//any errors would spoil the pdf

$siparis_id = "2021003071";

//$siparis_id = $_POST["iid"];
Mage::log($siparis_id,null,"mg1.txt");
//$siparis_id = "2001900617"; 

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

$grid_tarih = $readConnection->fetchOne("select delivery_time from sales_flat_order_grid where increment_id = '".$siparis_id."'");
$grid_tarih = explode(" ",$grid_tarih)[0];
$dt = new DateTime($grid_tarih);
$grid_tarih =  $dt->format('d-m-Y');

$holidays = $readConnection->fetchCol("SELECT tarih FROM holiday_time");


$order_id_srg = "SELECT entity_id FROM sales_flat_order WHERE increment_id = '".$siparis_id."'";
$order_id = $readConnection->fetchOne($order_id_srg);




$order_delivery_time = "";

$order = Mage::getModel('sales/order')->load($order_id);
                    $items = $order->getAllItems();
                    $date = [];
                    foreach ($items as $item) {
                        $opts = $item->getProductOptions();
                        
                      
                        if (array_key_exists("options",$opts))
                        //if ($options){
                            $options = $opts["options"];
                        
                            foreach ($options as $option) {
                                if ($option["label"] == 'leverdatum'){
                                    $date_value = $option["value"];
                                    $date_value = explode(" ", $date_value)[1];

                                    $date[] = $date_value;
                                }
                                
                            } 
         
                        }
                    if (count($date) > 0){
                        $min_date = min($date);
                        $newDate = date("Y-m-d", strtotime($min_date));
                        $order_delivery_time = $newDate;

                    }  


  
  

$tatil_gun = ["Sat", "Sun"];


echo $order_delivery_time;


//prepare the html


$shipping_method = $order->getShippingMethod();
    echo $shipping_method."<br>";
    
$shipping_method = explode("_",$shipping_method);
        //echo $shipping_method."<br>";
    
$shipping_method = $shipping_method[0];
    
        echo $shipping_method."<br>";
    



$shipping_address =  $order->getShippingAddress();




$_shippingAddress = $order->getShippingAddress();
$company_name = $_shippingAddress->getCompany();
$customer_name =  trim($_shippingAddress->getFirstname()." ".$_shippingAddress->getLastname());
$adress = $_shippingAddress->getStreetFull();
$il = $_shippingAddress->getRegion();
$ilce = $_shippingAddress->getCity();
$posta_kodu = $_shippingAddress->getPostcode();
$telefon = $_shippingAddress->getTelephone();
$ulke = $_shippingAddress->getCountry_id();


$adres = "
<b style='font-size:18px'>".$customer_name."</b><br>
<b style='font-size:18px'>".$adress."</b><br>  
<b style='font-size:18px'>".$ilce." ".$il." ".$posta_kodu."</b><br>
<b style='font-size:18px'>".$telefon." ".$ulke."</b>";



$tarihtipi = "Verzenddatum";
if ($shipping_method == 'flatrate'){
  $tarihtipi = "Pickup";
  $tarih = date("d/m/Y", strtotime($order_delivery_time));
}
else{
  for ($i = 1 ;$i < 20;$i++){
  $day_before = date( 'Y-m-d', strtotime( $order_delivery_time . ' -'.$i.' day' ) );
  $dayname = date('D', strtotime($day_before));
  if (!in_array($day_before,$holidays) && !in_array($dayname,$tatil_gun)){
      $order_delivery_time = $day_before;
      $tarih = date("d/m/Y", strtotime($order_delivery_time));
      break;
  }

}
  
}

$increment_id = $order->getIncrementId();
$reference_no_srg = "select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'";
$reference_no = $readConnection->fetchOne($reference_no_srg);




$increment_id2 = $increment_id;
$risk_count = (int)$readConnection->fetchOne("SELECT COUNT(order_number) FROM infogratic_risknumber WHERE order_number = '".$increment_id."' and active = 1");    
$risk_code = ""; 
  if ($risk_count > 0){
      $increment_id = "&#174;".$increment_id."&#174;"; 
  } 

if (strpos($tarih,"1970") == true){
  $tarih = $grid_tarih;
}

if ($siparis_id == '2019003137'){
  //$tarih = '13/12/2019';

}
 
$html = "<html>
<head>
<style>
div
{
	margin:20px;
}
</style>
</head>
	<body>
<div style='width:200mm;height:100mm;'>
<h1>".$increment_id."</h1>

  <h3>".$company_name."</h3>
    <div style='float:left;width:50%;;margin-left:10px'>
       ".$adres."
       <br>
       <br>
       <b> Referentie : ".$reference_no."</b>
    </div>

    <h2>".$tarihtipi ."&nbsp;&nbsp;&nbsp;".$tarih."</h2>
    
    <div style='position:absolute;left:0'>
      <div style='float:left;width:200px'><barcode code='".$increment_id2."' type='UPCA' size='1.4' height='0.3' /></div>

  </div>
  </div>
  </body>
</html>";




//$mpdf = new mPDF('utf-8','A4','','' , 0 , 0 , 0 , 0 , 0 , 0); 
$mpdf->SetDisplayMode('fullpage');
$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
$mpdf->WriteHTML($html);
//render the pdf on the browser

$base_path = Mage::getBaseDir('base');
$file_link = $base_path."/media/pdf/label_".$siparis_id.".pdf";
if (file_exists($file_link)) {
  unlink($file_link);
  $mpdf->Output($file_link ); 
}
else{
  $mpdf->Output($file_link ); 
}



$params = array("f" => "media/pdf/label_".$siparis_id.".pdf");
$url = $base_url.'service/dospaces/upload_pfile.php';

httpPost($url,$params);
sleep(1);
exit;
unlink($file_link);


function httpPost($url,$params){ 
    $postData = '';
    foreach($params as $k => $v) { 
        $postData .= $k . '='.$v.'&'; 
    } 
    rtrim($postData, '&'); 
    
    $ch = curl_init(); 

    curl_setopt($ch,CURLOPT_URL,$url); 
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
    curl_setopt($ch,CURLOPT_HEADER, false); 
    curl_setopt($ch, CURLOPT_POST, count($postData));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData); 
   curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, false);
    
    $output=curl_exec($ch); 

    curl_close($ch); 
    return $output; 
}



?>
