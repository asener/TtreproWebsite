<?php
exit;
require dirname(__FILE__) . '/app/bootstrap.php';
$bootstrap = \Magento\Framework\App\Bootstrap::create(BP, $_SERVER);
require dirname(__FILE__) . '/abstract.php';

class Getapp extends AbstractApp
{

    public function run()
    {

    	// Your order ID here
    	$orderIncrementId = '20022008291';

        $this->_objectManager->get('Magento\Framework\Registry')
            ->register('isSecureArea', true);

        $orders = $this->_objectManager->create('\Magento\Sales\Model\Order');
        
        $order = $orders->loadByIncrementId($orderIncrementId);


		// Initialize the order shipment object
		$convertOrder = $this->_objectManager->create('Magento\Sales\Model\Convert\Order');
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

		$track = $this->_objectManager->create('\Magento\Sales\Model\Order\Shipment\TrackFactory')->create();
		$track->setNumber('1111111111');
        $track->setCarrierCode('transmission');
        $track->setTitle('Shipment Tracking Number');
        $track->setDescription("Description");
        $track->setUrl('http://www.fedex.com/whatesfds');
        $shipment->addTrack($track);

		$shipment->register();
		$shipment->getOrder()->setIsInProcess(true);

	    // Save created shipment and order
	    $shipment->save();
	    $shipment->getOrder()->save();

		$this->_objectManager->create('Magento\Shipping\Model\ShipmentNotifier')->notify($shipment);

		$shipment->save();

    }
}



/** @var \Magento\Framework\App\Http $app */
$app = $bootstrap->createApplication('Getapp');
$bootstrap->run($app);