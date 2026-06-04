<?php
require_once  '../vendor/autoload.php';
//$increment_id = trim($_POST["oid"]);

$increment_id = "2021004737";

$user_name = "asener1980@gmail.com";
$password = "Alis_5070995";



require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');



if (!isset($_POST["oid"]))
{
  //exit;  
  
  
}
else
{
  $increment_id = trim($_POST["oid"]);
  
  $update_srg = "delete from  infogratic_emailsend where increment_id = '".$increment_id."' and type = 'Order'";
  $writeConnection->query($update_srg);
}






//exit;
//$user_name = $_POST["user"];
//$password  = $_POST["pass"];




  $a_username = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess60');
  $a_password = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess61');

if ($user_name !== $a_username)
{
  exit;  
}

if ($password !== $a_password)
{
   exit;  
}



$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);

Mage::log($increment_id,null,"inc.txt");


$base_path = Mage::getBaseDir('base');
$order_path = $base_path."/media/pdf/order_".$increment_id.".pdf";

if (file_exists($order_path))
{
    unlink($order_path);
}






$images = $readConnection->fetchCol("SELECT thumbnail_file_link FROM infogratic_uploadfilelist WHERE order_id2 = '".$increment_id."'");
foreach ($images as $img)
{
    exec('wget '.$img.' --no-check-certificate');
    
    $son_img = explode("/",$img);
    $son_img = $son_img[count($son_img) - 1];
  
    exec('mv '.$son_img.' ../media/customer_thumbnail/'.$son_img);
  
}



$customer_note_srg = "SELECT customer_note FROM sales_flat_order WHERE increment_id = '".$increment_id."'";
$customer_note     = $readConnection->fetchOne($customer_note_srg);

$reference = $readConnection->fetchOne("select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'");
echo $reference;
  
  $yasak_srg = "select TRIM(upper(word)) from infogratic_unwantedwords";
  $yasak = $readConnection->fetchCol($yasak_srg);



  $order_id_srg = "select entity_id from sales_flat_order where increment_id = '".$increment_id."'";
	$order_id = $readConnection->fetchOne($order_id_srg);


  $product_qty_srg = "select count(order_id)  from sales_flat_order_item  where order_id = ".$order_id;
  $product_qty =  $readConnection->fetchOne($product_qty_srg);


  $order = Mage::getModel('sales/order')->load($order_id);

  $discountAmount = (float)$order->getDiscountAmount() * -1;
  $subtotal = $order->getSubtotal();
  $shipping_amount =  $order->getShippingAmount();
  $gen_top  = $subtotal +  $shipping_amount - $discountAmount;





  $order_created_at     = $order->getCreatedAt();
  $order_created_at2 = date("d-m-Y h:i:sa", strtotime($order_created_at));
  $order_created_at3 = date("d-m-Y", strtotime($order_created_at));
  
  $shipping_desc  = $order->getShippingDescription();
  $shipping_desc = trim(explode("-",$shipping_desc)[0]);


  $shipping_method =  $order->getShippingMethod();


  $order_customer_mail  = $order->getCustomerEmail();
  $account_mail         = $order->getCustomerEmail();
  $customer_id          = $order->getCustomerId();

  $name = 'Ttrepro B.V.';

  $customer = Mage::getModel('customer/customer')->load($customer_id);
  


  $order_email = $customer->getOrderEmail();

  if (strpos($order_email,"@")){
      $order_customer_mail = $order_email;
  } 



  $client_id            = $customer->getClientId(); 

  $billingAddress = $order->getBillingAddress();
  $billing_company = $billingAddress->getCompany();
  $billing_street  = $billingAddress->getStreet()[0];

  $billing_customer_name =   trim($billingAddress->getFirstname() . ' ' . $billingAddress->getLastname()); 
 

  $shippingAddress = $order->getShippingAddress();
  $company        = $shippingAddress->getCompany();  
  $street         = $shippingAddress->getStreet()[0];
  $post_code      = $shippingAddress->getPostcode();
  $city           = $shippingAddress->getCity();
  $country        = $shippingAddress->getCountryId();
  $telephone      = $shippingAddress->getTelephone();

  $fark = 0;
  if ($billing_company !== $company){
    $fark = 1;
  }
  if ($billing_street !== $street){
    $fark = 1;
  }

  $customer_name = trim($shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname());
  
  $shipping_cost  = $order->getShippingAmount();
  $subtotal       = $order->getSubtotal();
  

  $digitalpms_total = $order->getDigitalpmsTotal();
  if (strlen($digitalpms_total) == 0)
  {
      $digitalpms_total = 0;
  }
  

  $hardwarepms_total = $order->getHardpmsTotal();
    if (strlen($hardwarepms_total) == 0)
  {
      $hardwarepms_total = 0;
  }

  $subtotal = $subtotal + $shipping_cost + $digitalpms_total + $hardwarepms_total;

  $tax_amount     = $order->getTaxAmount();
  if ($tax_amount > 0)
  {
      $tax_amount = $subtotal * 0.21;
  }
  
  $grand_total = $subtotal + $tax_amount;
  //$grand_total    = $order->getGrandTotal();



$tarih_arr = [];
foreach ($order->getAllItems() as $item) {
      $idd             = $item->getId();
      $product_name   = $item->getName();
      $product_sku    = $item->getSku();  
      //$product_price  = number_format($item->getPrice(),2);  
      $product_price  = $item->getPrice();
      $qty            = (int)$item->getQtyOrdered(); 
      //$row_total      = number_format($item->getRowTotal(),2) ;
      $row_total      = $item->getRowTotal() ;
      $opts = $item->getProductOptions()["options"];
        
     
      
  $options_str = "";
  foreach ($opts as $opt){
           $opt_label = $opt["label"];
           $opt_value = $opt["value"];
        
        if ($opt_label == 'leverdatum'){
          $tarih_val = trim(explode(" ",$opt_value)[1]);
          $tarih_arr[] = $tarih_val;
        }
   
    
  }
}


usort($tarih_arr, function($a, $b) {
    $dateTimestamp1 = strtotime($a);
    $dateTimestamp2 = strtotime($b);

    return $dateTimestamp1 < $dateTimestamp2 ? -1: 1;
});


$delivery_time = $tarih_arr[0];

if ($delivery_time == "")
{
    $delivery_time = $readConnection->fetchOne("select delivery_time from sales_flat_order_grid where increment_id = '".$increment_id."'");
    $delivery_time  = date("d-m-Y", strtotime($delivery_time));
}
///$delivery_time = "02-03-2020";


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
<div class="container" style="margin-top:50px">
	<div style="width:250px;height:200px;float:left">';

if ($fark == 0){

$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);
    $html .= '<img src="../skin/frontend/sm_market/default/images/yellow/logo.png" /><br>
	  <br>';
}


$html .= '
  
    <strong style="font-weight:bold">ORDERBEVESTIGING</strong>
    <br>
    <br>
    <b style="font-size:11px">'.$order_created_at2.'</b>
    <br>
    <br>
    
    <table class="table" style="font-size:11px;overflow: wrap" autosize="1">
        <tbody>
            <tr>
                <td>Bestelling</td>
                <td>:</td>
                <td>'.$increment_id.'</td>
            </tr>
            
            <tr>
                <td>Referentie</td>
                <td>:</td>
                <td>'.$reference.'</td>
            </tr>
            
            <tr>
                <td>Orderdatum</td>
                <td>:</td>
                <td>'.$order_created_at3.'</td>
            </tr>
            
            <tr>
                <td>Bezorgdatum</td>
                <td>:</td>
                <td>'.$delivery_time.'</td>
            </tr>
            
            <tr>
                <td>Klantnummer&nbsp;</td>
                <td>:&nbsp;</td>
                <td>'.$client_id.'</td>
            </tr>';
  if ($fark == 0){          
      $html .=  '<tr>
                <td>Account</td>
                <td>:</td>
                <td>'.$account_mail.'</td>
            </tr>';
   
       } 




  $html .= '                
                  
        </tbody>
    </table>
    
    
    
    
    
<strong style="font-weight:bold">Bezorgadres</strong>
 
 <br>
  
	  <strong style="font-size:11px">'.$company.'</strong>
	  <br>
    
    <b style="font-size:11px">'.$customer_name.'</b>
    
    <br>
    
	  <b style="font-size:11px">'.$street.'</b>
	  <br>
	  <b style="font-size:11px">'.$post_code.' '.$city.','.$country.'</b>
    <br>
    <b style="font-size:11px">'.$telephone.'</b>
	</div> ';

if ($fark == 0){
    $html .= '
            <div style="width:200px;height:200px;float:right;font-size:11px">

                <b style="color:red">Bezoekadres: </b>
                <a>TT Repro BV, </a>
                <br>
                <a>Molensteijn 5 D, 3454 PT De Meern</a>
                <br>
                <br>
                  <b style="color:red">Telefoon: </b>
                <a>+31 (0) 30 666 49 64</a>
                <br>
                <br>

                <b style="color:red">E-mail: </b>
                <a>info@ttrepro.nl</a>
                <br>
                <br>

                <b style="color:red">ING Bank: </b>
                <a>NL96 INGB 0006 429 489</a>
                <br>
                  <b style="color:red">BIC: </b>
                <a>INGBNL2A</a>
                <br>
                  <br>
                   <b style="color:red">KvK: </b>
                <a>60.161.396</a>
                <br> 

                <b style="color:red">BTW nr: </b>
                <a>NL 853.789.B.01</a>
                <br> 


            </div>';

}


$html .= '</div>

<div class="container" style="height:30px;margin-top:10px">
  <div style="border-top:1px solid gray;border-bottom:1px solid gray">
      <b style="line-height:30px;font-size:12px;height:30px;padding:10px;margin:10px">Order : '.$increment_id .'</b>
  </div>
</div>
<div class="container" style="margin-top:10px">
  <table class="table bordered" style="font-size:11px;text-align:center">
    <thead>
      <tr>
        <th>ID</th>
        <th>Reference</th>
        <th colspan="4" style="text-align:center;padding:10px">Product</th>
        <th style="text-align:center;padding:10px">Aantal</th>
        <th style="text-align:center;padding:10px">Prijs per eenheid</th>
        <th style="text-align:center;padding:10px">Prijs</th>
      </tr>
    </thead>
    <tbody>';
 
$knm = 1;
foreach ($order->getAllItems() as $item) {
      $id             = $item->getId();
      $product_name   = $item->getName();
      $product_sku    = $item->getSku();  
      //$product_price  = number_format($item->getPrice(),2);
      $product_price  = $item->getPrice();
      $qty            = (int)$item->getQtyOrdered(); 
      $row_total      = $item->getRowTotal();//number_format($item->getRowTotal(),2) ;
      $opts = $item->getProductOptions()["options"];
      var_dump($opts); 
      
  
  
      
      $product_sku = explode("-",$product_sku)[0];

      $quote_item_id = $readConnection->fetchOne("SELECT quote_item_id FROM sales_flat_order_item WHERE item_id = ".$id);
  
      $ref_per = $readConnection->fetchOne("SELECT refstr FROM infogratic_refnumber  WHERE refnumber = ".$quote_item_id);
      
      $pms = $readConnection->fetchAll("SELECT pms_case,pms_textarea FROM infogratic_uploadfilelist WHERE quote_id = ".$quote_item_id." LIMIT 1");
  
  
      $pms_case     = $pms[0]["pms_case"];
      $pms_textarea = $pms[0]["pms_textarea"];

  
      $srg = "select entity_id from catalog_product_entity where sku = '".$product_sku."'"; 
      $snc = $readConnection->fetchOne($srg);
      echo $snc;
    
  
      $product = Mage::getModel('catalog/product')->load($snc);
      $product_type = $product->getAttributeText('product_type');




  //exit;
  
  $options_str =   "";
  
  $option_idler = [];
  
  $leverdatum = "";
  
    foreach ($opts as $opt)
  {
      $label =  $opt["label"];
      if ($label == 'Options'){
        $option_idler = explode(",",$opt["value"]);
      }
  }
      foreach ($opts as $opt)
  {
      $label =  $opt["label"];
      if ($label == 'leverdatum'){
        $leverdatum = $opt["value"];;
      }
  }


  
  foreach ($opts as $opt)
  {
      $label =  $opt["label"];
      $value = $opt["value"];
      $value2 = strlen($opt["value"]);
      if (array_key_exists('option_id', $opt)) {
	  
	  $option_id = $opt["option_id"];
      

    if ($option_id == 111){

      
      
    }
    
    Mage::log($yasak,null,"yasak1.txt");
    
    
    $label2 = trim(strtoupper($label));
    
    
    if (!in_array($label2,$yasak)){
      Mage::log("|".$label."| yasaklı degil",null,"yasak2.txt");
        if ($value2 > 0 && $value !== '0'){
			
         $izin =  izinli_mi($id,$option_id,$product_type,$option_idler);
		 if ($option_id == 99999)
		 {
			 $izin = "yes";
		 }


          if ($izin == 'yes'){
            $options_str .= $label." : ".$value.",";
          }

        }
    } 
	  }
  }
 if (strlen($leverdatum) > 0)
 {
    $options_str = $options_str."leverdatum : ".$leverdatum;
 }
 if ($product_sku == "invoiceproduct")
 {
    $options_str = ""; 
    foreach ($opts as $opt)
      {
          $label =  $opt["label"];
          $value = $opt["value"];
          
          $options_str .= $label.":".$value."<br>";
    }
 }
  
 if (strlen($pms_textarea) > 0)
 {
    $options_str .= "<br><br><a>".$pms_case." : </a><br>".nl2br($pms_textarea);
 } 
  
  
 
    //$images = $readConnection->fetchAll("SELECT thumbnail_file_link,file_qty FROM infogratic_uploadfilelist WHERE length(thumbnail_file_link) > 4  and  quote_id = (select quote_item_id from sales_flat_order_item where item_id = ".$id.")");
   
     $images = $readConnection->fetchAll("SELECT fname,thumbnail_file_link,file_qty FROM infogratic_uploadfilelist WHERE  quote_id = (select quote_item_id from sales_flat_order_item where item_id = ".$id.")");
  var_dump($images);
  
  if (count($images) > 1)
  { 
      
    $x = 0;
    
    
      foreach ($images as $imgs)
      {
          $fname = $imgs["fname"];
        
          $options_str2 = strtolower($options_str);
        
          $imge = $imgs["thumbnail_file_link"];
          $imge = explode("/",$imge);
          $imge = '../media/customer_thumbnail/'.$imge[count($imge) - 1];
        
          $html .= '       <tr>
            <td style="padding:10px;border-top:2px solid gray">'.$fname.'</td>
            <td style="padding:10px;border-top:2px solid gray">'.$ref_per.'</td>
            <td style="padding:10px;border-top:2px solid gray" colspan="4">  <a>'.$product_name.'</a>
                  <br><br>
                  <a>'.$options_str.'</a>
                  <br>';  
        
        
        $html .= '<img src="'.$imge.'" style="max-width:350px;max-height:100px;text-align:left;float:left;margin-bottom:5px" />';
        
        $row_total = $product_price * $imgs["file_qty"];
        
        
        if (strpos($options_str2,'dubbelzijdig') == true){
          $bol = explode("-",$fname)[0];
          $bol = (int)explode("_",$fname)[1];
          
          
           if ($bol == 1){
                $html .= '            
                  </td>
                  <td style="padding:10px;border-top:2px solid gray">'.$imgs["file_qty"].'</td>

                  <td style="padding:10px;border-top:2px solid gray"><a> €  '.number_format($product_price,2).'</a><a1>&nbsp;p/s</a1></td>
                  <td style="padding:10px;border-top:2px solid gray">€  '.number_format($row_total,2).'</td>
                </tr>';
              }
              else
              {
                   $html .= '            
                  </td>
                  <td style="padding:10px;border-top:2px solid gray">'.$imgs["file_qty"].'</td>

                  <td style="padding:10px;border-top:2px solid gray"></td>
                  <td style="padding:10px;border-top:2px solid gray"></td>
                </tr>';
              }
        }
        else{
            $html .= '            
                  </td>
                  <td style="padding:10px;border-top:2px solid gray">'.$imgs["file_qty"].'</td>

                  <td style="padding:10px;border-top:2px solid gray"><a> €  '.number_format($product_price,2).'</a><a1>&nbsp;p/s</a1></td>
                  <td style="padding:10px;border-top:2px solid gray">€  '.number_format($row_total,2).'</td>
                </tr>';
        }
             
         
        
        
        
        $x++;
      }
 
  }
  
  
   if (count($images) == 1){
         $fname = $images[0]["fname"];
      if ($product_name == 'Ontwerp')
    {
          $options_str = "";
    }
     

         $html .= '<tr>
            <td style="padding:10px;border-top:2px solid gray">'.$knm.'-'.$product_qty.'</td>
            <td style="padding:10px;border-top:2px solid gray">'.$ref_per.'</td>
            <td style="padding:10px;border-top:2px solid gray" colspan="4">  <a>'.$product_name.'</a>
                  <br><br>
                  <a>'.$options_str.'</a>
                  <br>';  
        
        if (strlen($images[0]["thumbnail_file_link"]) > 0){
          $imge1 = $images[0]["thumbnail_file_link"];
          $imge1 = explode("/",$imge1);
          $imge1 = '../media/customer_thumbnail/'.$imge1[count($imge1) - 1];
		  
		  echo $imge1;
          
          if (strpos($imge1,".jpg") || strpos($imge1,".jpeg"))
          {
              $html .= '<img src="'.$imge1.'" style="max-width:350px;max-height:100px;text-align:left;float:left;margin-bottom:5px" />';
          } 
          
        }
        
      $qty_srg =  "SELECT qty_ordered FROM sales_flat_order_item WHERE quote_item_id = ".$id;
   
     
     
     $qty_ordered = $readConnection->fetchOne("SELECT qty_ordered FROM sales_flat_order_item WHERE item_id = ".$id);   
      $f_qty = 0;
     if ($images[0]["file_qty"] == "0"){
       $f_qty = (int)$qty_ordered;
     }
     else{
        $f_qty = $images[0]["file_qty"];
     }
     
     $product_price = $row_total / $f_qty;
     
     $html .= '            
            </td>
            <td style="padding:10px;border-top:2px solid gray">'.$f_qty.'</td>
            
            <td style="padding:10px;border-top:2px solid gray"><a> €  '.number_format($product_price,2).'</a><a1>&nbsp;p/s</a1></td>
            <td style="padding:10px;border-top:2px solid gray">€  '.number_format($row_total,2).'</td>
        
        </tr>';
  }
  if (count($images) == 0)
  {
    
    $qty_ordered = $readConnection->fetchOne("SELECT qty_ordered FROM sales_flat_order_item WHERE item_id = ".$id);
    
    $fname = $images[0]["fname"];
    if ($product_name == 'Ontwerp')
    {
          $options_str = "";
    }
    
    
      $html .= '<tr>
            <td style="padding:10px;border-top:2px solid gray">'.$fname.'</td>
            <td style="padding:10px;border-top:2px solid gray">'.$ref_per.'</td>
            <td style="padding:10px;border-top:2px solid gray" colspan="4">  <a>'.$product_name.'</a>
                  <br><br>
                  <a>'.$options_str.'</a>
            </td>
            <td style="padding:10px;border-top:2px solid gray">'.$qty_ordered.'</td>
            
            <td style="padding:10px;border-top:2px solid gray"><a> €  '.number_format($product_price,2).'</a><a1>&nbsp;p/s</a1></td>
            <td style="padding:10px;border-top:2px solid gray">€  '.number_format($row_total,2).'</td>
        
        </tr>';
    }
  
  
  
  
  
    $knm++;
  }
       


$shipping_text = "";
if ($shipping_desc == 'Dhl'){
  $shipping_text = "Dhl standaard levering (volgende werkdag geleverd)";
}
else{
  $shipping_text = $shipping_desc;
}
if ($discountAmount == 0){
    $html .= '<tr style="border-top:2px solid black">
              <td colspan="8" style="text-align:left;border-top:2px solid black;padding-top:10px;border-bottom:2px solid black;padding-bottom:10px">
              <b>'.$shipping_text.'</b></td>
              <td style="border-top:2px solid black;padding-top:10px;border-bottom:2px solid black;padding-bottom:10px">€  '.number_format($shipping_cost,2).'</td>
        </tr>';
  
  if ($digitalpms_total > 0)
  {
      $html .= '<tr>
          <td colspan="5"></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Software Pms</b></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.$digitalpms_total.'</b></td>
        </tr>';
  }
    
  if ($hardwarepms_total > 0)
  {
      $html .= '<tr>
                  <td colspan="5"></td>
                  <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Hardware Pms</b></td>
                  <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.$hardwarepms_total.'</b></td>
                </tr>';
  }      
    
       
       
       $html .= '<tr>
       <td colspan="5"></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Totaal (excl. BTW)</b></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.number_format($subtotal,2).'</b></td>
        </tr>
        <tr>
          <td colspan="5"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen"><a>BTW (21%)</a></td>
    
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($tax_amount,2).'</a></td>
        </tr>
  <tr>
          <td colspan="5"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (incl. BTW) </td>
          <td  colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($grand_total,2).'</a></td>
        </tr>';
}

if ($discountAmount > 0)
{
  
    $html .= '<tr style="border-top:2px solid black">
              <td colspan="8" style="text-align:left;border-top:2px solid black;padding-top:10px;border-bottom:2px solid black;padding-bottom:10px">
              <b>'.$shipping_text.'</b></td>
              <td  style="border-top:2px solid black;padding-top:10px;border-bottom:2px solid black;padding-bottom:10px">€  '.number_format($shipping_cost,2).'</td>
        </tr>
        <tr>
       <td colspan="5"></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Subtotaal</b></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.number_format($subtotal,2).'</b></td>
        </tr>';
  
  
       $html .= '  <tr>
                      <td colspan="6"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Korting</td>
                      <td  colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>- €  '.number_format($discountAmount,2).'</a></td>
                    </tr>';
    if ($digitalpms_total > 0)
    {
        $html .= '   <tr>
                        <td colspan="5"></td>
                        <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Software Pms</b></td>
                        <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.$digitalpms_total.'</b></td>
                    </tr>';
        
    }
       
    if ($hardwarepms_total > 0)
    {
        $html .= '  <tr>
                        <td colspan="5"></td>
                        <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Hardware Pms</b></td>
                        <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.$hardwarepms_total.'</b></td>
                    </tr>';
    }   
       
  
       $html .= '  <tr>
                      <td colspan="5"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (excl. BTW)</td>
                      <td  colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($gen_top,2).'</a></td>
                    </tr>';


 $html .= '        <tr>
          <td colspan="5"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen"><a>BTW (21%)</a></td>
    
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($tax_amount,2).'</a></td>
        </tr>
  <tr>
          <td colspan="5"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (incl. BTW)</td>
          <td  colspan="2" style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($grand_total,2).'</a></td>
        </tr>';
}
$html .= '    </tbody>
  </table>
</div>';        


if (strlen($customer_note) > 0){
  $html .= '<div class="container" style="height:auto;margin-top:10px">
                <div style="border-top:1px solid gray;border-bottom:1px solid gray">
                    <b style="line-height:30px;font-size:12px;height:30px;padding:10px;margin:10px;padding:10px"><strong style="font-weight:bold">Klant opmerking : </strong>'.$customer_note.'</b>
                </div>
          </div>';

}


$html .= '</body>
</html>';




Mage::log($html,null,"html.txt");


$mpdf->WriteHTML($html);
$mpdf->shrink_tables_to_fit = 1;

if ($fark == 0){
    $footer_2 = "<div style='width:100%;border-top:2px solid black;font-size:10px;font-weight:bold;text-align:center'><b>Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn de Algemene Leveringsvoorwaarden TT Repro BV van toepassing zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht.</b></div>";
    $mpdf->SetHTMLFooter($footer_2);
}

//$mpdf->Output();

//$mpdf->saveAs("1.pdf");
$mpdf->Output('../media/pdf/order_'.$increment_id.'.pdf','F');



send_order_mail($increment_id,$order_customer_mail,$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name);





$emails = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess/infograticproductionprocess', Mage::app()->getStore());

$email_dizi = explode(",",$emails);

foreach($email_dizi as $email_d){
  Mage::log($email_d,null,"emaild.txt");
  
 send_order_mail($increment_id,$email_d,$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name);
}



include "dospaces/upload_pdf.php";


function send_order_mail($increment_id,$email,$name,$customer_name,$date,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name)
{
  
   $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');
  
  
    $pdf_path = Mage::getBaseDir('base') . '/media/pdf/order_'.$increment_id.'.pdf';
    $base_url = Mage::getBaseUrl();
    $base_url = str_replace("index.php/","",$base_url);

  echo "0--".$email."<br>";
 $mailBody   = '<div style="width: 100%;
    height: 60px;
    background-color: #0090e3;">
                    <a style="    box-sizing: border-box;
    color: white;
    background-color: #fc5100;
    text-decoration: none;
    padding: 10px;
    line-height: 60px;
    margin-left: 20px;">Ttrepro B.V.</a>
                  </div>';
  
            $mailBody = '<style>.tooltip {
            position: relative;
            display: inline-block;
            border-bottom: 1px dotted black;
          }

          .tooltip .tooltiptext {
            visibility: hidden;
            width: 120px;
            background-color: red;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
          }

          .tooltip:hover .tooltiptext {
            visibility: visible;
          }
          </style>
        <div width:100%><img alt="Ttrepro Digital Printing" src="'.$base_url.'skin/frontend/sm_market/default/images/yellow/logo.png"></div>';

    echo "1--".$email."<br>";
    echo $shipping_method;
  if ($shipping_method == 'flatrate_flatrate'){
     $order_content = Mage::app()->getLayout()->createBlock('cms/block')->setBlockId('order_text_pickup')->toHtml();
  }
  else
  {
     $order_content = Mage::app()->getLayout()->createBlock('cms/block')->setBlockId('order_text')->toHtml();
  }
  
  echo $order_content;
  exit;
    echo "2--".$email."<br>";
  
  
    $sirket_adi        = $shippingAddress->getCompany();  
    $adresi_ve_ev_no   = $shippingAddress->getStreet()[0];
    $posta_kodu        = $shippingAddress->getPostcode();
    $sehir_adi         = $shippingAddress->getCity();

    $customer_name = trim($shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname());


 
  
    $posta_kodu_sehir_adi = trim($posta_kodu." ".$sehir_adi);

    $base_url = Mage::getBaseUrl();
    $base_url = str_replace("index.php/","",$base_url); 

    $order_link = $base_url."sales/order/view/order_id/".$order_id."/";
    $bestellingnummer_link = "<a href='".$order_link."'> ordernummer ".$increment_id."</a>";
  
    $my_account_link    = "<a href='".$order_link."'>Mijn TT Repro</a>";
    $bestelstatus_link  = "<a href='".$order_link."'>Bekijk je bestelstatus</a>";
  
    $order_content = str_replace("{customer_name}",$billing_customer_name,$order_content);
    $order_content = str_replace("{date}",$date,$order_content);
    $order_content = str_replace("{bestellingnummer}",$bestellingnummer_link,$order_content);
    $order_content = str_replace("{Mijn account}",$my_account_link,$order_content);
    $order_content = str_replace("{Bekijk je bestelstatus}",$bestelstatus_link,$order_content);
  
  
    $order_content = str_replace("{sirket adi}",$sirket_adi,$order_content);
    $order_content = str_replace("{musterismi ve soy ismi}",$customer_name,$order_content);
    $order_content = str_replace("{adresi ve ev numarasi}",$adresi_ve_ev_no,$order_content);
    $order_content = str_replace("{posta kodu sehir ismi}",$posta_kodu_sehir_adi,$order_content);
    $order_content = str_replace("{country}",$country,$order_content);
    $order_content = str_replace("{telephone}",$telephone,$order_content);
  
    echo $order_content;
    exit;
  
  
    $mailBody  .= $order_content;
    $store = Mage::app()->getStore();
    $store_name = 'Ttrepro B.V.';
 
  
    $subject = $store_name." - Onze ordernr.: ".$increment_id." jouw referentie: ".$reference;
  
    $subject = str_replace("'","''",$subject);
    $mailBody = str_replace("'","''",$mailBody);
  
  $d_c = date_control($increment_id);

  
 //if ($d_c == "true")
//{
        $model = Mage::getModel("emailsend/infograticemailsend");
        $model->setEmail($email);
        $model->setMailbody($mailBody);
        $model->setSubject($subject);
        $model->setIncrementId($increment_id); 
        $model->setPdfPath($pdf_path); 
        $model->setFilePath("order_".$increment_id);
        $model->setStat(1);
        $model->setType(1);
        $model->setTar(now());
        $snc = $model->save();
    
        $snc_id = $snc->id;
        $writeConnection->query("update infogratic_emailsend set storeid = 1 where id = ".$snc_id);

        //file_get_contents($base_url."emailsend/index/emailsend");
 //}
        
}
// begin 










// end
  function date_control($increment_id)
  {
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');

        $order_date = $readConnection->fetchOne("SELECT created_at FROM sales_flat_order_grid WHERE increment_id = '".$increment_id."'");
        
        if (strlen($order_date) > 0)
        {
                $order_date = explode(" ",$order_date)[0];
                $now_date = explode(" ",now())[0];

                if ($now_date == $order_date){
                  return "true";
                }
                else
                {
                  return "false";  
                }
        }
        else
        {
            return "false";  
        }
       
  }


function get_izinli_option_ids($sku){
  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
  $srg = "select entity_id from catalog_product_entity where sku = '".$sku."'"; 
  $snc = $readConnection->fetchOne($srg);
  
  $product = Mage::getModel('catalog/product')->load($snc);
  $product_type = $product->getAttributeText('product_type');
  
  $srg = "";
    if ($product_type == 'spandoekframe'){
        $srg = "select distinct(t1.option_id) from catalog_product_option as t1 where  product_id = ".$snc."  and (sort_order >= 1000 and sort_order < 1030) order by sort_order asc";
        $izinliler = $readConnection->fetchOne();
    }
    else{
        $srg = "select distinct(t1.option_id) from catalog_product_option as t1 where product_id = ".$snc." and (sort_order >= 1000 and sort_order < 1030) order by sort_order asc";
    }

  return $snc;
}

function izinli_mi($id,$option_id,$product_type,$option_id_ler){

  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
  
  $sort_srg = "select sort_order from catalog_product_option where option_id  = ".$option_id;
  $sort = (int)$readConnection->fetchOne($sort_srg);
  

  
  echo "product type----".$product_type;
  echo $id."---option_id***".$option_id."-----".$sort."<br>";
  $snc = "";

  
  if ($sort < 1000){
      $snc = 'yes';
  }
  else{
               if ($product_type == 'spandoekframe'){
                  $snc = 'yes';
                }
            else{

       
                if (count($option_id_ler) > 0){
                    if (in_array($option_id,$option_id_ler)){
                         $snc = 'yes';
                      }

            }
      



                if ($option_id_ler == ''){
                   $snc =  'yes';
                }
            }
  }
      return  $snc; 
  
}
?>