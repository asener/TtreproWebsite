<?php
use Magento\Framework\App\Bootstrap;
require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);

$objectManager = $bootstrap->getObjectManager();
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

// Load necessary classes
$quote = $objectManager->create('Magento\Quote\Model\Quote');
$quote->setStoreId(19); // Store ID

// Load customer by email
$customer = $objectManager->create('Magento\Customer\Model\Customer');
$customer->setWebsiteId(1); // Website ID
$customer->loadByEmail('info@snellermedia.nl'); // Customer email

// Assign customer to quote
$quote->assignCustomer($customer);

// Add products to quote
$productIds = array(1, 2); // Array of product IDs
$productQty = array(1, 1); // Array of product quantities

foreach ($productIds as $key => $productId) {
    $product = $objectManager->create('Magento\Catalog\Model\Product')->load($productId);
    $quote->addProduct($product, intval($productQty[$key]));
}

// Set shipping and billing address
$quote->getBillingAddress()->addData([
    'firstname' => 'John',
    'lastname' => 'Doe',
    'street' => '123 Main St',
    'city' => 'New York',
    'country_id' => 'US',
    'postcode' => '10001',
    'telephone' => '1234567890',
    'email' => 'customer@example.com'
]);

$quote->getShippingAddress()->addData([
    'firstname' => 'John',
    'lastname' => 'Doe',
    'street' => '123 Main St',
    'city' => 'New York',
    'country_id' => 'US',
    'postcode' => '10001',
    'telephone' => '1234567890',
    'email' => 'customer@example.com',
    'shipping_method' => 'flatrate_flatrate' // Shipping method code
]);

// Set payment method
$quote->getPayment()->importData(['method' => 'checkmo']); // Payment method code

// Collect totals
$quote->collectTotals()->save();

// Place order
$quoteManagement = $objectManager->create('Magento\Quote\Model\QuoteManagement');
$order = $quoteManagement->submit($quote);
$order->setEmailSent(0);
$order->save();

// Display order increment ID
echo "Order ID: " . $order->getIncrementId();

?>
