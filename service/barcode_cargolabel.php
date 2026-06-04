<?php
require_once  '../vendor/autoload.php';
include("../code/productionprocess/connection.php");
include("../code/productionprocess/fetch.php");
include("islem0.php");

$islem0 = new Doit0();

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => [110, 200],
    'orientation' => 'L',
    'margin_left' => 5,
  'margin_right' => 5,
    'margin_top' => 11,
    'margin-bottom' => 10
]);
$siparis_id = $_POST["iid"];
//$siparis_id = "2023011137";

$order_id_srg = "SELECT entity_id FROM sales_order WHERE increment_id = '".$siparis_id."'";
$order_id = fetchOne($mysqli,$order_id_srg,"entity_id");


$childstore_id_srg = "SELECT child_store_id FROM sales_order_grid WHERE increment_id = '".$siparis_id."'";
$childstore_id = fetchOne($mysqli,$childstore_id_srg,"child_store_id");


$order_srg = "select * from  sales_order where entity_id = ".$order_id;
$order = fetchAll($mysqli,$order_srg);

if (count($order)  > 0)
{
    $order = $order[0];
}



$order_delivery_time    = $islem0->get_order_delivery_time($mysqli,$siparis_id);
$order_production_day   = $islem0->get_order_production_day($mysqli,$siparis_id);
$holidays               = $islem0->get_holidays($mysqli);
  




//prepare the html


$shipping_method = $order["shipping_method"];

    
$shipping_method = explode("_",$shipping_method);
        //echo $shipping_method."<br>";
    
$shipping_method = $shipping_method[0];
    



$shipping_address_id =  $order["shipping_address_id"];  
$shippingAddress_srg = "select * from sales_order_address where entity_id = ".$shipping_address_id;
$_shippingAddress = fetchAll($mysqli,$shippingAddress_srg);
$_shippingAddress = $_shippingAddress[0];


$company_name   = $_shippingAddress["company"];
$customer_name  =  trim($_shippingAddress["firstname"]." ".$_shippingAddress["lastname"]);
$adress         = $_shippingAddress["street"];
$house_number   = $_shippingAddress["house_number"];
$toevoeging     = $_shippingAddress["toevoeging"];

$adress = trim($adress." ".$house_number." ".$toevoeging);

$il             = $_shippingAddress["region"];
$ilce           = $_shippingAddress["city"];
$posta_kodu     = $_shippingAddress["postcode"];
$telefon        = $_shippingAddress["telephone"];
$ulke           = $_shippingAddress["country_id"];

$billing_address_id =  $order["billing_address_id"];  
$_billingAddress_srg = "select * from sales_order_address where entity_id = ".$billing_address_id;
$_billingAddress = fetchAll($mysqli,$_billingAddress_srg);



$_billingAddress = $_billingAddress[0];

$_billing_company_name  = $_billingAddress["company"];
$_billing_customer_name =  trim($_billingAddress["firstname"]." ".$_billingAddress["lastname"]);
$_billing_adress        = $_billingAddress["street"];
$_billing_house_number  = $_billingAddress["house_number"];
$_billing_toevoeging    = $_billingAddress["toevoeging"];
$_billing_adress        = trim($_billing_adress." ".$_billing_house_number." ".$_billing_toevoeging);


$_billing_il            = $_billingAddress["region"];
$_billing_ilce          = $_billingAddress["city"];
$_billing_posta_kodu    = $_billingAddress["postcode"];
$_billing_telefon       = $_billingAddress["telephone"];
$_billing_ulke          = $_billingAddress["country_id"];
$_billing_company_name_up = strtoupper($_billing_company_name);

if (contains("SNELLERMEDIA",$_billing_company_name_up) == true)
{
     
     $childstore_order_id_srg = "select child_store_id from sales_order_grid where increment_id = '".$siparis_id."'";
     $childstore_order_id = fetchOne($mysqli,$childstore_order_id_srg,"child_store_id");  


     $mysqli_sn = new mysqli("195.201.203.24","tcechcaawa","w62hPDz5sz","tcechcaawa");

     $billing_address_id_srg = "SELECT  billing_address_id FROM sales_order WHERE increment_id = '".$childstore_order_id."'";
        $billing_address_id = fetchOne($mysqli_sn,$billing_address_id_srg);
        
        
        $billingAddress_srg = "SELECT * FROM sales_order_address WHERE entity_id = ".$billing_address_id;
         
        
        $billingAddress = fetchAll($mysqli_sn,$billingAddress_srg);
        $billingAddress = $billingAddress[0];

     


        $quote_id_srg = "select quote_id from sales_order where increment_id = '".$childstore_order_id."'";
        $quote_id = fetchOne($mysqli_sn,$quote_id_srg);



        $srg = "select sender,sender_firstname,sender_lastname,sender_company,sender_street,sender_postcode,sender_house_number,sender_toevoeging,sender_city,sender_telephone,sender_country_id from quote_settings where quote_id = ".$quote_id;

        $afzender = fetchAll($mysqli,$srg);

        $__sender               = "";
        $__sender_firstname     = "";
        $__sender_lastname      = "";
        $__sender_company       = "";
        $__sender_street        = "";
        $__sender_postcode      = "";
        $__sender_house_number  = "";
        $__sender_toevoeging    = "";
        $__sender_city          = "";
        $__sender_telephone     = "";
        $__sender_country_id    = "";
        if (count($afzender) >  0)
        {
            $afzender               = $afzender[0];
            $__sender               = $afzender["sender"];
            $__sender_firstname     = $afzender["sender_firstname"];
            $__sender_lastname      = $afzender["sender_lastname"];
            $__sender_company       = $afzender["sender_company"];
            $__sender_street        = $afzender["sender_street"];
            $__sender_postcode      = $afzender["sender_postcode"];
            $__sender_house_number  = $afzender["sender_house_number"];
            $__sender_toevoeging    = $afzender["sender_toevoeging"];
            $__sender_city          = $afzender["sender_city"];
            $__sender_telephone     = $afzender["sender_telephone"];
            $__sender_country_id    = $afzender["sender_country_id"];
        }

        if (strlen($__sender_firstname) > 0 && strlen($__sender_lastname) > 0)
        {
            $_billing_company_name         = $__sender_company; 
            $_billing_customer_name       = $__sender_firstname." ".$__sender_lastname;

            if (strlen($afznaam) == 0)
            {
                $_billing_customer_name = $__sender_firstname." ".$__sender_lastname;
            }
            $_billing_adress = $__sender_street." ".trim($__sender_house_number." ".$__sender_toevoeging);
            $_billing_posta_kodu = $__sender_postcode;
            $_billing_ilce = $__sender_city; 
            $_billing_telefon  = $__sender_telephone; 
            $_billing_ulke = $__sender_country_id; 
           
             
            
        }
        else
        {
            $_billing_company_name        = $billingAddress["company"]; 
            $_billing_customer_name       = $billingAddress["firstname"]." ".$billingAddress["lastname"];
        
            if (strlen($afznaam) == 0)
            {
                $_billing_customer_name = $billingAddress["firstname"]." ".$billingAddress["lastname"];
            }

            $_billing_adress = trim($billingAddress["street"]." ".$billingAddress["house_number"]." ".$_billing_toevoeging);
          

            $_billing_posta_kodu = $billingAddress["postcode"];
            $_billing_ilce = $billingAddress["city"]; 
            $_billing_telefon  = $billingAddress["telephone"]; 
            $_billing_ulke = $billingAddress["country_id"]; 
          }



          if ($_billing_company_name == $company_name 
                && $_billing_customer_name == $customer_name 
                && $_billing_ilce == $ilce
                && $_billing_posta_kodu == $posta_kodu
                && contains($_billing_adress , $adress) == true
                )
          {
            $_billing_company_name = "Snellermedia B.V.";
            $_billing_customer_name = "";
            $_billing_adress = "Ondiep-Zuidzijde 6";
            $_billing_ilce = "Utrecht";
            $_billing_posta_kodu = "3551BW";
            $_billing_telefon = "+31 (0) 85 773 19 68";
            $_billing_ulke = "NL";


          }

}
else
{
    $fark = 0;
    if ($_billing_company_name !== $company_name)
    {
        //echo "company_farkli".PHP_EOL;
        $fark = $fark + 1;
    }
    if ($_billing_customer_name !== $customer_name)
    {   
         //echo "customer farkli".PHP_EOL;
        $fark = $fark + 1;
    }
    if ($_billing_adress !== $adress)
    {
        //echo "address farkli".PHP_EOL;
        $fark = $fark + 1;
    }
    if ($_billing_il !== $il)
    {
        // echo "city farkli".PHP_EOL;
         //echo $_billing_il.PHP_EOL;
         //echo $il.PHP_EOL;
         
        //$fark = $fark + 1;
    }
     if ($_billing_ilce !== $ilce)
    {
      //  echo "ilce farkli".PHP_EOL;
        
        $fark = $fark + 1;
    }
    if ($_billing_posta_kodu !== $posta_kodu)
    {
        $fark = $fark + 1;
    }
  
    //echo $fark;
  
    if ($fark == 0)
    {
        $_billing_company_name = "Ttrepro B.V.";
        $_billing_customer_name = "";
        $_billing_adress = "Molensteijn 5d";
        $_billing_ilce = "De Meern";
        $_billing_posta_kodu = "3454PT";
        $_billing_telefon = "030 666 4964";
        $_billing_ulke = "NL";

    }

}



$billingAddress = "
<a style='font-size:14px'>".$_billing_company_name."</a><br>
<a style='font-size:14px'>".$_billing_customer_name."</a><br>
<a style='font-size:14px'>".$_billing_adress."</a><br>  
<a style='font-size:14px'>".$_billing_ilce." ".$il." ".$_billing_posta_kodu."</a><br>
<a style='font-size:14px'>".$_billing_telefon." ".$_billing_ulke."</a>";

$adres = "
<a style='font-size:14px'>".$company_name."</a><br>
<a style='font-size:14px'>".$customer_name."</a><br>
<a style='font-size:14px'>".$adress."</a><br>  
<a style='font-size:14px'>".$ilce." ".$il." ".$posta_kodu."</a><br>
<a style='font-size:14px'>".$telefon." ".$ulke."</a>";



$tarihtipi = "Verzenddatum";
if ($shipping_method == 'flatrate'){
  $tarihtipi = "Pickup";
  
}
//$tarih = date("d/m/Y", strtotime($order_delivery_time));
if ($order_production_day !== "0")
{
    $tarih          = $islem0->get_previous_date($order_delivery_time,$holidays);
}
else
{
     $tarih         = date("d/m/Y", strtotime($order_delivery_time));
}



$reference_no_srg = "select ref_no from sales_order_grid where increment_id = '".$siparis_id."'";
$reference_no = fetchOne($mysqli,$reference_no_srg,"ref_no");

$increment_id2 = $siparis_id;
$risk_count = (int)fetchOne($mysqli,"SELECT COUNT(order_number) as con FROM infogratic_risknumber WHERE order_number = '".$increment_id."' and active = 1","con");    
$risk_code = ""; 
  if ($risk_count > 0){
      //$increment_id = "&#174;".$increment_id."&#174;"; 
  } 



$d_str = "bezorgdatum";
if ($shipping_method == "pickup")
{
    $d_str = "ophaaldatum";
}


if (contains("SNELLERMEDIA",$_billing_company_name_up) == false && $shipping_method == "onbezorgdstandard")
{
     $shipping_method = "TTBezorging";
}
if (contains("SNELLERMEDIA",$_billing_company_name_up) == true && $shipping_method == "onbezorgdstandard")
{
     $shipping_method = "Snellebo";
}


 

$html = "<html>
<head>
<style>
div
{
	margin:0px;
}
</style>
</head>
	<body>
<div style='width:200mm;height:100mm;'>
    <div style='width:200mm;height:10mm'>...<br></div>
    <div style='width:49mm;height:89mm;float:left;border-right:1px solid #000'>
        <div style='width:100%;height:34mm;border-bottom:1px solid #fff;margin-bottom:1mm;'>
            <b>Afz:</b>
            ".$billingAddress."
        </div>
        <div style='width:100%;height:34mm;border-top:1px solid #000;padding-top:1mm'>
            <b>Aan:</b>
            ".$adres."
        </div>
    </div>
    <div style='width:50mm;height:89mm;float:left;'>
        <div style='width:100%;height:20mm'><center style='font-size:20px;margin-left:12mm;font-weight:bold;'>".$shipping_method."</center></div>
        <div style='width:100%;height:34mm'><center style='font-size:15px;margin-left:1mm;font-weight:bold'>Ref : ".$reference_no."</center></div>
        <div><barcode code='".$increment_id2."' type='UPCA' size='1.1' height='0.5' style='margin-left:2mm' /></div>
    </div>
    
    
    <div style='width:80mm;height:89mm;float:left;'>
        <div style='width:100%;height:30mm'><center style='font-size:15px;font-weight:bold;margin-left:1mm'>".$d_str." : ".$tarih."</center></div>
            
        
        <div style='margin-left:40mm;height:30mm'>
                <h2 style='font-size:22px'>".$increment_id2."</h2>";
                
        if (strlen($childstore_id) > 0)
        {
            $html .= "<b style='font-size:15px'>sn : ".$childstore_id."</b>";
        }    
            
            
            $html .= "</div>
        
        <div><center style='margin-left:1mm;font-size:18px;font-weight:bold'>Aantal Colli : ( {i} / {package_num} )</center></div>
    </div>
    
    
        


   
   
        
</div>
  </body>
</html>";


//echo $html;



//$mpdf = new mPDF('utf-8','A4','','' , 0 , 0 , 0 , 0 , 0 , 0); 
$mpdf->SetDisplayMode('fullpage');
$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list

$x_srg = "select packagecount from shipping_records where inc = '".$siparis_id."'";
$x = (int)fetchOne($mysqli,$x_srg,"packagecount");

//$x = 1;

if ($x == 1)
{
    $html = str_replace("{i}","1",$html);
    $html = str_replace("{package_num}","1",$html);
    $mpdf->WriteHTML($html);
    
    //echo $html;
}
else
{

    for ($i = 1;$i <= $x;$i++)
    {
        $html2 = str_replace("{i}",$i,$html);
        $html2 = str_replace("{package_num}",$x,$html2);
    
        $mpdf->AddPage();
        $mpdf->WriteHTML($html2);
        
        //echo $html2;
    };
}




//render the pdf on the browser






$file_link = "/www/wwwroot/ttrepro.nl/media/pdf/m".$shipping_method."_label_".$siparis_id.".pdf";
if (file_exists($file_link)) {
  unlink($file_link);
  $mpdf->Output($file_link ); 
}
else{
  $mpdf->Output($file_link ); 
}




$params = array("f" => "media/pdf/m".$shipping_method."_label_".$siparis_id.".pdf");


$url = $base_url.'service/dospaces/upload_pfile.php';

$out = [];
$out["file_loc"] =  "https://ttrepro.nl/media/pdf/m".$shipping_method."_label_".$siparis_id.".pdf";
echo json_encode($out);

//httpPost($url,$params);
//sleep(1);
//unlink($file_link);



function contains($needle, $haystack)
{
    return strpos($haystack, $needle) !== false;
}


?>
