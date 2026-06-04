<?php  

use Magento\Framework\App\Bootstrap;  
use Magento\Framework\App\ObjectManager;  
use Magento\Customer\Model\Session;  
use Magento\Framework\UrlInterface;  
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\CustomerTokenServiceInterface;  

// Magento'nun önyükleme dosyasını dahil et  
require __DIR__ . '/app/bootstrap.php';  

// ObjectManager'ı oluştur  
$bootstrap = Bootstrap::create(BP, $_SERVER);  
$objectManager = $bootstrap->getObjectManager();  

// Magento'nun durumunu ayarlayın (frontend)  
$state = $objectManager->get('Magento\Framework\App\State');  
$state->setAreaCode('frontend');  




// Get the customer token service  
$customerTokenService = \Magento\Framework\App\ObjectManager::getInstance()->get(CustomerTokenServiceInterface::class);  

// Generate a customer token  
$customerToken = $customerTokenService->createCustomerToken(6391);  

// Create a login link with the token  
$loginUrl = 'https://example.com/customer/account/login/';  
$tokenParam = '?token=' . $customerToken;  
$loginLink = $loginUrl . $tokenParam;  

echo $loginLink;  
?> 