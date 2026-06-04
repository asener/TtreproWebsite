<?php
    require_once '../app/Mage.php';
    umask(0);
    
Mage::log("3",null,"knmx.txt");

    Mage::app()->setCurrentStore(Mage_Core_Model_App::ADMIN_STORE_ID);
    $userModel = Mage::getModel('admin/user');
    $userModel->setUserId(0);
    $orderId = $_POST['order_id'];
    $trackno = $_POST['tracking_no'];
    $carrier_code = $_POST['carrier_code'];
    $shipmentCarrierTitle = $_POST['ship_title'];
    $customerEmailComments = $_POST['comment'];

    
   $order = Mage::getModel('sales/order')->load($orderId);
   $increment_id =  $order->getIncrementId();
   $store_id     = $order->getStoreId(); 


       $b_user = trim($_POST["user"]);
       $b_pass = trim($_POST["pass"]);
       $b_ip = trim($_POST["ip"]);

        $a_username = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess60');
        $a_password = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess61');

        $model = Mage::getModel("ipcontrol/infograticipcontrol");
        $model->setFunctionn("shippickup.php");
        $model->setIpp($b_ip);
        $model->setUsername($b_user);
        $model->setPass($b_pass); 
        $model->setTar(now()); 
        $model->setOrderId($increment_id);
        $model->save();




                
  if ($b_user !== $a_username)
  {
      exit;  
  }

  if ($b_pass !== $a_password)
  {
      exit;  
  }




    //$order = Mage::getModel('sales/order')->loadByIncrementId($orderIncrementId);
    $customer_name  = $order->getCustomerName();
    $customer_email = $order->getCustomerEmail();
    
    if (!$order->getId()) {
        Mage::throwException("Order does not exist, for the Shipment process to complete");
    }
    
    if ($order->canShip()) {
        try {
            echo "can ship";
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
 
            Mage::log("invoice_custom a gidecek",null,"iknm2.txt");
            
            
            echo "The order no" .$orderId. "has been shipped";

          $base_url = Mage::getBaseUrl();
          $base_url = str_replace("index.php/","",$base_url);
          
          Mage::log($store_id,null,"iknm2.txt");
          
         if ($store_id == "15")
         {
             Mage::log("15",null,"iknm2.txt");
            $link = $base_url."service/invoice_pickup.php?is=real";
         }
       
          if ($store_id == "16")
         {
              Mage::log("16",null,"iknm2.txt");
            $link = $base_url."service/sneller/invoice_sneller_pickup.php?is=real";
         }   
          
          
          
          
          
          
          
          
          //altif edildi
          $link = str_replace("/shippickup.php","", $link);
          
            Mage::log($link,null,"iknm20.txt");
          
          

          $ch = curl_init();
          curl_setopt($ch, CURLOPT_URL,$link);
          curl_setopt($ch, CURLOPT_POST, 1);
          curl_setopt($ch, CURLOPT_POSTFIELDS,"iid=".$increment_id);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
          curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
          
          $server_output = curl_exec($ch);
          curl_close ($ch);
          
          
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

        
        $ship_id = $shipment->getIncrementId();
        
        
        Mage::log($ship_data,null,"send2.txt");
        
        $customerEmail = $ship_data['customer_email'];
        $customerFirstname  = $ship_data['customer_firstname'];
        $customerLastname   = $ship_data['customer_lastname'];
        $increment_id       = $ship_data['increment_id'];
        
        
        $customerName = trim($customerFirstname." ".$customerLastname);
        
        
        if (!is_null($customerEmail) && !$emailSentStatus) {
            //$shipment->sendEmail(true, $customerEmailComments);
           // $shipment->setEmailSent(true);
            
        
            
           /* $templateId = "New custom ship";
            
            $emailTemplate = Mage::getModel('core/email_template')->loadByCode($templateId);
            $vars = array('order_increment_id' => $increment_id,
                          'shipment_increment_id' => $ship_id,
                          'store_getFrontendName' => 'TTrepro Digital Printing','customer_name' => $customerName);
            $emailTemplate->getProcessedTemplate($vars);
            $emailTemplate->setSenderEmail(Mage::getStoreConfig('trans_email/ident_general/email', 0));
            
            $emailTemplate->setSenderName(Mage::getStoreConfig('trans_email/ident_general/name', 0));
            $emailTemplate->send($customerEmail,$customerName, $vars);*/
        
        
        
        
        
        }
        
        
        
        //return $this;
    }
    function _saveOrder(Mage_Sales_Model_Order $order)
    {
        $order->setData('state', Mage_Sales_Model_Order::STATE_COMPLETE);
        $order->setData('status', Mage_Sales_Model_Order::STATE_COMPLETE);
        
        $order->save();
        
        //return $this;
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
