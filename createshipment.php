<?php
use Magento\Framework\App\Bootstrap;
if ($_POST)
{
  if (isset($_POST["inc"]))
  {
   
    require __DIR__ . '/app/bootstrap.php';
     
    $params = $_SERVER;
     
    $bootstrap = Bootstrap::create(BP, $params);
    $objectManager = $bootstrap->getObjectManager();
     
    $state = $objectManager->get('Magento\Framework\App\State');
    $state->setAreaCode('frontend');
    
    //$order = $this->_objectManager->create('Magento\Sales\Model\Order')->loadByIncrementID($incrementid);

    // OR
    $order = $objectManager->create('Magento\Sales\Model\Order')->loadByAttribute('increment_id', $_POST["inc"]);


    //load by order 
    //$order = $this->_objectManager->create('Magento\Sales\Model\Order')->load('1');

    // Check if order can be shipped or has already shipped
    if (! $order->canShip()) 
    {
        //throw new \Magento\Framework\Exception\LocalizedException(__('You can\'t create an shipment.'));
    }

    // Initialize the order shipment object
    $convertOrder = $objectManager->create('Magento\Sales\Model\Convert\Order');
    $shipment = $convertOrder->toShipment($order);

    // Loop through order items
    foreach ($order->getAllItems() AS $orderItem) 
    {
        // Check if order item has qty to ship or is virtual
        if (! $orderItem->getQtyToShip() || $orderItem->getIsVirtual()) {
            continue;
        }
    
        $qtyShipped = $orderItem->getQtyToShip();
    
        // Create shipment item with qty
        $shipmentItem = $convertOrder->itemToShipmentItem($orderItem)->setQty($qtyShipped);
    
        // Add shipment item to shipment
        $shipment->addItem($shipmentItem);
    }

    // Register shipment
    $shipment->register();
    
    $shipment->getOrder()->setIsInProcess(true);
    
    try {
        // Save created shipment and order
        $shipment->save();
        $shipment->getOrder()->save();
    
        // Send email
        //$this->_objectManager->create('Magento\Shipping\Model\ShipmentNotifier')->notify($shipment);
    
        $shipment->save();
    } 
    catch (\Exception $e) 
    {
        throw new \Magento\Framework\Exception\LocalizedException(__($e->getMessage()));
    }
  
  }
    
}



?>