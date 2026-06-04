<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();



$cmsPage = Mage::getModel('cms/page')->load("about-magento-demo-store",'identifier');
$content =  $cmsPage->getContent();

$content = str_replace('media url="',Mage::getBaseUrl(Mage_Core_Model_Store::URL_TYPE_MEDIA),$content); 
$content = str_replace("{{","",$content);

 var_dump($content);

?>