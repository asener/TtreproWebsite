<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

	  $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
	  $writeConnection = $resource->getConnection('core_write');

    $inc_id = $_POST["incid"]; 
    $inc_id = explode("_",$inc_id)[0];   

    $discount = (float)$_POST["ref"]; 

    $order = Mage::getModel('sales/order')->loadByIncrementId($inc_id);
    $grand_total = $order->getGrandTotal();
    $base_grand_total = $order->getBaseGrandTotal();

    $insert_srg = "insert into exact_que2 (typee,id,datee,discount) values (2,'".$inc_id."',now(),'".$discount."')";
    $writeConnection->query($insert_srg);

    if ($discount == 0)
    {
          $discount = $grand_total;
    }
    $refundToStoreCreditAmount = $discount;

    if (!$order->getId()) {
        $this->_fault('order_not_exists');
    }
    if (!$order->canCreditmemo()) {
        $this->_fault('cannot_create_creditmemo');
    }
    $data = array();
    $service = Mage::getModel('sales/service_order', $order);

    $creditmemo = $service->prepareCreditmemo($data);

      // refund to Store Credit
      if ($discount == 0) {
          // check if refund to Store Credit is available
          if ($order->getCustomerIsGuest()) {
              $this->_fault('cannot_refund_to_storecredit');
          }
          $refundToStoreCreditAmount = max(0,     min($creditmemo->getBaseCustomerBalanceReturnMax(), $refundToStoreCreditAmount)
          );



          if ($refundToStoreCreditAmount) {
              $refundToStoreCreditAmount = $creditmemo->getStore()->roundPrice($refundToStoreCreditAmount);
              $creditmemo->setBaseCustomerBalanceTotalRefunded($refundToStoreCreditAmount);
              $refundToStoreCreditAmount = $creditmemo->getStore()->roundPrice($refundToStoreCreditAmount*$order->getStoreToOrderRate()
          );




              // this field can be used by customer balance observer
              $creditmemo->setBsCustomerBalTotalRefunded($refundToStoreCreditAmount);
              // setting flag to make actual refund to customer balance after credit memo save
              $creditmemo->setCustomerBalanceRefundFlag(true);
          }
      }

      if ($discount > 0){
        $discount_ = $grand_total - $discount;
        $creditmemo->setBaseAdjustment($discount_ * -1);
        $creditmemo->setAdjustment($discount_ * -1);
        $creditmemo->setAdjustmentNegative($discount_);

        $grand_total = $grand_total - $discount;
        $base_grand_total = $base_grand_total - $discount;

        $creditmemo->setGrandTotal($discount);
        $creditmemo->setBaseGrandTotal($discount);
    }

//$creditmemo->setPaymentRefundDisallowed(true)->register();
// add comment to creditmemo
      if (!empty($comment)) {
          $creditmemo->addComment($comment, $notifyCustomer);
      }
      try {
          Mage::getModel('core/resource_transaction')
              ->addObject($creditmemo)
              ->addObject($order)
              ->save();
          // send email notification
         // $creditmemo->sendEmail($notifyCustomer, ($includeComment ? $comment : ''));
        
        $output = [];
        $output["status"] = "ok";
        $output["credit_invoice_id"] = $creditmemo->getIncrementId();
        
        $jsonData = Mage::helper('core')->jsonEncode($output);
        echo $jsonData;
        
      } catch (Mage_Core_Exception $e) {
        $output = [];
        $output["status"] = "fail";
        $output["msg"] = $e->getMessage();
        $jsonData = Mage::helper('core')->jsonEncode($output);
        echo $jsonData;
      }

     


    



?>