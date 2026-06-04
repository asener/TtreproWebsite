<?php
    $result = $readConnection->fetchAll("SELECT * FROM ttrepro_calcart where width= '0' and length = '0' and formaat = '0' and cart_id = ".$cart_id );
    foreach ($result as $res)
    {
      $id = $res["id"];
      $material_name = $res["material_name"];
      $atr_1 = $res["qty"];
      
      $qty_price_srg = "SELECT price * atr_1 FROM material_product_price2 
                                    WHERE atr_2 = '".$material_name."' AND customer_group = '".$customer_group."' AND type = 'pp' AND atr_1 = ".$atr_1;
      
      $qty_price = $readConnection->fetchOne($qty_price_srg);
      
      if (strlen($qty_price) == 0)
      {
              $qty_price_srg = "SELECT price * ".$atr_1." FROM material_product_price2 
                                    WHERE atr_2 = '".$material_name."' AND customer_group = '".$customer_group."' AND type = 'pp' 
                                    AND atr_1 < ".$atr_1." order by atr_1 desc limit 1";
      
              $qty_price = $readConnection->fetchOne($qty_price_srg);
      }
      
      $update_srg = "update ttrepro_calcart set qtyprice =  '".$qty_price."' where cart_id = ".$cart_id." and  id = ".$id;
      $queries_array[] = $update_srg;
    }
  
  





?>