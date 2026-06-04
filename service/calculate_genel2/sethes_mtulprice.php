<?php
  $result = $readConnection->fetchAll("select * from ttrepro_pricecalculation where active = 1 and item_id = ".$num);



  
foreach ($result as $res)
{
    $id    = $res["id"];
    $item_id    = $res["item_id"];
    $product_id = $res["product_id"];
    $width      = $res["width"];
    $length     = $res["length"];
    $qty        = $res["atr_1"];
  
    $values_strs = $readConnection->fetchCol("SELECT   value_str FROM ttrepro_calculate2 
                              WHERE active = 1 AND item_id = ".$item_id." AND value_str IN (SELECT name FROM infogratic_pricecalculationlogic)");
  
 
    $which_edge = $readConnection->fetchOne("SELECT value_str FROM ttrepro_calculate2 WHERE item_id = ".$item_id." AND value_str IN ('Per zijde','Voor alle zijden')");
  
  
  if ($which_edge == 'Per zijde'){
      $mtulprice = 0;
      $link_size = $length;
      $recht_size = $length;
      $boven_size = $width;
      $onder_size = $width;
    
      $link_atr = $readConnection->fetchOne("SELECT value_str FROM ttrepro_calculate2 WHERE code_str = 'Links' and item_id = ".$item_id);
      $recht_atr = $readConnection->fetchOne("SELECT value_str FROM ttrepro_calculate2 WHERE code_str = 'Rechts' and item_id = ".$item_id);
      $boven_atr = $readConnection->fetchOne("SELECT value_str FROM ttrepro_calculate2 WHERE code_str = 'Boven' and item_id = ".$item_id);
      $onder_atr = $readConnection->fetchOne("SELECT value_str FROM ttrepro_calculate2 WHERE code_str = 'Onder' and item_id = ".$item_id);
    
      $logic_link = $readConnection->fetchAll("SELECT * FROM infogratic_pricecalculationlogic WHERE name = '".$link_atr."'");
      $logic_recht = $readConnection->fetchAll("SELECT * FROM infogratic_pricecalculationlogic WHERE name = '".$recht_atr."'");
      $logic_boven = $readConnection->fetchAll("SELECT * FROM infogratic_pricecalculationlogic WHERE name = '".$boven_atr."'");
      $logic_onder = $readConnection->fetchAll("SELECT * FROM infogratic_pricecalculationlogic WHERE name = '".$onder_atr."'");
    
      if (count($logic_link) > 0)
      {
                foreach ($logic_link as $log)
                   {
                     $add_fee_method = (int)$log["add_fee_method"];
                     $price = (float)$log["price"];

                         if ($add_fee_method == 0)
                         {
                              $mtulprice = $mtulprice + ($price * $qty); 
                         }
                         if ($add_fee_method == 1)
                         {
                              $mtulprice = $mtulprice + ($price * ($link_size  / 100) * $qty);
                         }
                   } 
      }
      if (count($logic_recht) > 0)
      {
                foreach ($logic_recht as $log)
                   {
                     $add_fee_method = (int)$log["add_fee_method"];
                     $price = (float)$log["price"];

                         if ($add_fee_method == 0)
                         {
                              $mtulprice = $mtulprice + ($price * $qty); 
                         }
                         if ($add_fee_method == 1)
                         {
                              $mtulprice = $mtulprice + ($price * ($recht_size  / 100) * $qty);
                         }
                   } 
      }
    
      if (count($logic_boven) > 0)
      {
                foreach ($logic_boven as $log)
                   {
                     $add_fee_method = (int)$log["add_fee_method"];
                     $price = (float)$log["price"];

                         if ($add_fee_method == 0)
                         {
                              $mtulprice = $mtulprice + ($price * $qty); 
                         }
                         if ($add_fee_method == 1)
                         {
                              $mtulprice = $mtulprice + ($price * ($boven_size  / 100) * $qty);
                         }
                   } 
      }
      if (count($logic_onder) > 0)
      {
                foreach ($logic_onder as $log)
                   {
                     $add_fee_method = (int)$log["add_fee_method"];
                     $price = (float)$log["price"];

                         if ($add_fee_method == 0)
                         {
                              $mtulprice = $mtulprice + ($price * $qty); 
                         }
                         if ($add_fee_method == 1)
                         {
                              $mtulprice = $mtulprice + ($price * ceil($onder_size  / 100) * $qty);
                         }
                   } 
      }
            $_mtulprice = number_format((float)$mtulprice, 2, '.', '');
      
            $update_srg = "update ttrepro_pricecalculation set mtulprice = mtulprice + '".$_mtulprice."' where id = ".$id;
        
            $queries_array[] = $update_srg;

    
  }
  else
  {
        if (count($values_strs) > 0){
              $mtulprice = 0;
              foreach ($values_strs as $values_str)
              {
                  $logic = $readConnection->fetchAll("select * from infogratic_pricecalculationlogic where name = '".$values_str."'");




                  foreach ($logic as $log)
                   {
                     $add_fee_method = (int)$log["add_fee_method"];
                     $price = (float)$log["price"];

                         if ($add_fee_method == 0)
                         {
                              $mtulprice = $mtulprice + ($price * $qty); 
                         }
                         if ($add_fee_method == 1)
                         {
                              $mtulprice = $mtulprice + ($price * $qty *  (($width + $length) * 2 / 100));
                         }
                         if ($add_fee_method == 2){
                              $mtulprice = $mtulprice + ($price * $qty *  ($width * $length / 10000));
                         }
                   }  

              }
          
            $_mtulprice = number_format((float)$mtulprice, 2, '.', '');
      
            $update_srg = "update ttrepro_pricecalculation set mtulprice = mtulprice + '".$_mtulprice."' where id = ".$id;
        
            $queries_array[] = $update_srg;

          }
  }

  
  
  
  
   
}
?>