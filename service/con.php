<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$base_path = Mage::getBaseDir('base');


$kaynak_url = Mage::getBaseUrl(Mage_Core_Model_Store::URL_TYPE_MEDIA)."order_upload/0/3686/98b6056a-ac0f-4b13-a938-6dba04b0f8f3_za051w3b_HR__1_.pdf";
$hedef_url = $base_path."/media/order_upload/0/3686/thumbnail/98b6056a-ac0f-4b13-a938-6dba04b0f8f3_za051w3b_HR__1_.png";





$image = new Imagick($kaynak_url);
$image->setResolution( 300, 300 );
$image->setImageFormat( "png" );
$image->writeImage($hedef_url);



?>