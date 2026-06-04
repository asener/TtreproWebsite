<?php
if (strlen($json) == 0){
    $result = $readConnection->fetchAll("SELECT * FROM ttrepro_pricecalculation WHERE active = 1 AND item_id = ".$num);
    foreach ($result as $res){
      $id = $res["id"];
      $material_name = $res["material_name"];
      $atr_1 = $res["atr_1"];
      
      $qty_price = $readConnection->fetchOne("SELECT price * atr_1 FROM material_product_price 
                                    WHERE atr_2 = '".$material_name."' AND customer_group = '".$customer_group."' AND type = 'pp' AND atr_1 = ".$atr_1);
      
      $update_srg = "update ttrepro_pricecalculation set qtyprice =  '".$qty_price."' where item_id = ".$num." and active = 1 and id = ".$id;
      $writeConnection->query($update_srg);
      
      
    }
  
  
}




?>