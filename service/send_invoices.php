<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$srg = "select * from invoices_to_be_sent where increment_id = '2021004477'";
$result = $readConnection->fetchAll($srg); 

$mode = "real";
var_dump($result);


exit;
$base_url = Mage::getBaseUrl();

foreach ($result as $res)
{
    $increment_id = $res["increment_id"];
    $invoice_type = $res["invoice_type"];
    $id           = $res["id"];  
    $link = "";
  
    if ($invoice_type == 'invoice_pickup'){
      $link = $base_url."service/invoice_pickup.php?is=".$mode;
    }
    if ($invoice_type == 'invoice_dhl_manual' or $invoice_type == 'invoice_dhl'){
      $link = $base_url."service/invoice_dhl.php?is=".$mode;
    }
    if ($invoice_type == 'invoice_custom_manual'){
      $link = $base_url."service/invoice_custom.php?is=".$mode;
    }
      if ($invoice_type == 'invoice_custom'){
      $link = $base_url."service/invoice_custom.php?is=".$mode;
    }
  echo $link;
  //exit;
                         $ch = curl_init();
                   curl_setopt($ch, CURLOPT_URL,$link);
                   curl_setopt($ch, CURLOPT_POST, 1);
                   curl_setopt($ch, CURLOPT_POSTFIELDS,"iid=".$increment_id);
                   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                   curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE); 
                   $server_output = curl_exec($ch);
                   curl_close ($ch);
  
   if ($mode == 'real'){
      $update_srg = "update invoices_to_be_sent set stat = 'sended',send_tar = now() where id = ".$id;
      $writeConnection->query($update_srg); 
   }
    
  

}



?>