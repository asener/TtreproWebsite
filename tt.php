<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use Magento\Framework\App\Bootstrap;
require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);

$obj = $bootstrap->getObjectManager();



$cart = $obj->get('\Magento\Checkout\Model\Cart'); 
$cart_id=$cart->getQuote()->getId();
echo $cart_id;
exit;

?>