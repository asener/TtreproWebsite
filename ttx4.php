<?php
use Magento\Framework\App\Bootstrap;
require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);

$objectManager = $bootstrap->getObjectManager();
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

$orderId = 46949; // ID of the order you want to duplicate

$order = $objectManager->create('Magento\Sales\Model\Order')->load($orderId);

if ($order->getId()) {
    $orderData = $order->getData();
    unset($orderData['entity_id']); // Remove the entity ID to create a new order

    // Optionally, you can update some data if needed, like incrementing order number or adding a suffix to it
    // $orderData['increment_id'] = $orderData['increment_id'] . '_duplicate';

    // Create a new quote
    $quoteFactory = $objectManager->get('Magento\Quote\Model\QuoteFactory');
    $quote = $quoteFactory->create();
    $quote->setStoreId($order->getStoreId());

    // Assign customer to the quote if applicable
    if ($order->getCustomerId()) {
        $customerRepository = $objectManager->get('Magento\Customer\Api\CustomerRepositoryInterface');
        $customer = $customerRepository->getById($order->getCustomerId());
        $quote->assignCustomer($customer);
    }

    // Add items from the original order to the quote
    foreach ($order->getAllVisibleItems() as $item) {
        $product = $objectManager->get('Magento\Catalog\Model\Product')->load($item->getProductId());
        $quote->addProduct($product, $item->getQtyOrdered());
    }

    $quote->collectTotals()->save();

    // Create a new order based on the quote
    $orderConverter = $objectManager->get('Magento\Quote\Model\Quote\ToOrder');
    $newOrder = $orderConverter->convert($quote);
    $newOrder->setData($orderData);

    // Set appropriate statuses and states for the new order
    $newOrder->setStatus('pending')
             ->setState('new');

    $newOrder->save();

    echo "Order duplicated successfully. New Order ID: " . $newOrder->getId();
} else {
    echo "Order not found.";
}
