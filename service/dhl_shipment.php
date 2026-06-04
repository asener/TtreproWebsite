<?php
require_once  '../vendor/autoload.php';

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$increment_id = $_POST["incid"];

$order = Mage::getModel('sales/order')->loadByIncrementId($increment_id);
$trackNumber;
foreach ($order->getTracksCollection() as $track){
    $trackNumber = $track->getNumber();
}

$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);



$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');
	$order_id_srg = "select entity_id from sales_flat_order where increment_id = '".$increment_id."'";
	$order_id = $readConnection->fetchOne($order_id_srg);


   
  $reference_srg = "SELECT ifnull(group_concat(ref_no),'') FROM sales_flat_order_grid  WHERE increment_id = '".$increment_id."'";
  $reference = $readConnection->fetchOne($reference_srg);
$order = Mage::getModel('sales/order')->load($order_id);

  $order_created_at     = $order->getCreatedAt();
  $order_created_at2 = date("d-m-Y h:i:sa", strtotime($order_created_at));
  $order_created_at3 = date("d-m-Y", strtotime($order_created_at));
  
  $shipping_desc  = $order->getShippingDescription();
  $shipping_desc = trim(explode("-",$shipping_desc)[0]);

  $shipment_id_srg = "SELECT increment_id FROM sales_flat_shipment_grid WHERE order_increment_id = '".$increment_id."'";
  $shipment_id = $readConnection->fetchOne($shipment_id_srg);

  $order_customer_mail  = $order->getCustomerEmail();
  $customer_id          = $order->getCustomerId();

  $name = 'Ttrepro B.V.';

  $customer = Mage::getModel('customer/customer')->load($customer_id);

  $client_id            = $customer->getClientId(); 

  $shippingAddress = $order->getShippingAddress();
  $company        = $shippingAddress->getCompany();  
  $street         = $shippingAddress->getStreet()[0];
  $post_code      = $shippingAddress->getPostcode();
  $city           = $shippingAddress->getCity();

  $customer_name = trim($shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname());
  
  $shipping_cost  = $order->getShippingAmount();
  $subtotal       = $order->getSubtotal();
$subtotal = $subtotal + $shipping_cost;
  $tax_amount     = $order->getTaxAmount();
  $grand_total    = $order->getGrandTotal();

$tarih_arr = [];
foreach ($order->getAllItems() as $item) {
      $product_name   = $item->getName();
      $product_sku    = $item->getSku();  
      $product_price  = number_format($item->getPrice(),2);  
      $qty            = (int)$item->getQtyOrdered(); 
      $row_total      = number_format($qty  * $product_price,2) ;
  $opts = $item->getProductOptions();

  $options_str = "";


  
  
  foreach ($opts as $opt){
      foreach ($opt as $op){
           $opt_label = $op["label"];
           $opt_value = $op["value"];
        
        if ($opt_label == 'leverdatum'){
          $tarih_val = trim(explode(" ",$opt_value)[1]);
          $tarih_arr[] = $tarih_val;
        }
      }
    
  }
}

usort($tarih_arr, function($a, $b) {
    $dateTimestamp1 = strtotime($a);
    $dateTimestamp2 = strtotime($b);

    return $dateTimestamp1 < $dateTimestamp2 ? -1: 1;
});

$delivery_time = $tarih_arr[0];
    
    $custom_shipment_content = Mage::app()->getLayout()->createBlock('cms/block')->setBlockId('dhl_shipment')->toHtml();
  
    $sirket_adi        = $shippingAddress->getCompany();  
    $adresi_ve_ev_no         = $shippingAddress->getStreet()[0];
    $posta_kodu      = $shippingAddress->getPostcode();
    $sehir_adi           = $shippingAddress->getCity();

  $customer_name = trim($shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname());


 
  
    $posta_kodu_sehir_adi = trim($posta_kodu." ".$sehir_adi);

  
    $order_link = $base_url."sales/order/view/order_id/".$order_id."/";

    $bestellingnummer_link = "<a href='".$order_link."'> ordernummer ".$increment_id."</a>";
  
    $my_account_link    = "<a href='".$order_link."'>Mijn account</a>";
    $bestelstatus_link  = "<a href='".$order_link."'>Bekijk je bestelstatus</a>";
  
    $custom_shipment_content = str_replace("{customer_name}",$customer_name,$order_content);
    $custom_shipment_content = str_replace("{date}",$date,$order_content);
    $custom_shipment_content = str_replace("{bestellingnummer}",$bestellingnummer_link,$order_content);
    $custom_shipment_content = str_replace("{Mijn account}",$my_account_link,$order_content);
    $custom_shipment_content = str_replace("{Bekijk je bestelstatus}",$bestelstatus_link,$order_content);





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
                    	<div style="width:250px;height:200px;float:left">
                            <img src="'.$base_url.'skin/frontend/sm_market/default/images/yellow/logo.png" />

                            <br>
                            <br>

                            <strong style="font-weight:bold">VERZENDING</strong>
                            <br>
                            <br>
                            <b style="font-size:11px">'.$order_created_at2.'</b>
                            <br>
                            <br>
    
                            <table class="table" style="font-size:11px">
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
                                    </tr>

                                    <tr>
                                        <td>Account</td>
                                        <td>:</td>
                                        <td>'.$order_customer_mail.'</td>
                                    </tr>
                                </tbody>
                            </table>
    
    
                          <strong style="font-weight:bold">Bezorgadres</strong>

                           <br>
                           <br>
                              <strong style="font-size:11px">'.$company.'</strong>
                              <br>
                              <b style="font-size:11px">'.$street.'</b>
                              <br>
                              <b style="font-size:11px">'.$post_code.' '.$city.'</b>
                            </div>
                            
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
                            </div>
	              </div>
                
                <div class="conatiner">'.$custom_shipment_content.'</div>
            </body>
      </html>';

$mpdf->WriteHTML($html);
$mpdf->SetFooter('Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn van toepassing de Algemene Leveringsvoorwaarden TT Repro BV zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht. ');
$mpdf->Output('../media/pdf/shipment_'.$increment_id.'.pdf','F');

send_ship_mail($increment_id,$order_customer_mail,$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$custom_shipment_content,$shipment_id);
send_ship_mail($increment_id,'fkaya@ttrepro.nl',$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$custom_shipment_content,$shipment_id);


function send_ship_mail($increment_id,$email,$name,$customer_name,$date,$shippingAddress,$order_id,$reference,$custom_shipment_content,$shipment_id){
    $pdf_path = Mage::getBaseDir('base') . '/media/pdf/order_'.$increment_id.'.pdf';
  
    $mailBody = '<div width:100%><img alt="Ttrepro Digital Printing" src="'.$base_url.'skin/frontend/sm_market/default/images/yellow/logo.png"></div>';

  
    $mailBody  .= $custom_shipment_content;
  
    $store = Mage::app()->getStore();
    $store_name = 'Ttrepro B.V.';
  
  
    $subject = $store_name." - Verzending # ".$shipment_id." van bestelling # ".$increment_id;

    
        $email_type = get_customer_email_type($email);
    if ($email_type == 'gmail')
    {
        send_local_mail($email,$increment_id,$subject,$mailBody,$pdf_path);
    }  
    else if ($email_type == 'hotmail'){
        //send_local_mail($email,$increment_id,$subject,$mailBody,$pdf_path);
        send_smtp_email($email,$mailBody,$subject,$increment_id,$pdf_path);
    }
    else if ($email_type == 'outlook'){
        //send_local_mail($email,$increment_id,$subject,$mailBody,$pdf_path);
        send_smtp_email($email,$mailBody,$subject,$increment_id,$pdf_path);
    }
    else
    {
        send_smtp_email($email,$mailBody,$subject,$increment_id,$pdf_path);
    }
}

//begin

  function get_customer_email_type($email){
    $email_a = explode("@",$email);
    $email_domain = $email_a[1];
    return trim(explode(".",$email_domain)[0]);
}





function send_local_mail($email,$invoice_id,$subject,$mailBody,$pdf_path)
{
    $mail = new Zend_Mail('utf-8');
  
    $recipients = [];
    $recipients[] = $email;
  
  
    $attachment = file_get_contents($pdf_path);
    $mail->setBodyHtml($mailBody)
        ->setSubject($subject)
        ->addTo($recipients)
    ->setFrom(Mage::getStoreConfig('trans_email/ident_general/email'), $name);
  
    $mail->createAttachment(
        $attachment,
        Zend_Mime::TYPE_OCTETSTREAM,
        Zend_Mime::DISPOSITION_ATTACHMENT,
        Zend_Mime::ENCODING_BASE64,
        'order_'.$invoice_id.'.pdf'
    );
  
      try {
        $mail->send();
      
    } catch (Exception $e) {
      echo $e->getMessage();
        Mage::logException($e);
    }
  
}
function send_smtp_email($email,$message_content,$subject,$invoice_id,$attachment_loc){
  
  
        $class_loc = Mage::getBaseDir()."/service/email/class.phpmailer.php"; 
      require($class_loc);
     
      $model = Mage::getModel("emailsend/infograticemailsend");

      
      $store = Mage::app()->getStore();
      try{

          $mail = new PHPMailer();
          //$mail->IsSMTP();
          $mail->SMTPDebug = 1; // hata ayiklama: 1 = hata ve mesaj, 2 = sadece mesaj
          $mail->SMTPAuth = true;
          $mail->SMTPSecure = 'ssl'; // Güvenli baglanti icin ssl normal baglanti icin tls
          $mail->Host = Mage::getStoreConfig('smtppro/general/smtp_host', $store);// "185.182.56.221"; // Mail sunucusuna ismi
          $mail->Port = Mage::getStoreConfig('smtppro/general/smtp_port', $store);//465; // Gucenli baglanti icin 465 Normal baglanti icin 587
          
          $mail->SetLanguage("tr", "phpmailer/language");
          $mail->CharSet  ="utf-8";
          $mail->CharSet = 'UTF-8';
         // $mail->Encoding = 'base64';
          $mail->Encoding = 'quoted-printable';
          $mail->Username = Mage::getStoreConfig('smtppro/general/smtp_username', $store);//"info@tttrepro.nl"; // Mail adresimizin kullanicı adi
          $mail->Password = Mage::getStoreConfig('smtppro/general/smtp_password', $store);//"GuleGule0123!"; // Mail adresimizin sifresi
          $mail->SetFrom("info@tttrepro.nl", "Ttrepro B.V. "); // Mail attigimizda gorulecek ismimiz
          $mail->AddAddress($email); // Maili gonderecegimiz kisi yani alici
          $mail->Subject = $subject;//"Mesaj Basligi"; // Konu basligi
          Mage::log($message_content,null,"ma1.txt");  
          
        //$message_content = html_entity_decode($message_content);
         Mage::log($message_content,null,"ma1.txt");
       // $message_content = str_replace("&","",$message_content);
          
          Mage::log($message_content,null,"message.txt");
           $mail->msgHTML($message_content);
          //$mail->Body = $message_content;//"Mesaj icerigi"; // Mailin icerigi
          $mail->IsHTML(true);
        
          //$mail->AltBody = strip_tags($message_content);
          
          if (strlen($attachment_loc) > 0){
              $mail->addAttachment($attachment_loc);  
          }
        
        
          if(!$mail->Send()){
              $model->setType($type);
              $model->setIncrementId($invoice_id);
              $model->setTar(now());
              $model->setMessage($mail->ErrorInfo);
              $model->setStat(1);
              $model->save();
            
            
          } else {
              $model->setType($type);
              $model->setIncrementId($invoice_id);
              $model->setTar(now());
              $model->setStat(0);
              $model->save();
          }
      }
      catch(Exception $e)
      { 
          $error =  $e->getMessage();
              $model->setType($type);
              $model->setIncrementId($invoice_id);
              $model->setTar(now());
              $model->setMessage($error);
              $model->setStat(1);
              $model->save();
      }
    }



//end





?>