<?php
	require_once('../../app/Mage.php'); //Path to Magento
	umask(0);
	Mage::app();

	$sip = $_POST["sip"];
	$qid = $_POST["qid"];

	$writeConnection = Mage::getSingleton('core/resource')->getConnection('core_write');
	$update_srg = "update infogratic_uploadfilelist set status = 1 where order_id = '".$sip."' and quote_id = '".$qid."'";
	$writeConnection->query($update_srg);

    notify_customer_add($qid);

	function notify_customer_add($quote_id){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');

        $customer_srg = "select increment_id,customer_email, customer_firstname,customer_lastname from sales_flat_order where entity_id = (select t1.order_id from sales_flat_order_item as t1 where t1.quote_item_id = ".$quote_id.")"; 
        $customer_snc = $readConnection->fetchAll($customer_srg);

        


        if (count($customer_snc) > 0){
        	$order_id = $customer_snc[0]["increment_id"];
            $receiveName = $customer_snc[0]["customer_firstname"]." ".$customer_snc[0]["customer_lastname"];
            $receiveEmail = $customer_snc[0]["customer_email"];


            send_add_email_action_email($order_id,$receiveName,$receiveEmail);
            
            $email_copy = Mage::getStoreConfig('sales_email/order/copy_to', 0);
            
            send_add_email_action_email($order_id,$receiveName, $email_copy);
    

        } 






    }


  
 function send_add_email_action_email($order_id,$receiveName,$receiveEmail){
        $templateId = "Order File Printing Accepted";

        $emailTemplate = Mage::getModel('core/email_template')->loadByCode($templateId);
        $vars = array('order_id' => $order_id);
        $emailTemplate->getProcessedTemplate($vars);    
        $emailTemplate->setSenderEmail(Mage::getStoreConfig('trans_email/ident_general/email', 0));

        $emailTemplate->setSenderName(Mage::getStoreConfig('trans_email/ident_general/name', 0));
        $emailTemplate->send($receiveEmail,$receiveName, $vars);
    }





?>