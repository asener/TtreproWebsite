
<?php
use Magento\Framework\App\Bootstrap;

require __DIR__ . '/app/bootstrap.php';
//$bootstrap = \Magento\Framework\App\Bootstrap::create(BP, $_SERVER);
$params = $_SERVER;
$bootstrap = Bootstrap::create(BP, $params);
$objectManager = $bootstrap->getObjectManager();
    
    
//require dirname(__FILE__) . '/abstract.php';
     	// Your order ID here
    $orderIncrementId = $_POST["inc"];
    
    $tracking_number = $_POST["tracking"];
    $method          = $_POST["method"];
    $postcode        = $_POST["postcode"];
    
    $kargo_link = "";
    if ($method == "customshipping_customshipping")
    {
        $kargo_link = "https://api.trans-mission.nl/tt/".$tracking_number."/".$postcode;
    }
    
    
  
   

    //$objectManager->get('Magento\Framework\Registry')->register('isSecureArea', true);
    
    $state = $objectManager->get('Magento\Framework\App\State');
    $state->setAreaCode('frontend');


    $orders = $objectManager->create('\Magento\Sales\Model\Order');
    $order = $orders->loadByIncrementId($orderIncrementId);


		// Initialize the order shipment object
		$convertOrder = $objectManager->create('Magento\Sales\Model\Convert\Order');
		$shipment = $convertOrder->toShipment($order);


		// Loop through order items
		foreach ($order->getAllItems() AS $orderItem) {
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

		$track = $objectManager->create('\Magento\Sales\Model\Order\Shipment\TrackFactory')->create();
		$track->setNumber($tracking_number);
    $track->setCarrierCode($method);
    $track->setTitle('Shipment Tracking Number');
    $track->setDescription($kargo_link);
    $track->setUrl($kargo_link);
    $shipment->addTrack($track);

		$shipment->register();
		$shipment->getOrder()->setIsInProcess(true);

	    // Save created shipment and order
	    $shipment->save();
	    $shipment->getOrder()->save();

		//$this->_objectManager->create('Magento\Shipping\Model\ShipmentNotifier')->notify($shipment);

		$shipment->save();



?>