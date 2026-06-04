<?php
use Magento\Framework\App\Bootstrap;
require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);
$objectManager = $bootstrap->getObjectManager();

$customerId = 102772	;
$customer = $objectManager->create('Magento\Customer\Model\Customer')->load($customerId);
$customer->delete();

echo "Customer deleted successfully!";



?>