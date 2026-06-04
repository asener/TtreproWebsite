<?php
require_once  '../vendor/autoload.php';
$increment_id = $_POST["iid"];

//$increment_id = "2021003606";



require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

try{


Mage::log($increment_id,null,"iknm2.txt");

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
echo $_GET["is"];

if (!isset($_GET["is"]))
{
  //revision baslangic
  $writeConnection = $resource->getConnection('core_write');
  $insert_srg       = "insert into invoices_to_be_sent (invoice_type,increment_id,tar,stat) values ('invoice_transmission','".$increment_id."',now(),'notsended')";
  $writeConnection->query($insert_srg);
  exit;
  //revisyon bitis
}

$reference_srg = "SELECT ref_no FROM sales_flat_order_grid  WHERE increment_id = '".$increment_id."'";
$reference = $readConnection->fetchOne($reference_srg);

$software_pms = (float)$readConnection->fetchOne("select digitalpms_total from sales_flat_order where increment_id = '".$increment_id."'");
$hardware_pms = (float)$readConnection->fetchOne("select hardpms_total from sales_flat_order where increment_id = '".$increment_id."'");

  Mage::log("trans",null,"hangi.txt");
if (strlen($software_pms) == 0)
{
    $software_pms = 0;
}
if (strlen($hardware_pms) == 0)
{
    $hardware_pms = 0;
} 

	
  $invoice_id_srg = "select increment_id from sales_flat_invoice_grid where order_increment_id = '".$increment_id."' limit 1";
  $invoice_id =  $readConnection->fetchOne($invoice_id_srg);

  $invoice_tarihi_srg = "select created_at from sales_flat_invoice_grid where order_increment_id = '".$increment_id."' limit 1";
  $tar1 =  $readConnection->fetchOne($invoice_tarihi_srg);

$base_path = Mage::getBaseDir('base');
$invoice_path = $base_path."/media/pdf/invoice_".$invoice_id.".pdf";

if (file_exists($invoice_path))
{
    unlink($invoice_path);
}

  $order_id_srg = "select entity_id from sales_flat_order where increment_id = '".$increment_id."'";
	$order_id = $readConnection->fetchOne($order_id_srg);

  $product_qty_srg = "select count(order_id)  from sales_flat_order_item  where order_id = ".$order_id;
  $product_qty =  $readConnection->fetchOne($product_qty_srg);


  $order = Mage::getModel('sales/order')->load($order_id);

  $discountAmount = (float)$order->getDiscountAmount() * -1;
  $subtotal = $order->getSubtotal();
  $shipping_amount =  $order->getShippingAmount();
  $gen_top  = $subtotal +  $shipping_amount - $discountAmount;

$trackNumber;
foreach ($order->getTracksCollection() as $track){
    $trackNumber = $track->getNumber();
}

if ($increment_id == "2021003022")
{
	$trackNumber = "T41345408000953001";
}


  
  $shipping_desc  = $order->getShippingDescription();
$shipping_desc = trim(explode("-",$shipping_desc)[0]);


  $order_customer_mail  = $order->getCustomerEmail();
  $customer_id          = $order->getCustomerId();
  $customer_name = $order->getCustomerName();

  $customer = Mage::getModel('customer/customer')->load($customer_id);
  $order_email = $customer->getInvoiceEmail();

  if (strpos($order_email,"@")){
      $order_customer_mail = $order_email;
  } 

  $tax_vat = $customer->getTaxvat();

  $days_to_invoice      = $customer->getDaysToInvoice(); 
  if (strlen($days_to_invoice) == 0){
    $days_to_invoice = 14;
  }



  $tar1 = date('d-m-Y', strtotime($tar1));
  $tar2 = date('d-m-Y', strtotime($tar1 . ' +'.$days_to_invoice.' day'));

  
  $client_id            = $customer->getClientId(); 

  $billingAddress = $order->getBillingAddress();
  $company        = $billingAddress->getCompany();  
  $street         = $billingAddress->getStreet()[0];


  $post_code      = $billingAddress->getPostcode();
  $city           = $billingAddress->getCity();
  $country_id           = $billingAddress->getCountry();


  $shippingAddress         = $order->getShippingAddress();
  $shipping_company        = $shippingAddress->getCompany();  
  $shipping_street         = $shippingAddress->getStreet()[0];
  $shipping_post_code      = $shippingAddress->getPostcode();
  $shipping_city           = $shippingAddress->getCity();
  $shipping_country_id     = $shippingAddress->getCountry();
  $shipping_telephone       = $shippingAddress->getTelephone();

  $customer_name_2 = trim($shippingAddress->getFirstname()." ".$shippingAddress->getLastname());

  $shipping_postakodu_sehir_ulke = $shipping_post_code." ".$shipping_city." ".$shipping_country_id;




   $posta_kodu_sehir = $post_code." ".$city." ".$country_id;
  
  $shipping_cost  = $order->getShippingAmount();
  $subtotal       = $order->getSubtotal();
  $tax_amount     = $order->getTaxAmount();
  $grand_total    = $order->getGrandTotal();

$subtotal = $subtotal + $shipping_cost;

$tarih_arr = [];



foreach ($order->getAllItems() as $item) {
      $product_name   = $item->getName();
      $product_sku    = $item->getSku();  
      $product_price  = number_format($item->getPrice(),2);  
      $qty            = (int)$item->getQtyOrdered(); 
      $row_total      = number_format($item->getRowTotal(),2) ;
}



$delivery_time = get_delivery_time ($increment_id,$readConnection);


$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);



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
	<div style="width:250px;float:left;font-size:10px">

    <img src="../skin/frontend/sm_market/default/images/yellow/logo.png" />

	  <br>
	  <br>
	  <br>
	  <strong><b style="font-size:12px">'.$company.'</b></strong>
	  <br>
	  <b style="font-size:12px">'.$street.'</b>
	  <br>
	  <b style="font-size:12px">'.$post_code.' '.$city.'</b>
	</div>
	<div style="width:230px;height:200px;float:right;font-size:10px">
			
      <b style="color:red">Bezoekadres: </b>
  <a>TT Repro BV, Molensteijn 5 D, 3454 PT De Meern</a>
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
  
	
	</div>
</div>

<div class="container" style="clear:both;margin-top:20px">
<div style="width:130px;margin:auto;font-weight:bold"><h3>Factuur</h3></div>
	
	<div style="float:left;width:220px">
		<table class="table" style="font-size:12px;overflow: wrap" autosize="1">
			<tr>
				<td>Factuurnummer</td>
        <td>:&nbsp;</td>
				<td>'.$invoice_id.'</td>
			</tr>
			
			<tr>
				<td>Factuurdatum</td>
        <td>:&nbsp;</td>
				<td>'.$tar1.'</td>
			</tr>
			
			<tr>
				<td>Vervaldatum</td>
        <td>:&nbsp;</td>
				<td>'.$tar2.'</td>
			</tr>
			
			<tr>
				<td>Debiteurnummer</td>
        <td>:&nbsp;</td>
				<td>'.$client_id.'</td>
			</tr>
		</table>
	</div>
		<div style="float:right;right:0;width:200px">
		<table class="table" style="font-size:12px;overflow: wrap" autosize="1">
			<tr>
				<td>Uw BTW-nummer</td>
        <td>:&nbsp;</td>
				<td>'.$tax_vat.'</td>
			</tr>
			
			<tr>
				<td>Ordernummer</td>
        <td>:&nbsp;</td>
				<td>'.$increment_id.'</td>
			</tr>
      
      <tr>
				<td>Jouw Referentie</td>
        <td>:&nbsp;</td>
				<td>'.$reference.'</td>
			</tr>
      
      
      
      
		</table>
	</div>
	
	</div>
<div class="container">
	<table class="table table-bordered" style="font-size:12px" cell-padding="10px">
		<thead>
      <tr>
				<th scope="col"  style="padding:10px;width:50px">Regel</th>
				<th scope="col"  style="padding:10px">Omschrijving</th>
				<th scope="col"  style="padding:10px">Ordernummer - referentie</th>
        <th scope="col"  style="padding:10px">Aantal</th>
        <th  scope="col" style="padding:10px">Totaalbedrag</th>
      </tr>
		</thead>
    <tbody>';
$k = 1;
foreach ($order->getAllItems() as $item) {
      $id             = $item->getId();
      $product_name   = $item->getName();
      $product_sku    = $item->getSku();  
      $product_price  = number_format($item->getPrice(),2);  
      $qty            = (int)$item->getQtyOrdered(); 
      $row_total      = number_format($item->getRowTotal(),2) ;
        $opts = $item->getProductOptions()["options"];
  $sizes = trim(get_sizes($opts));

    
  $quote_item_id =  $item->getQuoteItemId();
  
  $quote_srg = "select refstr from infogratic_refnumber where refnumber = ".$quote_item_id;
  $ref_per = $readConnection->fetchOne($quote_srg);

  if ($sizes == 'x'){
    
  }
  else
  {
    if (strlen($sizes) > 0)
    {
        $product_name = $product_name." - ".$sizes;
    }
  }

  
  
  $inc_text = "";
  if (strlen($ref_per) > 0){
    $inc_text = $increment_id. " - ".$ref_per;
    
  }
  else
  {
    $inc_text = $increment_id;
  }
  
 $html .= '<tr>
        <td style="padding:10px">'.$k.'</td>  
        <td style="padding:10px">'.$product_name.'</td>
        <td style="padding:10px">'.$inc_text.'</td>
        <td style="padding:10px">'.$qty.'</td>
        <td style="padding:10px;width:80px;text-align:right">€ '.$row_total.'</td>
      </tr>';
  $k++;
  
  
  
}
$shipping_text = $order->getShippingDescription();
$shipping_cost = $order->getShippingAmount();

 $html .=      '<tr>
        <td  style="padding:10px" colspan="4">'.$shipping_text.'</td>
        <td  style="padding:10px;width:80px;text-align:right">€ '.number_format($shipping_cost,2).'</td>
      </tr>';

      
      
 $html .=      '</tbody>
	</table>
</div>

<div class="container">
  <div style="width:260px;float:right;right:0">
    <table class="table table-bordered" style="font-size:12px" cell-padding="10px">
        <tbody>';


$tax_amount_str = "BTW";
if ($tax_amount > 0){
  $tax_amount_str = "BTW (21%)";
}
  
  Mage::log($gen_top,null,"hangi.txt");
  
  $gen_top = $gen_top + $software_pms + $hardware_pms;
    if ($shipping_country_id == "NL")
  {
    $tax_amount = $gen_top * 0.21;
  }
  
  
 Mage::log($gen_top,null,"hangi.txt");
if ($discountAmount == 0){
    if ($software_pms > 0)
    {
        $html .= '  <tr>
                      <td colspan="4"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Software Pms</td>
                      <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($software_pms,2).'</a></td>
                    </tr>';
    }
    if ($hardware_pms > 0)
    {
        $html .= '  <tr>
                      <td colspan="4"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Hardware Pms</td>
                      <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($hardware_pms,2).'</a></td>
                    </tr>';
    }  
  
    
  $grand_total = $gen_top + $tax_amount;
    //revizyon_alisener 28_12_2021
  
    $html .= '
        <tr>
       <td colspan="4"></td>
          <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Totaal (excl. BTW)</b></td>
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.number_format($gen_top,2).'</b></td>
        </tr>
        <tr>
          <td colspan="4"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen"><a>'.$tax_amount_str.'</a></td>
    
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($tax_amount,2).'</a></td>
        </tr>
  <tr>
          <td colspan="4"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (incl. BTW) </td>
          <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($grand_total,2).'</a></td>
        </tr>';
}

if ($discountAmount > 0)
{
  
       $html .= '<tr>
                      <td colspan="4"></td>
                      <td colspan="2" style="text-align:left;padding:5px;background-color:palegreen"><b>Subtotaal</b></td>
                      <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>€  '.number_format($subtotal,2).'</b></td>
        </tr>';
  
      if ($software_pms > 0)
      {
          $html .= '  <tr>
                      <td colspan="4"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Software Pms</td>
                      <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($software_pms,2).'</a></td>
                    </tr>';
      }
      if ($hardware_pms > 0)
      {
          $html .= '  <tr>
                      <td colspan="4"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Hardware Pms</td>
                      <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($hardware_pms,2).'</a></td>
                    </tr>';
          
      } 
  
       
  
       $html .= '  <tr>
                      <td colspan="4"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Korting</td>
                      <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>- €  '.number_format($discountAmount,2).'</a></td>
                    </tr>';
       $html .= '  <tr>
                      <td colspan="4"></td>
                      <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (excl. BTW)</td>
                      <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($gen_top,2).'</a></td>
                    </tr>';

$grand_total = $gen_top + $tax_amount;
    //revizyon_alisener 28_12_2021

 $html .= '        <tr>
          <td colspan="4"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen"><a>'.$tax_amount_str.'</a></td>
    
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($tax_amount,2).'</a></td>
        </tr>
  <tr>
          <td colspan="4"></td>
          <td colspan="2"  style="text-align:left;padding:5px;background-color:palegreen">Totaal (incl. BTW)</td>
          <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>€  '.number_format($grand_total,2).'</a></td>
        </tr>';
}
              $html .= '</tbody>
    </table>
  </div>
</div>

<footer style="position:fixed;bottom:0;width:100%">



</footer>

</body>
</html>
	
		
	';

echo $html;


$mpdf->WriteHTML($html);
$mpdf->shrink_tables_to_fit = 1;

//$mpdf->Output();

$footer = '<div style="font-size:12px;text-align: center;font-weight:bold"><b>Betaling binnen '.$days_to_invoice.' dagen, onder vermelding van factuur '.$invoice_id.' - en debiteurnummer '.$client_id.'</b></div><br><br>';
$footer_2 = "<div style='width:100%;border-top:2px solid black;font-size:10px;font-weight:bold;text-align:center'><b>Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn de Algemene Leveringsvoorwaarden TT Repro BV van toepassing zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht.</b></div>";
$mpdf->SetHTMLFooter($footer.$footer_2);

//$mpdf->saveAs("1.pdf");
$mpdf->Output('../media/pdf/invoice_'.$invoice_id.'.pdf','F');




//send_invoice_mail($increment_id,$invoice_id,$order_customer_mail,$name,$customer_name,$delivery_time);




//send_invoice_mail($increment_id,$invoice_id,$order_customer_mail,$name,$customer_name,$delivery_time,$reference,$company,$street,$posta_kodu_sehir,$trackNumber,$shipping_post_code,$order_id);
//send_invoice_mail($increment_id,$invoice_id,'fkaya@ttrepro.nl',$name,$customer_name,$delivery_time,$reference,$company,$street,$posta_kodu_sehir,$trackNumber,$shipping_post_code,$order_id);
    $emails = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess/infograticproductionprocess', Mage::app()->getStore());
    $email_dizi = explode(",",$emails);


if ($_GET["is"] == 'test')
{
      send_invoice_mail($increment_id,$invoice_id,'asener1980@gmail.com',$name,$customer_name,$delivery_time,$reference,$shipping_company,
                        $shipping_street,$shipping_postakodu_sehir_ulke,$trackNumber,$shipping_post_code,$order_id,$customer_name_2);
  
      send_invoice_mail($increment_id,$invoice_id,'ttreptest2@hotmail.com',$name,$customer_name,$delivery_time,$reference,$shipping_company,
                        $shipping_street,$shipping_postakodu_sehir_ulke,$trackNumber,$shipping_post_code,$order_id,$customer_name_2);

}
if ($_GET["is"] == 'real')
{
      send_invoice_mail($increment_id,$invoice_id,$order_customer_mail,$name,$customer_name,$delivery_time,$reference,
                        $shipping_company,$shipping_street,$shipping_postakodu_sehir_ulke,$trackNumber,$shipping_post_code,$order_id,$customer_name_2);

  foreach($email_dizi as $email_d){
      send_invoice_mail($increment_id,$invoice_id,$email_d,$name,$customer_name,$delivery_time,$reference,$shipping_company,$shipping_street,
                        $shipping_postakodu_sehir_ulke,$trackNumber,$shipping_post_code,$order_id,$customer_name_2);
    }
}



}

catch (Exception $e) {
    Mage::log($e->getMessage(),null,"transmission_hata.txt");
  
    
}







//include "dospaces/upload_pdf.php";




function send_invoice_mail($increment_id,$invoice_id,$email,$name,$customer_name,$date,$reference,$sirket_adi,$street,
                           $posta_kodu_sehir,$trackNumber,$postakodu,$order_id,$customer_name_2){
  
  
  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');
  
  

  $tar      =  date("d-m-Y", strtotime($date)); 
  $day_name =  date("l", strtotime($date));
  
  if ($day_name == 'Monday'){
    $day_name = 'Maandag';
  }
    if ($day_name == 'Tuesday'){
    $day_name = 'Dinsdag';
  }
    if ($day_name == 'Wednesday'){
    $day_name = 'Woensdag';
  }
    if ($day_name == 'Thursday'){
    $day_name = 'Donderdag';
  }
    if ($day_name == 'Friday'){
    $day_name = 'Vrijdag';
  }
      if ($day_name == 'Saturday'){
    $day_name = 'Zaterdag';
  }
      if ($day_name == 'Sunday'){
    $day_name = 'Zondag';
  }
  
  $tar2 = $day_name." ".$tar;
  
  
 
  
    $pdf_path = Mage::getBaseDir('base') . '/media/pdf/invoice_'.$invoice_id.'.pdf';
 
  
    $base_url = Mage::getBaseUrl();
    $base_url = str_replace("index.php/","",$base_url);

    $mailBody   = '<div style="width:100%"><img alt="Ttrepro Digital Printing" src="'.$base_url.'skin/frontend/sm_market/default/images/yellow/logo.png"></div>';


    $order_content = Mage::app()->getLayout()->createBlock('cms/block')->setBlockId('invoice_text_dhl')->toHtml();
  
  $order_content = str_replace("{customer_name}",$customer_name,$order_content);
  $order_content = str_replace("{leverdatum}",$tar2,$order_content);
  
  
  $order_link = '<a href="'.$base_url.'sales/order/view/order_id/'.$order_id.'/">'.$increment_id.'</a>';
  
  $order_content = str_replace("{ordernumm}",$order_link,$order_content);
  
  $invoice_link = $base_url.'media/pdf/invoice_'.$invoice_id.'.pdf';

  $invoice_link_str = '<a href="'.$invoice_link.'" target="_blank" download>Mijn TT Repro</a>';
  $order_content = str_replace("{Mijn TT Repro invoice}",$invoice_link_str,$order_content);
  
  $order_content = str_replace("{sirket adi}",$sirket_adi,$order_content);
  $order_content = str_replace("{isim soy isim}",$customer_name_2,$order_content);
  $order_content = str_replace("{adres ve numara}",$street,$order_content);
  $order_content = str_replace("{postkodu sehir NL}",$posta_kodu_sehir,$order_content);
  
  $postakodu = str_replace(" ","",$postakodu);
  
  
  $track_link = "https://mijnzending.nl/portal/index.php?view=tt/vAnoniem&zendingnummer=".$trackNumber."&postcode=".$postakodu;
  
  
  $track_link_str = '<a href="'.$track_link.'" target="_blank">'.$trackNumber.'</a>';
  
  //$track_link_str = '<a href="123" target="_blank">'.$trackNumber.'</a>';


  $order_content = str_replace("{dhl tt}",$track_link_str,$order_content);

  

  
  
  
   
  
  $mailBody  .= $order_content;
  
  echo $mailBody;

  
    $store = Mage::app()->getStore();
    $store_name = 'Ttrepro B.V.';
    
    $subject = $store_name." - Verzendbevestiging en factuur van onze ordernr.: ".$increment_id." jouw referentie : ".$reference;
  
    
    $subject = str_replace("'","''",$subject);
    $mailBody = str_replace("'","''",$mailBody);
  
    $model = Mage::getModel("emailsend/infograticemailsend");
    
    $model->setEmail($email);
    $model->setMailbody($mailBody);
    $model->setSubject($subject);
    $model->setIncrementId($increment_id); 
    $model->setPdfPath($pdf_path); 
    $model->setFilePath("invoice_".$invoice_id);
    $model->setStat(1);
    $model->setType(2);
    $model->setTar(now());
    $snc = $model->save();
    
    $snc_id = $snc->id;
    $writeConnection->query("update infogratic_emailsend set storeid = 1 where id = ".$snc_id);
    
    //file_get_contents("https://ttrepro.nl/emailsend/index/emailsend");
  
}

function get_sizes($options){
  $width;
  $length;
  $lengte;
  
  
  foreach ($options as $opt){
    $label = $opt["label"];
    $value = $opt["value"];
    
    if ($label == 'Breedte'){
      $width = $value."cm";
    }
    
    if ($label == 'Hoogte'){
      $length = $value."cm";
    }
    if ($label == 'Formaat'){
   
      $value = str_replace("cm","",$value);
      $bol = explode("x",$value);
      $width = $bol[0]."cm";
      $length = $bol[1]."cm";
    }
    if ($label == 'Lengte')
    {
      $lengte = $value;
    }
  }

  if (strlen($lengte) == 0){
    return $width." x ".$length;
  }
  else{
    return $lengte;
  }
  
  
}

function get_delivery_time ($increment_id,$readConnection){
  return $readConnection->fetchOne("SELECT delivery_time FROM sales_flat_order_grid WHERE increment_id = '".$increment_id."'");
}




?>