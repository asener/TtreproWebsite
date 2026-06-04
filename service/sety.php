<?php
    
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
    
    
    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');
    
    $srg2 = "select item_id from sales_flat_quote_item where exprice is NULL";
    $sonuc = $readConnection->fetchCol($srg2);
    
    if (count($sonuc) > 0){
        foreach ($sonuc as $son){
                $srg = "select * from sales_flat_quote_item where item_id = ".$son;
                $results = $readConnection->fetchAll($srg);
            
                foreach ($results as $res){
                    $product_id      = $res["product_id"];
                    $width          = $res["width"];
                    $length         = $res["length"];
                    $oplage         = $res["oplage"];
                    $groupped       = (int)$res["groupped"];
                    $customer_group = $res["customer_group"];
                    $day            = $res["day"];
                    $material       = $res["material"];
                    
                    if ($groupped == 0){
                        $hes = round($width * $length * $oplage / 10000);
                        $price_srg = "select price from matrix_product_price where entity_id = ".$product_id." and customer_group = '".$customer_group."' and atr_1 = '".$hes."' and day = ".$day." and atr_2 = '".$material."'";
                        Mage::log($price_srg,null,"pr.txt");
                        
                        $price = $readConnection->fetchOne($price_srg);
                        Mage::log($price,null,"pr1.txt");
                        
                        $update_srg =  "update sales_flat_quote_item set exprice = '".$price."' where item_id = ".$son;
                        $writeConnection->query($update_srg);
                        
                        Mage::log($update_srg,null,"pr2.txt");
                        
                    }
                    if ($groupped == 1){
                        $qty_srg = "select sum(width * length * oplage / 10000) from sales_flat_quote_item where item_id = ".$son;
                        $qty = round($readConnection->fetchOne($qty_srg));
                        
                        $price_srg = "select price from matrix_product_price where entity_id = ".$product_id." and customer_group = '".$customer_group."' and atr_1 = '".$qty."' and day = ".$day." and atr_2 = '".$material."'";
                        Mage::log($price_srg,null,"1pr.txt");
                        
                        $price = $readConnection->fetchOne($price_srg);
                        Mage::log($price,null,"1pr1.txt");
                        
                        $update_srg =  "update sales_flat_quote_item set exprice = '".$price."' where item_id = ".$son;
                        $writeConnection->query($update_srg);
                    }
                  }
    }
    }
    
?>
