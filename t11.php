<?php
use Magento\Framework\App\Bootstrap; /** * If your external file is in root folder */ require __DIR__ . '/app/bootstrap.php'; /** * If your external file is NOT in root folder * Let's suppose, your file is inside a folder named 'xyz' * * And, let's suppose, your root directory path is * /var/www/html/magento2 */ // $rootDirectoryPath = '/var/www/html/magento2'; // require $rootDirectoryPath . '/app/bootstrap.php'; $params = $_SERVER; $bootstrap = Bootstrap::create(BP, $params); $obj = $bootstrap->getObjectManager();

$params = $_SERVER;

$bootstrap = Bootstrap::create(BP, $params);

//$obj = $bootstrap->getObjectManager();


$om = \Magento\Framework\App\ObjectManager::getInstance();
$state = $om->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');


$order = [
    'currency_id' => 'EURO',
    'email' => 'info@snellermedia.nl',
    'shipping_address' => ['firstname' => 'John',
        'lastname' => 'Green',
        'street' => 'xxxxxx',
        'city' => 'xxxxxxx',
        'country_id' => 'NL',
        'region' => 'xxxxx',
        'postcode' => '85001',
        'telephone' => '52556542',
        'fax' => '3242322556',
        'save_in_address_book' => 1],
    'items' => [
        ['product_id' => '2371', 'qty' => 1,'price' => 10.5]]
    ];
    
    
$create_order = $om->get('Alisener\Createorder\Helper\Data');
$create_order->createOrder($order);

?>