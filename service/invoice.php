<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$order_id = $_POST["iid"];
  
  $order=Mage::getModel('sales/order')->load($order_id);
#checkout order capable to create invoice
if($order->canInvoice()) {
    /**
     * Create invoice
     * The invoice will be in 'Pending' state
     */
    $invoiceId = Mage::getModel('sales/order_invoice_api')
                        ->create($order->getIncrementId(), array());
    $invoice = Mage::getModel('sales/order_invoice')
                        ->loadByIncrementId($invoiceId);
    /**
     * Pay invoice
     * i.e. the invoice state is now changed to 'Paid'
     */
    $invoice->capture()->save();
}

?>