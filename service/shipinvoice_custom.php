<?php
    require_once '../app/Mage.php';
    umask(0);
    
    Mage::app()->setCurrentStore(Mage_Core_Model_App::ADMIN_STORE_ID);
    $userModel = Mage::getModel('admin/user');
    $userModel->setUserId(0);

    $orderId = $_POST['order_id'];

    $order=Mage::getModel('sales/order')->load($orderId);
    if($order->canInvoice()){
            $invoice = Mage::getModel('sales/service_order', $order)->prepareInvoice();
            if (!$invoice->getTotalQty()) {
                Mage::throwException(Mage::helper('core')->__('Cannot create an invoice without products.'));
            }
            $invoice->setRequestedCaptureCase(Mage_Sales_Model_Order_Invoice::CAPTURE_ONLINE);
            $invoice->register();
            $transactionSave = Mage::getModel('core/resource_transaction')
            ->addObject($invoice)
            ->addObject($invoice->getOrder());
            $transactionSave->save();


            $invoice->getOrder()->setIsInProcess(true);
            $history = $invoice->getOrder()->addStatusHistoryComment('Programmatically created invoice', true);
            $invoice->sendEmail(true, '');
            $order->save();
    }


?>
