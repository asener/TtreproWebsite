<?php
    $hole_p = 0.25;

    $holes = "'Aangegeven in bestand','In bovenste hoeken','In elke hoek'";

    $srg = "SELECT item_id FROM ttrepro_calcart WHERE cart_id = ".$cart_id." AND customer_id = '".$customer_id."'";
    $item_ids = $readConnection->fetchCol($srg);

    foreach ($item_ids as $item_id){
        $srg2 = "SELECT * FROM ttrepro_calculate1 WHERE item_id = ".$item_id." AND active = 1 AND cart_id = ".$cart_id." AND code_str IN (".$holes.");";
      Mage::log($srg2,null,"u20.txt");
      
        $result2 = $readConnection->fetchAll($srg2);
        
            $holes_price = 0;
      
            foreach ($result2 as $res_hole)
            {
                $code_str = $res_hole["code_str"];
                $value_str = $res_hole["value_str"];

                if ($code_str == 'Aangegeven in bestand')
                {
                    $holes_price = $holes_price + ($hole_p * (int)$value_str);
                }
                if ($code_str == 'In bovenste hoeken')
                {
                    $holes_price = $holes_price + ($hole_p * 2);
                }
                if ($code_str == 'In elke hoek')
                {
                    $holes_price = $holes_price + ($hole_p * 4);
                }
            }
          $update_srg = "update ttrepro_calcart set holeprice = '".$holes_price."' * qty WHERE item_id = ".$item_id." AND cart_id = ".$cart_id;
          Mage::log($update_srg,null,"u2.txt");
      
          $writeConnection->query($update_srg);
      
    }
  
    
?>