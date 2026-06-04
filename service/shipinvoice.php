<?php
    
    $orderId = $_POST['order_id'];

    $b_user = trim($_POST["user"]);
    $b_pass = trim($_POST["pass"]);
    $b_ip = trim($_POST["ip"]);

    $a_username = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess60');
    $a_password = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess61');

    if ($b_user !== $a_username)
    {
      exit;  
    }

    if ($b_pass !== $a_password)
    {
      exit;  
    }


    


    $order=Mage::getModel('sales/order')->load($orderId);
    if($order->canInvoice())
    {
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