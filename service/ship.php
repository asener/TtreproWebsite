<?php
    Mage::app()->setCurrentStore(Mage_Core_Model_App::ADMIN_STORE_ID);
    $userModel = Mage::getModel('admin/user');
    $userModel->setUserId(0);
    
    
    //$orderId = $_POST['order_id'];
    $trackno = $_POST['tracking_no'];
    $carrier_code = 'dhl';
    $shipmentCarrierTitle = 'DHL Parcel';
    $customerEmailComments = "";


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


    
    
    
    
    $order = Mage::getModel('sales/order')->load($orderId);
    //$order = Mage::getModel('sales/order')->loadByIncrementId($orderIncrementId);
    $customer_name  = $order->getCustomerName();
    $customer_email = $order->getCustomerEmail();
    
    if (!$order->getId()) {
        Mage::throwException("Order does not exist, for the Shipment process to complete");
    }
    
    if ($order->canShip()) {
        try {
            
            $shipment = Mage::getModel('sales/service_order', $order)
            ->prepareShipment(_getItemQtys($order));
            
            $arrTracking = array(
                                 'carrier_code' => isset($carrier_code),
                                 'title' => isset($shipmentCarrierTitle),
                                 'number' => $trackno,
                                 );
            
            $track = Mage::getModel('sales/order_shipment_track')->addData($arrTracking);
            $shipment->addTrack($track);
            
            // Register Shipment
            $shipment->register();
            
            // Save the Shipment
            _saveShipment($shipment, $order, $customerEmailComments);
            
            // Finally, Save the Order
            _saveOrder($order);
            
            if ($send_email == 'false'){
                echo "custom mail gönder başlangıç";
                sendCustomshipmail($customer_name,$customer_email);
                 echo "custom mail gönder bitiş";
            }
            
            
            
            echo "The order no" .$orderId. "has been shipped";
        } catch (Exception $e) {
            throw $e;
        }
    }
    else{
        echo "cant ship";
    }
    
    /**
     * Get the Quantities shipped for the Order, based on an item-level
     * This method can also be modified, to have the Partial Shipment functionality in place
     *
     * @param $order Mage_Sales_Model_Order
     * @return array
     */
    function _getItemQtys(Mage_Sales_Model_Order $order)
    {
        $qty = array();
        
        foreach ($order->getAllItems() as $_eachItem) {
            if ($_eachItem->getParentItemId()) {
                $qty[$_eachItem->getParentItemId()] = $_eachItem->getQtyOrdered();
            } else {
                $qty[$_eachItem->getId()] = $_eachItem->getQtyOrdered();
            }
        }
        
        return $qty;
    }
    
    function _saveShipment(Mage_Sales_Model_Order_Shipment $shipment, Mage_Sales_Model_Order $order, $customerEmailComments = '')
    {
        $shipment->getOrder()->setIsInProcess(true);
        $transactionSave = Mage::getModel('core/resource_transaction')
        ->addObject($shipment)
        ->addObject($order)
        ->save();
        
        $emailSentStatus = $shipment->getData('email_sent');
        $ship_data = $shipment->getOrder()->getData();
        $customerEmail = $ship_data['customer_email'];
        
        if (!is_null($customerEmail) && !$emailSentStatus) {
            $shipment->sendEmail(true, $customerEmailComments);
            $shipment->setEmailSent(true);
        }
        
        return $this;
    }
    function _saveOrder(Mage_Sales_Model_Order $order)
    {
        $order->setData('state', Mage_Sales_Model_Order::STATE_COMPLETE);
        $order->setData('status', Mage_Sales_Model_Order::STATE_COMPLETE);
        
        $order->save();
        
        return $this;
    }
    
    function sendCustomshipmail($customer_name,$customer_email){
        $templateId = 15;
        // Set sender information
        $senderName = Mage::getStoreConfig('trans_email/ident_support/name');
        $senderEmail = Mage::getStoreConfig('trans_email/ident_support/email');
        $sender = array('name' => $senderName,
                        'email' => $senderEmail);
        
        // Set recepient information
        $recepientEmail = $customer_email;
        $recepientName  = $customer_name;
        
        // Get Store ID
        $storeId = Mage::app()->getStore()->getId();
        
        // Set variables that can be used in email template
        $vars = array();
        
        $translate  = Mage::getSingleton('core/translate');
        
        // Send Transactional Email
        Mage::getModel('core/email_template')->sendTransactional($templateId, $sender, $recepientEmail, $recepientName, $vars, $storeId);
        
        $translate->setTranslateInline(true);
    }
    
    
    
    
    
    ?>
