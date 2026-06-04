<?php

ini_set('error_reporting', E_ALL);
ini_set("display_errors", "1");

use Magento\Framework\App\Bootstrap;
require 'app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);
$objectManager = $bootstrap->getObjectManager();
$registry = $objectManager->get('Magento\Framework\Registry');
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

    $id =   734;      
    
    //$id = $_POST["id"];
    $order = $objectManager->create('\Magento\Sales\Api\Data\CreditmemoInterface')->load($id);
    $registry->register('isSecureArea','true');
    $order->delete();
    $registry->unregister('isSecureArea');
    
    echo $id.PHP_EOL;
    echo "creditmemo deleted".PHP_EOL;


?>