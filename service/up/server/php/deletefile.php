<?php
$sip = $_POST["sip"];
$qid = $_POST["qid"];
$filename = $_POST["filename"];


$server_path = $_SERVER["DOCUMENT_ROOT"];
require_once($server_path.'/app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$file_link = Mage::getBaseUrl()."media/order_upload/".$sip."/".$qid."/".$filename;


$delete_srg = "delete from infogratic_uploadfilelist where order_id = '".$sip."' and quote_id = '".$qid."' and file_link = '".$file_link."'";
$writeConnection->query($delete_srg);

notify_customer_add($qid,$file_link,$file_link);


function notify_customer_add($quote_id,$file_link,$thumbnail_file_link){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');

        $customer_srg = "select increment_id,customer_email, customer_firstname,customer_lastname from sales_flat_order where entity_id = (select t1.order_id from sales_flat_order_item as t1 where t1.quote_item_id = ".$quote_id.")"; 
        $customer_snc = $readConnection->fetchAll($customer_srg);

        Mage::log($customer_snc,null,"cus_snc.txt");


        if (count($customer_snc) > 0){
        	Mage::log("1",null,"cus_snc.txt");

            $order_id = $customer_snc[0]["increment_id"];
            Mage::log("2",null,"cus_snc.txt");

            $receiveName = $customer_snc[0]["customer_firstname"]." ".$customer_snc[0]["customer_lastname"];
            Mage::log("3",null,"cus_snc.txt");

            $receiveEmail = $customer_snc[0]["customer_email"];
            Mage::log("4",null,"cus_snc.txt");

            $file_name = explode("/", $file_name);

            Mage::log("5",null,"cus_snc.txt");

            $file_name = $file_name[count($file_name) - 1];

            Mage::log("6",null,"cus_snc.txt");

            $file_link = str_replace(' ', '%20', $file_link);

            send_add_email_action_email($order_id,$file_link,$thumbnail_file_link,$file_name,$receiveName,$receiveEmail);
            Mage::log("7",null,"cus_snc.txt");

            $email_copy = Mage::getStoreConfig('sales_email/order/copy_to', 0);
            Mage::log($email_copy,null,"cus_snc.txt");

            send_add_email_action_email($order_id,$file_link,$thumbnail_file_link,$file_name,$receiveName, $email_copy);
            Mage::log("9",null,"cus_snc.txt");


        } 






    }


  
 function send_add_email_action_email($order_id,$file_link,$thumbnail_file_link,$file_name,$receiveName,$receiveEmail){
        $templateId = "Send EMail Delete Attachment";

        $emailTemplate = Mage::getModel('core/email_template')->loadByCode($templateId);
        $vars = array('order_id' => $order_id,'file_link' => $file_link,'thumbnail_file_link' => $thumbnail_file_link,'file_name' => $file_name);
        $emailTemplate->getProcessedTemplate($vars);    
        $emailTemplate->setSenderEmail(Mage::getStoreConfig('trans_email/ident_general/email', 0));

        $emailTemplate->setSenderName(Mage::getStoreConfig('trans_email/ident_general/name', 0));
        $emailTemplate->send($receiveEmail,$receiveName, $vars);
    }


?>