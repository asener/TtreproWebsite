<?php

namespace Alisener\Filterpaymentmethod\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Customer\Model\Session as CustomerSession;

class PaymentMethodAvailable implements ObserverInterface
{
 
    
    public function execute(Observer $observer)
    {
        // you can replace "custom_ship" with your required payment method code
        $payment_method = $observer->getEvent()->getMethodInstance()->getCode();
        
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $customerSession = $objectManager->create('Magento\Customer\Model\Session');
        $customer_id = $customerSession->getCustomer()->getId();

        $customer = $observer->getEvent()->getCustomer();
       // $customerId = $this->customerSession->getCustomerId();
        //$attributeValue = $customer->getCustomAttributesValue('customer_canpaywithmollie');
        //$attributeValue = $customer->getId();
        
        
    
        
        
        if($observer->getEvent()->getMethodInstance()->getCode()=="mollie_methods_creditcard"){
            $checkResult = $observer->getEvent()->getResult();
            $checkResult->setData('is_available', false); 
        }
    }
}