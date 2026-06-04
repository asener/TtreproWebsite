<?php
	require_once('../app/Mage.php'); //Path to Magento
	umask(0);
	Mage::app();

	send_image_action_email('1255','Ali Şener','asener1980@gmail.com');


     function send_add_email_action_email($order_id,$receiveName,$receiveEmail){
        $templateId = "Send EMail Add Attachment";

        $emailTemplate = Mage::getModel('core/email_template')->loadByCode($templateId);
        $vars = array('order_id' => $order_id,'file_link' => $file_link,'thumbnail_file_link' => $thumbnail_file_link,'file_name' => $file_name);
        $emailTemplate->getProcessedTemplate($vars);    
        $emailTemplate->setSenderEmail(Mage::getStoreConfig('trans_email/ident_general/email', 0));

        $emailTemplate->setSenderName(Mage::getStoreConfig('trans_email/ident_general/name', 0));
        $emailTemplate->send($receiveEmail,$receiveName, $vars);
    }





?>