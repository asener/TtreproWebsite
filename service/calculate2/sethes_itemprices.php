<?php
    $result = $readConnection->fetchAll("SELECT item_id,(m2price + mtulprice + acsprice + systemprice + qtyprice + holeprice) as total,qty FROM ttrepro_calcart  WHERE cart_id = ".$cart_id);
    
    Mage::log($result,null,"m1.txt");



    foreach ($result as $res){
        $item_id = $res["item_id"];
        $total   = $res["total"];
        $qty     = $res["qty"];
      
      
      
      
        $itemObject = Mage::getModel('sales/quote_item')->load($item_id);
        $itemObject->setCustomPrice($total);
		    $itemObject->setOriginalCustomPrice($total);
        
        $itemObject->getProduct()->setIsSuperMode(true);
    }



?>