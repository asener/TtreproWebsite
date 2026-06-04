<?php
use Magento\Framework\App\Bootstrap;

require __DIR__ . "/app/bootstrap.php";

$bootstrap = Bootstrap::create(BP, $_SERVER);

$obj = $bootstrap->getObjectManager();

$appState = $obj->get("Magento\Framework\App\State");

$appState->setAreaCode("admin");

$resource = $obj->get("Magento\Framework\App\ResourceConnection");

$connection = $resource->getConnection();

$obj->get("Magento\Framework\Registry")->register("isSecureArea", true);

$customerId = "98495";

$customer = $obj->create(‘Magento\Customer\Model\ResourceModel\CustomerRepository’)->deleteById($customerId);

try {

echo "Deleted Customer for Id : " . $customerId;

} catch (Exception $e){

echo "Error for Id : ". $customerId . " " . $e->getMessage();

}
?>