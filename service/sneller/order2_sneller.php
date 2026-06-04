<?php
require_once  '../../vendor/autoload.php';
$increment_id = trim($_POST["oid"]);
///$increment_id = '2020000685';

$user_name = $_POST["user"];
$password  = $_POST["pass"];

//$user_name = "asener1980@gmail.com";
//$password = "Alis_5070995";



require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

Mage::log("0",null,"knm.txt");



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

Mage::log("1",null,"knm.txt");


$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);

Mage::log($increment_id,null,"inc.txt");

Mage::log("2",null,"knm.txt");

$base_path = Mage::getBaseDir('base');
$order_path = $base_path."/media/pdf_snellermedia/snellermedia_order_".$increment_id.".pdf";

if (file_exists($order_path))
{
    unlink($order_path);
}
Mage::log("3",null,"knm.txt");


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');


$images = $readConnection->fetchAll("SELECT id,thumbnail_file_link FROM infogratic_uploadfilelist WHERE order_id2 = '".$increment_id."'");
foreach ($images as $img)
{
    $img_thumbnail_filelink = $img["thumbnail_file_link"];
    $img_id = $img["id"];
    
  
    exec('wget '.$img_thumbnail_filelink.' --no-check-certificate');
    
    $son_img = explode("/",$img_thumbnail_filelink);
    $son_img = $son_img[count($son_img) - 1];
  
    exec('mv '.$son_img.' ../../media/customer_thumbnail/'.$son_img);
  
    $update_img_thumbnail_srg = "update infogratic_uploadfilelist set thumbnail_file_link = '".$base_url."media/customer_thumbnail/".$son_img."' where id = ".$img_id;
    $writeConnection->query($update_img_thumbnail_srg);
  
}





// increment id ile reference i alacağız snellermedia revizyon

$customer_note_srg = "SELECT customer_note FROM sales_flat_order WHERE increment_id = '".$increment_id."'";
$customer_note     = $readConnection->fetchOne($customer_note_srg);

$reference = $readConnection->fetchOne("select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'");

  
  $yasak_srg = "select TRIM(upper(word)) from infogratic_unwantedwords";
  $yasak = $readConnection->fetchCol($yasak_srg);


Mage::log("4",null,"knm.txt");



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

  $name = 'Snellermedia B.V.';

  $customer = Mage::getModel('customer/customer')->load($customer_id);
  
Mage::log("5",null,"knm.txt");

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
$subtotal = $subtotal + $shipping_cost;
  $tax_amount     = $order->getTaxAmount();
  $grand_total    = $order->getGrandTotal();

Mage::log("6",null,"knm.txt");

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

Mage::log("7",null,"knm.txt");

usort($tarih_arr, function($a, $b) {
    $dateTimestamp1 = strtotime($a);
    $dateTimestamp2 = strtotime($b);

    return $dateTimestamp1 < $dateTimestamp2 ? -1: 1;
});


$delivery_time = $tarih_arr[0];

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
    $html .= '<img src="https://snellermedia.ams3.digitaloceanspaces.com/html/skin/frontend/sneller/default/images/sneller-logo.png" /><br>
	  <br>';
}
Mage::log("8",null,"knm.txt");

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



Mage::log("9",null,"knm.txt");


if ($fark == 0){
    $html .= '
            <div style="width:200px;height:200px;float:right;font-size:11px">

                <b style="color:red">Bezoekadres: </b>
                <a>Snellermedia BV, </a>
                <br>
                <a>Ondiep-Zuidzijde 6, 3551BW Utrecht</a>
                <br>
                <br>
                  <b style="color:red">Telefoon: </b>
                <a>+31 (0) 85 773 19 68</a>
                <br>
                <br>

                <b style="color:red">E-mail: </b>
                <a>info@snellermedia.nl</a>
                <br>
                <br>

                <b style="color:red">Bank Knab: </b>
                <a>NL70 KNAB 0280 6797 85</a>
                <br>
                  <b style="color:red">BIC: </b>
                <a>KNABNL2B</a>
                <br>
                  <br>
                   <b style="color:red">KvK: </b>
                <a>61.815.101</a>
                <br> 

                <b style="color:red">BTW nr: </b>
                <a>NL 854.500.686.B.01</a>
                <br> 


            </div>';

}
Mage::log("10",null,"knm.txt");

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
  
     Mage::log($opts,null,"opts.txt");
  
  
      
      $product_sku = explode("-",$product_sku)[0];

      $quote_item_id = $readConnection->fetchOne("SELECT quote_item_id FROM sales_flat_order_item WHERE item_id = ".$id);
  
  $ref_per = $readConnection->fetchOne("SELECT refstr FROM infogratic_refnumber  WHERE refnumber = ".$quote_item_id);
      
  

  
      $srg = "select entity_id from catalog_product_entity where sku = '".$product_sku."'"; 
      $snc = $readConnection->fetchOne($srg);
  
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
      $option_id = $opt["option_id"];
      

    if ($option_id == 111){

      
      
    }
    
    Mage::log($yasak,null,"yasak1.txt");
    
    
    $label2 = trim(strtoupper($label));
    
    
    if (!in_array($label2,$yasak)){
      Mage::log("|".$label."| yasaklı degil",null,"yasak2.txt");
        if ($value2 > 0 && $value !== '0'){
         $izin =  izinli_mi($id,$option_id,$product_type,$option_idler);

          if ($izin == 'yes'){
            $options_str .= $label." : ".$value.",";
          }

        }
    } 

    
    
    
    
  }
 $options_str = $options_str."leverdatum : ".$leverdatum;
    //$images = $readConnection->fetchAll("SELECT thumbnail_file_link,file_qty FROM infogratic_uploadfilelist WHERE length(thumbnail_file_link) > 4  and  quote_id = (select quote_item_id from sales_flat_order_item where item_id = ".$id.")");
   
     $images = $readConnection->fetchAll("SELECT fname,thumbnail_file_link,file_qty FROM infogratic_uploadfilelist WHERE  quote_id = (select quote_item_id from sales_flat_order_item where item_id = ".$id.")");
  
  
  if (count($images) > 1)
  { 
      
    $x = 0;
    
    
      foreach ($images as $imgs)
      {
          $fname = $imgs["fname"];
        
          $options_str2 = strtolower($options_str);
        
          $html .= '       <tr>
            <td style="padding:10px;border-top:2px solid gray">'.$fname.'</td>
            <td style="padding:10px;border-top:2px solid gray">'.$ref_per.'</td>
            <td style="padding:10px;border-top:2px solid gray" colspan="4">  <a>'.$product_name.'</a>
                  <br><br>
                  <a>'.$options_str.'</a>
                  <br>';  
        
        
        $html .= '<img src="'.$imgs["thumbnail_file_link"].'" style="max-width:350px;max-height:100px;text-align:left;float:left;margin-bottom:5px" />';
        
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
     
         $html .= '<tr>
            <td style="padding:10px;border-top:2px solid gray">'.$knm.'-'.$product_qty.'</td>
            <td style="padding:10px;border-top:2px solid gray">'.$ref_per.'</td>
            <td style="padding:10px;border-top:2px solid gray" colspan="4">  <a>'.$product_name.'</a>
                  <br><br>
                  <a>'.$options_str.'</a>
                  <br>';  
        
        if (strlen($images[0]["thumbnail_file_link"]) > 0){
          $html .= '<img src="'.$images[0]["thumbnail_file_link"].'" style="max-width:350px;max-height:100px;text-align:left;float:left;margin-bottom:5px" />';
        }
        
      $qty_srg =  "SELECT qty_ordered FROM sales_flat_order_item WHERE quote_item_id = ".$id;
     echo $qty_srg;
     
     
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
       
Mage::log("11",null,"knm.txt");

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
        </tr>
        <tr>
       <td colspan="6"></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Totaal (excl. BTW)</b></td>
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.number_format($subtotal,2).'</b></td>
        </tr>
        <tr>
          <td colspan="6"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen"><a>BTW (21%)</a></td>
    
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($tax_amount,2).'</a></td>
        </tr>
  <tr>
          <td colspan="6"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (incl. BTW) </td>
          <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($grand_total,2).'</a></td>
        </tr>';
}


Mage::log("12",null,"knm.txt");


if ($discountAmount > 0)
{
  
    $html .= '<tr style="border-top:2px solid black">
              <td colspan="8" style="text-align:left;border-top:2px solid black;padding-top:10px;border-bottom:2px solid black;padding-bottom:10px">
              <b>'.$shipping_text.'</b></td>
              <td style="border-top:2px solid black;padding-top:10px;border-bottom:2px solid black;padding-bottom:10px">€  '.number_format($shipping_cost,2).'</td>
        </tr>
        <tr>
       <td colspan="6"></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Subtotaal</b></td>
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.number_format($subtotal,2).'</b></td>
        </tr>';
  
  
       $html .= '  <tr>
                      <td colspan="6"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Korting</td>
                      <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>- €  '.number_format($discountAmount,2).'</a></td>
                    </tr>';
       $html .= '  <tr>
                      <td colspan="6"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (excl. BTW)</td>
                      <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($gen_top,2).'</a></td>
                    </tr>';


 $html .= '        <tr>
          <td colspan="6"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen"><a>BTW (21%)</a></td>
    
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($tax_amount,2).'</a></td>
        </tr>
  <tr>
          <td colspan="6"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (incl. BTW)</td>
          <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($grand_total,2).'</a></td>
        </tr>';
}


Mage::log("13",null,"knm.txt");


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


echo $html;


$mpdf->WriteHTML($html);
$mpdf->shrink_tables_to_fit = 1;

if ($fark == 0){
    $footer_2 = "<div style='width:100%;border-top:2px solid black;font-size:10px;font-weight:bold;text-align:center'><b>Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn de Algemene Leveringsvoorwaarden Snellermedia B.V. van toepassing zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht.</b></div>";
    $mpdf->SetHTMLFooter($footer_2);
}

//$mpdf->Output();

//$mpdf->saveAs("1.pdf");
$mpdf->Output('../../media/pdf_snellermedia/snellermedia_order_'.$increment_id.'.pdf','F');

Mage::log("14",null,"knm.txt");




send_order_mail($increment_id,$order_customer_mail,$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$shipping_method,$country,
                $telephone,$billing_customer_name);





$emails = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess/infograticproductionprocess', Mage::app()->getStore());

$email_dizi = explode(",",$emails);

foreach($email_dizi as $email_d){
  Mage::log($email_d,null,"emaild.txt");
  
 send_order_mail($increment_id,$email_d,$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name);
}

sleep(2);



include "../dospaces/upload_pdf_snellermedia.php";


function send_order_mail($increment_id,$email,$name,$customer_name,$date,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name)
{
    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');
  
    $pdf_path = Mage::getBaseDir('base') . '/media/pdf_snellermedia/snellermedia_order_'.$increment_id.'.pdf';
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
    margin-left: 20px;">Snellermedia B.V.</a>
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
        <div width:100%><img src="https://snellermedia.ams3.digitaloceanspaces.com/html/skin/frontend/sneller/default/images/sneller-logo.png" /></div>';

    echo "1--".$email."<br>";

  
  $order_content = Mage::app()->getLayout()->createBlock('cms/block')->setBlockId('order_text_sneller')->toHtml();
  
    echo "2--".$email."<br>";
  
  
    $sirket_adi        = $shippingAddress->getCompany();  
    $adresi_ve_ev_no         = $shippingAddress->getStreet()[0];
    $posta_kodu      = $shippingAddress->getPostcode();
    $sehir_adi           = $shippingAddress->getCity();

    $customer_name = trim($shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname());


 
  
    $posta_kodu_sehir_adi = trim($posta_kodu." ".$sehir_adi);

    $base_url = Mage::getBaseUrl();
    $base_url = str_replace("index.php/","",$base_url); 

    $order_link = "https://snellermedia.nl/sales/order/view/order_id/".$order_id."/";
    $bestellingnummer_link = "<a href='".$order_link."'> ordernummer ".$increment_id."</a>";
  
    $my_account_link    = "<a href='".$order_link."'>Mijn Account</a>";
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
  
    $mailBody  .= $order_content;
    $store = Mage::app()->getStore();
    $store_name = 'Snellermedia B.V.';
 
  
    $subject = $store_name." - Onze ordernr.: ".$increment_id." jouw referentie: ".$reference;
  
    $subject = str_replace("'","''",$subject);
    $mailBody = str_replace("'","''",$mailBody);
  
  $d_c = date_control($increment_id);

  
 if ($d_c == "true")
{
        $model = Mage::getModel("emailsend/infograticemailsend");
        $model->setEmail($email);
        $model->setMailbody($mailBody);
        $model->setSubject($subject);
        $model->setIncrementId($increment_id); 
        $model->setPdfPath($pdf_path); 
        $model->setFilePath("order_".$increment_id);
        $model->setStat(1);
        $model->setTar(now());
        $model->setType(1);
        $snc = $model->save();
    
        $snc_id = $snc->id;
        $writeConnection->query("update infogratic_emailsend set storeid = 2 where id = ".$snc_id);

        //file_get_contents($base_url."emailsend/index/emailsend");
 }
        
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