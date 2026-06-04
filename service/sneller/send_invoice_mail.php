<?php

function send_invoice_mail($increment_id,$invoice_id,$email,$name,$customer_name,$date,$reference,$sirket_adi,$street,$posta_kodu_sehir,
                           $trackNumber,$postakodu,$order_id,$customer_name_2,$cms){
  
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
  
  
 
  
    $pdf_path = Mage::getBaseDir('base') . '/media/pdf_snellermedia/snellermedia_invoice_'.$invoice_id.'.pdf';
    $mail = new Zend_Mail('utf-8');

    $recipients = [];
    $recipients[] = $email;
    var_dump($recipients);
  $base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);

  $mailBody   = '<div width:100%>
  <img alt="Snellermedia" src="https://snellermedia.ams3.digitaloceanspaces.com/html/skin/frontend/sneller/default/images/sneller-logo.png">
  </div>';

  
  $order_content = Mage::app()->getLayout()->createBlock('cms/block')->setBlockId($cms)->toHtml();
  
  $order_content = str_replace("{customer_name}",$customer_name,$order_content);
  $order_content = str_replace("{leverdatum}",$tar2,$order_content);
  
  

  $order_link = "<a href='https://snellermedia.nl/sales/order/view/order_id/".$order_id."/'>".$increment_id."</a>";
  
  $order_content = str_replace("{ordernumm}",$order_link,$order_content);
  
  $invoice_link = "https://snellermedia.nl/media/pdf_snellermedia/snellermedia_invoice_".$invoice_id.".pdf";

  $invoice_link_str = "<a href='".$invoice_link."' target='_blank' download>Mijn Account</a>";
  $order_content = str_replace("{Mijn Snellermedia invoice}",$invoice_link_str,$order_content);
  
  $order_content = str_replace("{sirket adi}",$sirket_adi,$order_content);
  $order_content = str_replace("{isim soy isim}",$customer_name_2,$order_content);
  $order_content = str_replace("{adres ve numara}",$street,$order_content);
  $order_content = str_replace("{postkodu sehir NL}",$posta_kodu_sehir,$order_content);
  
  $track_link = "https://www.dhlparcel.nl/nl/volg-uw-zending?tc=".$trackNumber."&pc=".$postakodu;
  $track_link_str = "<a href='".$track_link."' target='_blank'>".$trackNumber."</a>";


  $order_content = str_replace("{dhl tt}",$track_link_str,$order_content);
  $mailBody  .= $order_content;
  
  echo $mailBody;
  
    $store = Mage::app()->getStore();
    $store_name = 'Snellermedia B.V.';
  
  
  $subject = $store_name." - Verzendbevestiging en factuur van onze ordernr.: ".$increment_id." jouw referentie : ".$reference;
  
      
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
    $writeConnection->query("update infogratic_emailsend set storeid = 2 where id = ".$snc_id);
}



?>