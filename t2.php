<?php

use Magento\Framework\App\Bootstrap;
use Magento\Customer\Model\Customer;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\UrlInterface;

require __DIR__ . '/app/bootstrap.php';

$params = $_SERVER;
$bootstrap = Bootstrap::create(BP, $params);

$object = $bootstrap->getObjectManager();


 $statecall = $object->get('Magento\Framework\App\State');
$statecall->setAreaCode('frontend');
            
            
            
$customerId = 6391; // Replace with the actual customer ID
$customer_email = "asener1980@gmail.com";

try {
    
    $websiteId = $object->get('Magento\Store\Model\StoreManagerInterface')->getStore()->getWebsiteId();
            $customerObj = $object->get('Magento\Customer\Model\Customer')->setWebsiteId($websiteId)->loadByEmail($customer_email);
            $customer = $object->create('Magento\Customer\Model\Session')->setCustomerAsLoggedIn($customerObj);
            
       $customerSession = $object->create('Magento\Customer\Model\Session');     

    
    
    
    $customerSession->regenerateId();
    $encryptor = $object->get(EncryptorInterface::class);
    $timestamp = time() + 86400; // One day validity
    $hash = $encryptor->hash(sprintf('%s-%s-%s', $customerSession->getSessionId(), $timestamp, $customerId));
    $url = $object->get(UrlInterface::class);
    $autologinUrl = $url->getUrl('autologin/index/index', ['hash' => $hash, 'timestamp' => $timestamp, 'customer_id' => $customerId]);
    echo $autologinUrl;
} catch (NoSuchEntityException $e) {
    echo "Customer not found";
}