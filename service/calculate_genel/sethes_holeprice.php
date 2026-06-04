<?php

Mage::log("0",null,"u2.txt");

  $hole_p = 0.25;

  $holes = "'Aangegeven in bestand','In bovenste hoeken','In elke hoek'";
  $srg = "select * from ttrepro_calculate2 where code_str in (".$holes.") and active = 1 and customer_id = '".$customer_id."' and item_id = ".$num;
Mage::log($srg,null,"u2.txt");

  $result_holes = $readConnection->fetchAll($srg);

  if (count($result_holes) > 0)
  {
      $holes_price = 0;
      
      foreach ($result_holes as $res_hole)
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
    
      $update_srg = "update ttrepro_pricecalculation set holeprice = '".$holes_price."' * atr_1 WHERE item_id = ".$num." AND customer_id = '".$customer_id."' AND active = 1";
      Mage::log($update_srg,null,"u2.txt");
      
      $writeConnection->query($update_srg);
    
    
  }


?>