<?php
require_once  '../vendor/autoload.php';

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$increment_id = trim($_POST["oid"]);
//$increment_id = '2019002165';

  $b_user = trim($_POST["user"]);
  $b_pass = trim($_POST["pass"]);
  $b_ip = trim($_POST["ip"]);

  $a_username = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess60');
  $a_password = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess61');

        $model = Mage::getModel("ipcontrol/infograticipcontrol");
        $model->setFunctionn("order_manual_invoice.php");
        $model->setIpp($b_ip);
        $model->setUsername($b_user);
        $model->setPass($b_pass); 
        $model->setTar(now()); 
        $model->setOrderId($increment_id);
        $model->save();




                
  if ($b_user !== $a_username)
  {
      exit;  
  }

  if ($b_pass !== $a_password)
  {
      exit;  
  }





$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);


$base_path = Mage::getBaseDir('base');
$order_path = $base_path."/media/pdf/order_".$increment_id.".pdf";

if (file_exists($order_path))
{
    unlink($order_path);
}



Mage::log($increment_id,null,"inc.txt");


$base_path = Mage::getBaseDir('base');
$order_path = $base_path."/media/pdf/order_".$increment_id.".pdf";

if (file_exists($order_path))
{
    unlink($order_path);
}



$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');


// increment id ile reference i alacağız ttrepro revizyon
$customer_id_srg = "SELECT  customer_id FROM sales_flat_order WHERE increment_id = '".$increment_id."'";
$customer_id = $readConnection->fetchOne($customer_id_srg);


$customer_note_srg = "SELECT customer_note FROM sales_flat_order WHERE increment_id = '".$increment_id."'";
$customer_note     = $readConnection->fetchOne($customer_note_srg);



$reference_srg = "select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'";

$referen = $readConnection->fetchOne($reference_srg);

  $referen = str_replace(","," , ",$referen);

$day2_srg = "select `day` from sales_flat_order_grid where increment_id = '".$increment_id."'";
$day2 = $readConnection->fetchOne($day2_srg);

  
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

      $order_delivery_time = $order_created_at3;
      $extra =  $day; 


      $holidays = $readConnection->fetchCol("SELECT tarih FROM holiday_time");


        $tatil_gun = ["Sat", "Sun"];
         $tarih ;  


        for ($i = 1  ;$i < 20;$i++){
            $day_before = date( 'Y-m-d', strtotime( $order_delivery_time . ' +'.$i.' day' ) );
            $dayname = date('D', strtotime($day_before));
            if (!in_array($day_before,$holidays) && !in_array($dayname,$tatil_gun)){
                $order_delivery_time = $day_before;
                $tarih = date("Y-m-d", strtotime($order_delivery_time));
                break;
            }

      }


    $tarih = date( 'Y-m-d', strtotime( $tarih . ' +'.($day2 - 1).' day' ) ); 

           for ($i = 0 ;$i < 20;$i++){
            $day_before = date( 'Y-m-d', strtotime( $tarih . ' +'.$i.' day' ) );
            $dayname = date('D', strtotime($day_before));
            if (!in_array($day_before,$holidays) && !in_array($dayname,$tatil_gun)){
                $tarih = $day_before;
                $tarih = date("d-m-Y", strtotime($tarih));
                break;
            }

      }   


  
  $shipping_desc  = $order->getShippingDescription();
  $shipping_desc = trim(explode("-",$shipping_desc)[0]);


  $shipping_method =  $order->getShippingMethod();


  $order_customer_mail  = $order->getCustomerEmail();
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
$subtotal = $subtotal + $shipping_cost;
  $tax_amount     = $order->getTaxAmount();
  $grand_total    = $order->getGrandTotal();
  
  $delivery_time = $order_created_at3;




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
    $html .= '<img src="'.$base_url.'skin/frontend/sm_market/default/images/yellow/logo.png" /><br>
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
                <td>'.$referen.'</td>
            </tr>
            
            <tr>
                <td>Orderdatum</td>
                <td>:</td>
                <td>'.$order_created_at3.'</td>
            </tr>
            
            <tr>
                <td>Verzenddatum</td>
                <td>:</td>
                <td>'.$tarih.'</td>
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
                <td>'.$order_customer_mail.'</td>
            </tr>';
   
       } 




  $html .= '                
                  
        </tbody>
    </table>
    
    
    
    
    
<strong style="font-weight:bold">Bezorgadres</strong>
 
 <br>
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
$urun_sayisi = count($order->getAllItems());


foreach ($order->getAllItems() as $item) {
      $id             = $item->getId();
      $product_name   = $item->getName();
      $product_sku    = $item->getSku();  
      $product_price  = number_format($item->getPrice(),2);  
      $qty            = (int)$item->getQtyOrdered(); 
      $row_total      = number_format($item->getRowTotal(),2) ;

  
      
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
  
  
  $html .= '       <tr>
            <td style="padding:10px;border-top:2px solid gray">'.$knm.'-'.$product_qty.'</td>
            <td style="padding:10px;border-top:2px solid gray">'.$ref_per.'</td>
            <td style="padding:10px;border-top:2px solid gray" colspan="4">  <a>'.$product_name.'</a>
                  <br><br>
                  <br>';
  $knm++;
  $thumbnail_srg = "select thumbnail_file_link from infogratic_uploadfilelist where quote_id = (select quote_item_id from sales_flat_order_item where item_id = ".$id.")";
  $thumbnail = $readConnection->fetchOne($thumbnail_srg);
  
  if (strlen($thumbnail) > 0){
     $html .=  '<img src="'.$thumbnail.'" style="max-width:400px;max-height:250px" />';
  }
                  
  $html .= '            
            </td>
            <td style="padding:10px;border-top:2px solid gray">'.$qty.'</td>
            
            <td style="padding:10px;border-top:2px solid gray"><a> €  '.$product_price.'</a><a1>&nbsp;p/s</a1></td>
            <td style="padding:10px;border-top:2px solid gray;text-align:right">€  '.$row_total.'</td>
        
        </tr>';

  
    }
       

        $knm++;
$shipping_description = $order->getShippingDescription();
$shipping_amount      = $order->getShippingAmount();



$html .= '<tr>
              <td colspan="8" style="padding:10px;border-top:2px solid gray;border-bottom:2px solid gray;text-align:left"><b>'.$shipping_description.'</b></td>
              <td style="padding:10px;border-top:2px solid gray;border-bottom:2px solid gray;text-align:right"><b>€ '.number_format($shipping_amount,2).'</b></td>    
              
          </tr>';


//$html .= '<tr><td colspan="9" style="border-top:2px solid gray"></td></tr>';
        

if ($discountAmount == 0){
    $html .= '
        <tr>
       <td colspan="6"></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen;"><b>Totaal (excl. BTW)</b></td>
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right;"><b>€  '.number_format($subtotal,2).'</b></td>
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

if ($discountAmount > 0)
{
  
    $html .= '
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
</html>
	
		
	';


echo $html;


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
 send_order_mail($increment_id,$email_d,$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name);
}

include "dospaces/upload_pdf.php";




function send_order_mail($increment_id,$email,$name,$customer_name,$date,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name){
  
    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');
  
  
    $pdf_path = Mage::getBaseDir('base') . '/media/pdf/order_'.$increment_id.'.pdf';
    $mail = new Zend_Mail('utf-8');

    $recipients = [];
    $recipients[] = $email;
    var_dump($recipients);

$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);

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
   
   $order_content = Mage::app()->getLayout()->createBlock('cms/block')->setBlockId('cms_block_for_manual_order')->toHtml();;
  
  
    $sirket_adi        = $shippingAddress->getCompany();  
    $adresi_ve_ev_no         = $shippingAddress->getStreet()[0];
    $posta_kodu      = $shippingAddress->getPostcode();
    $sehir_adi           = $shippingAddress->getCity();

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
  
  $mailBody  .= $order_content;
  
  echo $mailBody;
  
    $store = Mage::app()->getStore();
    $store_name = 'Ttrepro B.V.';
  
  
    $subject = $store_name." - Onze ordernr.: ".$increment_id." jouw referentie: ".$reference;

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