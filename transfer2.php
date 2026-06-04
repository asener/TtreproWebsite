<?php 

include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");

$update_srg = "update quote set is_active = 0 where customer_id = 6625";
$mysqli->query($update_srg);

$update_srg = "update quote SET store_id = 19 WHERE store_id <> 19";
$mysqli->query($update_srg);


use Magento\Framework\App\Bootstrap; 
require __DIR__ . '/app/bootstrap.php'; 

$params = $_SERVER;

$bootstrap = Bootstrap::create(BP, $params);
$obj = \Magento\Framework\App\ObjectManager::getInstance();

$state = $obj->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

$om = \Magento\Framework\App\ObjectManager::getInstance();
$storeManager = $om->get('Psr\Log\LoggerInterface');
$storeManager->info('Magecomp Log');

$storeManager=$om->get('Magento\Store\Model\StoreManagerInterface');
$product=$om->get('Magento\Catalog\Model\Product');
$quote=$om->get('Magento\Quote\Model\QuoteFactory');
$quoteManagement=$om->get('Magento\Quote\Model\QuoteManagement');
$customerFactory=$om->get('Magento\Customer\Model\CustomerFactory');
$customerRepository=$om->get('Magento\Customer\Api\CustomerRepositoryInterface');
$orderService=$om->get('Magento\Sales\Model\Service\OrderService');
$cart=$om->get('Magento\Checkout\Model\Cart');
$productFactory=$om->get('Magento\Catalog\Model\ProductFactory');
$cartRepositoryInterface = $om->get('Magento\Quote\Api\CartRepositoryInterface');
$cartManagementInterface = $om->get('Magento\Quote\Api\CartManagementInterface');

$orderData =[
    'currency_id'  => 'EURO',
    'email'        => 'asener1980xxxxx4@gmail.com', //buyer email id
    'shipping_address' =>[
        'firstname'    => 'test', //address Details
        'lastname'     => 'test',
        'street' => 'Main Street',
        'city' => 'Pheonix',
        'country_id' => 'NL',
        'region' => 'Arizona',
        'postcode' => '85001',
        'telephone' => '823322565',
        'fax' => '3245845623',
        'company' => 'test',
        'save_in_address_book' => 0
    ],
    'items'=> [
        //array of product which order you want to create
        ['product_id'=>'2371','qty'=>2]
    ]
];

var_dump($orderData);


$store=$storeManager->getStore();
$websiteId =$storeManager->getStore()->getWebsiteId();
$customer=$customerFactory->create();
$customer->setWebsiteId($websiteId);
$customer->loadByEmail($orderData['email']);// load customet by email address
if(!$customer->getEntityId()){
    //If not avilable then create this customer
    $customer->setWebsiteId($websiteId)
        ->setStore($store)
        ->setFirstname($orderData['shipping_address']['firstname'])
        ->setLastname($orderData['shipping_address']['lastname'])
        ->setEmail($orderData['email'])
        ->setPassword($orderData['email']);
    $customer->save();
}
$cart_id = $cartManagementInterface->createEmptyCart();
$cart = $cartRepositoryInterface->get($cart_id);

$cart->setStore($store);

// if you have already had the buyer id, you can load customer directly
$customer= $customerRepository->getById($customer->getEntityId());
$cart->setCurrency();
$cart->assignCustomer($customer); //Assign quote to customer

//add items in quote
foreach($orderData['items'] as $item){
    $product = $productFactory->create()->load($item['product_id']);
    $cart->addProduct(
        $product,
        intval($item['qty'])
    );
}

//Set Address to quote
//$quote->getBillingAddress()->addData($orderData['shipping_address']);
$cart->getBillingAddress()->addData($orderData['shipping_address']);
//$quote->getShippingAddress()->addData($orderData['shipping_address']);
$cart->getShippingAddress()->addData($orderData['shipping_address']);

/*$this->shippingRate
    ->setCode('freeshipping_freeshipping')
    ->getPrice(1);
*/
$shippingAddress = $cart->getShippingAddress();

$shippingAddress->setCollectShippingRates(true)
    ->collectShippingRates()
    ->setShippingMethod('pickup_pickup'); //shipping method

$cart->setPaymentMethod('banktransfer'); //payment method

$cart->setInventoryProcessed(false);

// Set sales order payment
$cart->getPayment()->importData(['method' => 'banktransfer']);

// Collect total and save
$cart->collectTotals();

// Submit the quote and create the order
$cart->save();
echo "100----".time().PHP_EOL;

$cart_id = $cart->getId();
echo "1000----".time().PHP_EOL;

echo "cart id : ".$cart_id.PHP_EOL;


$cart = $cartRepositoryInterface->get($cart->getId());
$quoteManagement->submit($cart);


//$order_id = $cartManagementInterface->placeOrder($cart_id);
echo "101-----".time().PHP_EOL;

echo "Orde Created";