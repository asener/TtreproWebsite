<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

echo date_control('2019002825');
      function date_control($increment_id)
  {
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');

        $order_date = $readConnection->fetchOne("SELECT created_at FROM sales_flat_order_grid WHERE increment_id = '".$increment_id."'");
        
        if (strlen($order_date) > 0)
        {
                $order_date = explode(" ",$order_date)[0];
                $now_date = explode(" ",now())[0];

                if ($now_date == $order_date){
                  return "true";
                }
                else
                {
                  return "false";  
                }
        }
        else
        {
            return "false";  
        }
       
  }

?>