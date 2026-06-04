<?php
  require_once('../app/Mage.php'); //Path to Magento
  umask(0);
  Mage::app();

$d_c = date_control($increment_id);

  function date_control($increment_id)
  {
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');

        $order_date = $readConnection->fetchOne("SELECT created_at FROM sales_flat_order_grid WHERE increment_id = '".$increment_id."'");
        $order_date = explode(" ",$tar)[0];

        $now_date = explode(" ",now())[0];

        if ($now_date == $order_date){
          return "true";
        }
        else
        {
          return "false";  
        }
  }


  


?>