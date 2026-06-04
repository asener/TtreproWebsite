<?php
if (strlen($json) == 0){
    $result = $readConnection->fetchAll("SELECT * FROM ttrepro_pricecalculation WHERE active = 1 AND item_id = ".$num);
    foreach ($result as $res){
      $id = $res["id"];
      $material_name = $res["material_name"];
      $atr_1 = $res["atr_1"];
      
      $qty_price_srg = "SELECT price * atr_1 FROM material_product_price2 
                                    WHERE atr_2 = '".$material_name."' AND customer_group = '".$customer_group."' AND type = 'pp' AND atr_1 = ".$atr_1;
      
      Mage::log($qty_price_srg,null,"qty2.txt");
   
      $qty_price = $readConnection->fetchOne($qty_price_srg);
      Mage::log($qty_price,null,"qty2.txt");
      
      if (strlen($qty_price) == 0)
      {
             $qty_price_srg = "SELECT price * ".$atr_1." FROM material_product_price2 
                                    WHERE atr_2 = '".$material_name."' AND customer_group = '".$customer_group."' AND type = 'pp' 
                                    AND atr_1 < ".$atr_1." order by atr_1 desc limit 1";
              Mage::log($qty_price_srg,null,"qty2.txt");
              
             $qty_price = $readConnection->fetchOne($qty_price_srg);
        
             Mage::log($qty_price,null,"qty2.txt"); 
      }
      
        
      
          //$_qty_price = $qty_price * $atr_1;
          //$_qtyprice = number_format((float)$_qtyprice, 2, '.', '');
      
          $update_srg = "update ttrepro_pricecalculation set qtyprice = qtyprice +  '".$qty_price."' where item_id = ".$num." and  id = ".$id;
        
       // Mage::log($update_srg,null,"qty2.txt");
      
          $queries_array[] = $update_srg;

      
      
    }
  
  
}




?>