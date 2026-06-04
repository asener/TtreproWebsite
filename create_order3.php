<?php




require 'app/bootstrap.php';  

use Magento\Framework\App\Bootstrap;  
use Magento\Framework\App\State;  
use Magento\Quote\Model\QuoteFactory;  
use Magento\Quote\Model\QuoteManagement;  

// Initialize Magento 2  
$bootstrap = Bootstrap::create(BP, $_SERVER);  
$obj = $bootstrap->getObjectManager();  

// Set the area code  
$state = $obj->get(State::class);  
$state->setAreaCode('frontend');  

// Load necessary models  
$quoteFactory = $obj->get(QuoteFactory::class);  
$quoteManagement = $obj->get(QuoteManagement::class);  

// Assume you already have a quote ID  
$quoteId = 60836; // Replace with your actual quote ID  
$quote = $quoteFactory->create()->load($quoteId);  

$billingAddress = $quote->getBillingAddress();  



$billingAddress->setFirstname('John')  
    ->setLastname('Doe')  
    ->setStreet(['123 Main St']) // Ensure this is valid  
    ->setCity('City Name')  
    ->setPostcode('12345') 
    ->setCompany('.')
    ->setCountryId('NL') // Use your country's ISO 3166-1 code  
    ->setRegion('State Name') // Region should match state/province in the selected country  
    ->setTelephone('1234567890')  
    ->setEmail('john.doe@example.com');  

$shippingAddress = $quote->getShippingAddress();  
$shippingAddress->setFirstname('John')  
    ->setLastname('Doe')  
    ->setStreet(['123 Main St']) // Ensure this is valid  
    ->setCity('City Name')  
    ->setPostcode('12345') 
    ->setCompany('.')
    ->setCountryId('NL') // Use your country's ISO 3166-1 code  
    ->setRegion('State Name') // Region should match state/province in the selected country  
    ->setTelephone('1234567890')  
    ->setEmail('john.doe@example.com')  
    ->setCollectShippingRates(true)  
    ->setShippingMethod('pickup_pickup');
    
 $shippingAddress->setCollectShippingRates(true)
    ->collectShippingRates()
    ->setShippingMethod('pickup_pickup'); //shipping method   

if (!$quote->getId()) {  
    die("Quote not found.");  
}  

// Convert quote to order  
try {  
    $order = $quoteManagement->submit($quote);  
    echo 'Order ID: ' . $order->getIncrementId();  
} catch (\Exception $e) {  
    echo 'Error creating order: ' . $e->getMessage();  
}  



?>