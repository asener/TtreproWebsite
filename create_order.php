<?php

include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");

$inc = $_POST["inc"];

//$inc = 100004930;
use Magento\Framework\App\Bootstrap; /** * If your external file is in root folder */ require __DIR__ . '/app/bootstrap.php'; /** * If your external file is NOT in root folder * Let's suppose, your file is inside a folder named 'xyz' * * And, let's suppose, your root directory path is * /var/www/html/magento2 */ // $rootDirectoryPath = '/var/www/html/magento2'; // require $rootDirectoryPath . '/app/bootstrap.php'; $params = $_SERVER; $bootstrap = Bootstrap::create(BP, $params); $obj = $bootstrap->getObjectManager();

$params = $_SERVER;

$bootstrap = Bootstrap::create(BP, $params);

$obj = $bootstrap->getObjectManager();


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

    
    //$base_url = $_SERVER["SERVER_NAME"];
    
    $context = stream_context_create(array('ssl'=>array(
    'verify_peer' => false, 
    "verify_peer_name"=>false
    )));

libxml_set_streams_context($context);


  $xml_link = "https://ttrepro.nl/service/order_list.php?inc=".$inc;
  $xml = simplexml_load_file($xml_link);
  

  
  $order  = $xml->order;
  
  $subtotal               = $order->subtotal;
  $base_grand_total       = $order->base_grand_total;
  $base_shipping_amount   = $order->base_shipping_amount;
  $shipping_description   = $order->shipping_description;
  $state                  = $order->state;
  $status                 = $order->status;
  $base_tax_amount        = $order->base_tax_amount;
  $order_id               = $order->order_id;
  $increment_id           = $order->increment_id;
  $email                  = $order->email;
  $billing_address        = $order->billing_address;
  
  $billing_prefix                 = $billing_address->prefix;
  $billing_firstname              = $billing_address->firstname;
  $billing_lastname               = $billing_address->lastname;
  $billing_company                = $billing_address->company;
  $billing_city                   = $billing_address->city;
  $billing_country_id             = (string)$billing_address->country_id;
  $billing_postcode               = $billing_address->postcode;
  $billing_telephone              = $billing_address->telephone;
  $billing_street                 = $billing_address->street;
  
  
  $shipping_address                = $order->shipping_address;
  $shipping_prefix                 = $shipping_address->prefix;
  $shipping_firstname              = $shipping_address->firstname;
  $shipping_lastname               = $shipping_address->lastname;
  $shipping_company                = $shipping_address->company;
  $shipping_city                   = $shipping_address->city;
  $shipping_country_id             = (string)$shipping_address->country_id;
  $shipping_postcode               = $shipping_address->postcode;
  $shipping_telephone              = $shipping_address->telephone;
  $shipping_street                 = $shipping_address->street;
  
  $products               = $order->products;
  $products = $products->product;
  
  $products_array = [];
  foreach ($products as $product)
  {
    $qty = (int)$product->qty_ordered;
    
    $new_array = [];
    $new_array["product_id"] = 2371;
    $new_array["qty"] = $qty;
    
    $products_array[] = $new_array;
  }  
  

 



//exit;


$orderData =[
    'currency_id'  => 'EUR',
    'email'        => 'asener1980@gmail.com', //buyer email id
    'shipping_address' =>[
        'firstname'    => $shipping_firstname, //address Details
        'lastname'     => $shipping_lastname,
        'street' => $shipping_street,
        'city' => $shipping_city,
        'country_id' => $shipping_country_id,
        //'region' => 'Arizona',
        'postcode' => $shipping_postcode,
        'telephone' => $shipping_telephone,
        //'fax' => '3245845623',
        'save_in_address_book' => 0
    ],
     'billing_address' =>[
        'firstname'    => $billing_firstname, //address Details
        'lastname'     => $billing_lastname,
        'street' => $billing_street,
        'city' => $billing_city,
        'country_id' => $billing_country_id,
        //'region' => 'Arizona',
        'postcode' => $billing_postcode,
        'telephone' => $billing_telephone,
        //'fax' => '3245845623',
        'save_in_address_book' => 0
    ],
    'items'=> //[
        //array of product which order you want to create
        //['product_id'=>'2371','qty'=>1],
        //['product_id'=>'2371','qty'=>2]
    //]
    $products_array
];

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
$cart = $cartRepositoryInterface->get($cart->getId());
$order_id = $cartManagementInterface->placeOrder($cart->getId());

echo $order_id." olusturuldu".PHP_EOL;

$up1 = "update sales_order set increment_id  = '".$inc."' where entity_id = ".$order_id;
$up2 = "update sales_order_grid set increment_id  = '".$inc."' where entity_id = ".$order_id;

$mysqli->query($up1);
$mysqli->query($up2);

echo "increment_id revize edildi".PHP_EOL;


?>