<?php



  $hole_p = 0.25;

  $holes = "'Aangegeven in bestand','In bovenste hoeken','In elke hoek'";
  $srg = "select * from ttrepro_calculate2 where code_str in (".$holes.") and active = 1 and customer_id = '".$customer_id."' and item_id = ".$num;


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
      $_holes_price = $holes_price * $atr_1;
      $_holes_price = number_format((float)$_holes_price, 2, '.', '');
      
      $update_srg = "update ttrepro_pricecalculation set holeprice = holeprice + '".$_holes_price."' where item_id = ".$num."  AND customer_id = '".$customer_id."' AND active = 1";
        
      $queries_array[] = $update_srg;
  }


?>