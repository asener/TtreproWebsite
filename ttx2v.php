<?php

//$mysqlitt = new mysqli("localhost", "ttrepro12", "xhj6F5C4kNipsNem", "ttrepro12");
//$mysqli3 = new mysqli("195.201.203.24", "tcechcaawa", "w62hPDz5sz", "tcechcaawa");
//include("code/productionprocess/fetch.php");

use Magento\Framework\App\Bootstrap;
require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);

$objectManager = $bootstrap->getObjectManager();
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

  $resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
  $connection = $resource->getConnection();
  
// $increment_id = "2024007931";

$orderId = 46942; // ID of the order you want to duplicate
$sn_increment_id = $increment_id;

$order = $objectManager->create('Magento\Sales\Model\Order')->load($orderId);

if ($order->getId()) {
    $orderData = $order->getData();
    unset($orderData['entity_id']); // Remove the entity ID to create a new order
    unset($orderData['increment_id']);
   // unset($orderData['quote_id']);
    // Optionally, you can update some data if needed, like incrementing order number or adding a suffix to it
    // $orderData['increment_id'] = $orderData['increment_id'] . '_duplicate';

    $newOrder = $objectManager->create('Magento\Sales\Model\Order');
    $newOrder->setData($orderData);
    $newOrder->setStatus('pending')
             ->setState('new');
    $payment = $order->getPayment();
    $newOrder->setPayment($payment);
    $newOrder->save();



    echo "Order duplicated successfully. New Order ID: " . $newOrder->getId();
    $newOrderId = $newOrder->getId();
    
    
    $update_srg = "update sales_order set total_paid = 0,base_total_paid = 0 where entity_id = ".$newOrderId;
    $connection->query($update_srg);
    
   
    
    $update_srg = "update sales_order_grid set child_store_id = '".$sn_increment_id."'  where entity_id = ".$newOrderId;
    $connection->query($update_srg);
    
    
    $update_srg = "update sales_order_grid set created_at = NOW() where entity_id = ".$newOrderId;
    $connection->query($update_srg);
    
    $update_srg = "update sales_order set created_at = NOW() where entity_id = ".$newOrderId;
    $connection->query($update_srg);
    
    $update_srg = "update sales_order set updated_at = NOW() where entity_id = ".$newOrderId;
    $connection->query($update_srg);
    
    $update_srg = "update sales_order_grid set shipping_name  = '.' where entity_id = ".$newOrderId;
    $connection->query($update_srg);
    
    
    $update_srg = "update sales_order_grid set website_name  = 'Vlaggenactie' where entity_id = ".$newOrderId;
    $connection->query($update_srg);
    
    $update_srg = "update sales_order_grid set billing_name  = 'Vlaggenactie' where entity_id = ".$newOrderId;
    $connection->query($update_srg);
    
    
    
    include("ttx20_new_vlaggenactie.php");
    
    
    
} else {
    echo "Order not found.";
}
