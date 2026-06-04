<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$increment_id = "1500000288";
    
    
    
$order = Mage::getModel('sales/order')->loadByIncrementId($increment_id);

$capture = Mage_Sales_Model_Order_Invoice::NOT_CAPTURE;
    /** @var Mage_Sales_Model_Order_Invoice $invoice */
    $invoice = Mage::getModel('sales/service_order', $order)->prepareInvoice();
    $invoice->setRequestedCaptureCase($capture);
    $invoice->register();

    $transaction = Mage::getModel('core/resource_transaction')
        ->addObject($invoice)
        ->addObject($invoice->getOrder());

    $transaction->save();

    $invoice->getOrder()->setIsInProcess(true);
$history = $invoice->getOrder()->addStatusHistoryComment(
    'Programmatically created invoice', true
);
$invoice->sendEmail(true);
$order->save();


?>
