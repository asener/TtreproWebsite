<?php
require_once  '../../vendor/autoload.php';
$increment_id = $_POST["iid"];

//$increment_id = "1500000399";
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

  $b_user = trim($_POST["user"]);
  $b_pass = trim($_POST["pass"]);
  $b_ip = trim($_POST["ip"]);

  $a_username = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess60');
  $a_password = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess61');

        $model = Mage::getModel("ipcontrol/infograticipcontrol");
        $model->setFunctionn("invoice_custom_manual.php");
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
	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');


include "create_snellermedia_invoice_pdf.php";
include "../dospaces/upload_pdf_snellermedia.php";
?>