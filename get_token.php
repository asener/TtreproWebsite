<?php
ini_set('error_reporting', E_ALL);
ini_set("display_errors", "1");

use Magento\Framework\App\Bootstrap;
require 'app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);
$objectManager = $bootstrap->getObjectManager();
$registry = $objectManager->get('Magento\Framework\Registry');
$state = $objectManager->get('Magento\Framework\App\State');

    $registry->register('isSecureArea','true');
    
$customerId = 6391; // Müşteri ID'si - Gerçek müşteri ID'si ile değiştirin  

$tokenModel = $objectManager->create(\Magento\Integration\Model\Oauth\TokenFactory::class)->create();  
$tokenModel->setCustomerId($customerId)  
    ->setType('access')  
    ->save();  
$customerToken = $tokenModel->getToken();  
echo $customerToken;
    $registry->unregister('isSecureArea');


?>