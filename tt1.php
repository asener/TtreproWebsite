<?php

$customer_id = 6391;
$product_id = 2456;

use Magento\Framework\App\Bootstrap;
require __DIR__ . '/app/bootstrap.php';

// Change directory to the root of Magento installation
$params = $_SERVER;
$bootstrap = Bootstrap::create(BP, $params);

// Set the Object Manager instance
$objectManager = $bootstrap->getObjectManager();

// Load necessary classes
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

// Load cart and product model
$cart = $objectManager->get('\Magento\Checkout\Model\Cart');
$productFactory = $objectManager->get('\Magento\Catalog\Model\ProductFactory');
$orderService = $objectManager->get('\Magento\Sales\Model\Service\OrderService');

// Initialize store
$storeId = 19; // Replace 1 with your store ID
$storeManager = $objectManager->get('\Magento\Store\Model\StoreManagerInterface');
$storeManager->setCurrentStore(19);




$quote = $cart->getQuote();





// Set customer data (optional)
$quote->setCustomerId($customer_id); // Replace 1 with the customer ID
$quote->setCustomerEmail('asener1980@gmail.com'); // Replace with customer email

// Add products to the cart

$product = $productFactory->create()->load($product_id);
$quote->addProduct($product, 1); // Add 1 quantity of the product

// Set shipping and billing address
$quote->getBillingAddress()->addData(['firstname' => 'John', 'lastname' => 'Doe', 'street' => 'Street Name', 'city' => 'City', 'postcode' => '12345', 'telephone' => '1234567890', 'country_id' => 'NL']);
$quote->getShippingAddress()->addData(['firstname' => 'John', 'lastname' => 'Doe', 'street' => 'Street Name', 'city' => 'City', 'postcode' => '12345', 'telephone' => '1234567890', 'country_id' => 'NL']);

// Set shipping method
$shippingAddress = $quote->getShippingAddress();
$shippingAddress->setCollectShippingRates(true)->
                    collectShippingRates()->
                    setShippingMethod('pickup_pickup');


$quote->setPaymentMethod('banktransfer'); //payment method

$quote->setInventoryProcessed(false);


//exit;                    

// Set payment method
$quote->getPayment()->importData(['method' => 'banktransfer']);

// Save quote
$quote->collectTotals()->save();

// Submit the quote and create the order
$order = $orderService->prepare($quote);
$order->setState("new"); // Set order state
$order->setStatus("pending"); // Set order status
$order->save();

// Add comment to the order history
$order->addStatusToHistory($order->getStatus(), 'Order placed programmatically', true);

// Place the order
$quote->setIsActive(false);
$quote->save();
$objectManager->get('Magento\Quote\Model\QuoteManagement')->submit($quote);
$quote->setIsActive(false)->save();

echo "Order created successfully. Order ID: " . $order->getIncrementId();


?>
