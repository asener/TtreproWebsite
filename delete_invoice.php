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

    //$id = $_POST["id"];        

    $id = 45661;
    $order = $objectManager->create('Magento\Sales\Model\Order\Invoice')->load($id);
    $registry->register('isSecureArea','true');
    $order->delete();
    $registry->unregister('isSecureArea');
    
    echo $id.PHP_EOL;
    echo "invoice deleted".PHP_EOL;
    
    
    
   


?>