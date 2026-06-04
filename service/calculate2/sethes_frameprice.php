<?php

$result_srg = "select * from ttrepro_calcart where cart_id = ".$cart_id;
Mage::log($result_srg,null,"test.txt");

$result = $readConnection->fetchAll($result_srg);
Mage::log($result,null,"test.txt");


foreach ($result as $res)
{
    $item_id    = $res["item_id"];
    $product_id = $res["product_id"];
  
    $calculation_json = $readConnection->fetchOne("SELECT calculation FROM matrix_product_calculation WHERE entity_id = ".$product_id);
    $calculation_arr = json_decode($calculation_json,true);

  
    $required = false;
    $spframe = false;
  
    foreach ($calculation_arr as $calc)
    {
        $calc_type = $calc["calc_type"];
        if ($calc_type == 'frame')
        {
          $required = true;
        }
        if ($calc_type == 'spandoekframe')
        {
  
          $spframe = true;
        }
    }

  
    
    if ($required == true){
      
                    $geen_count = (int)$readConnection->fetchOne("SELECT COUNT(item_id) FROM ttrepro_calculate1 WHERE active = 1 
                                        AND item_id = ".$item_id." and  value_str LIKE '%Geen%'");
                        Mage::log($geen_count,null,"t1.txt");
                        if ($geen_count > 0)
                        {
                           $delete_srg = "delete from ttrepro_calculate1 
                                            where active = 1 AND item_id = ".$item_id."  and code_str IN ('Boorgat rond (mm)','Hartmaat (mm)','Aangegeven in bestand');";
                            Mage::log($delete_srg,null,"t1.txt");
                           $writeConnection->query($delete_srg);
                        }



                     $qty         = $res["qty"];
                     $day         = $res["day"];
                     $width       = $res["width"];
                     $length      = $res["length"];
                     $formaat     = $res["formaat"];
                     $group_name  = $res["group_name"];
                     $atr_2 = $res["atr_2"];
                     $atr_3 = $res["atr_3"];











                      $material_name = $res["material_name"];





                      $qty2 = $qty;


                      $var_mi = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_ifgroupped WHERE material_name = '".$material_name."'");

                                if ($site == 'ttrepro.nl' || $site == 'snelvlag.nextmp.net')
                                {
                                              if ($var_mi > 0){

                                                   $material_count = (int)$readConnection->fetchOne("SELECT COUNT(material_name) FROM ttrepro_calcart 
                                                                                                WHERE cart_id = ".$cart_id." AND material_name = '".$material_name."' 
                                                                                                and atr_2 = '".$atr_2."' and atr_3 = '".$atr_3."' AND ifgroupped = 1 
                                                                                                and item_id not in (".$item_id.")");

                                                         if ($material_count > 0){

                                                           $top = (float)$readConnection->fetchOne("SELECT ifnull(sum(qty),0)  FROM ttrepro_calcart 
                                                                                              WHERE cart_id = ".$cart_id." AND material_name = '".$material_name."'  
                                                                                              and atr_2 = '".$atr_2."' and atr_3 = '".$atr_3."'  AND ifgroupped = 1 
                                                                                              AND item_id NOT IN (".$item_id.")");

                                                           $qty2 = $qty2 + $top;

                                                         } 


                                  }  

                                }

                                $m2price_srg = "SELECT ".$qty." * price FROM material_product_price2 
                                                WHERE atr_2 = '".$material_name."' and atr_3 = '".$atr_2."' and atr_4 = '".$atr_3."' 
                                               and customer_group = '".$group_name."' AND day = ".$day." AND atr_1 = ".ceil($qty2)." AND TYPE = 'pv'";

                                Mage::log("6----".$m2price_srg,null,"v_100.txt");
                              $m2price = $readConnection->fetchOne($m2price_srg);

                               if (strlen($m2price) == 0)
                               {
                                  $m2price_srg = "SELECT ".$qty." * price FROM material_product_price
                                                WHERE atr_2 = '".$material_name."' and atr_3 = '".$atr_2."' and atr_4 = '".$atr_3."' 
                                                and customer_group = '".$group_name."' and day = ".$day."  and TYPE = 'pv' 
                                                and atr_1 < ".ceil($qty2)." order by atr_1 DESC LIMIT 1";
                                 Mage::log("7----".$m2price_srg,null,"v_101.txt");

                                  $m2price = $readConnection->fetchOne($m2price_srg); 
                               } 


                                $update_srg =   "update ttrepro_calcart set frameprice = '".$m2price."' where item_id = ".$item_id;    
              
                                $queries_array[] = $update_srg;
      
                               


    
    }
  
    if ($spframe == true)
    {
                     $qty         = $res["qty"];
                     $day         = $res["day"];
                     $width       = $res["width"];
                     $length      = $res["length"];
                     $formaat     = $res["formaat"];
                     $group_name  = $res["group_name"];
      
      
                     $width_qty = ceil(($width - 14) / 100);
               $width_price_srg = "select price * ".$width_qty." * ".$qty." from material_product_price2 where atr_2 = '42mm Pipe' and 
                                      day = ".$day." and atr_1 = ".$width_qty." and customer_group = '".$group_name."'";
    
                $widthprice = $readConnection->fetchOne($width_price_srg);
                 if (strlen($widthprice) == 0)
                 {
                    $width_price_srg = "select price * ".$width_qty." * ".$qty." from material_product_price2 where atr_2 = '42mm Pipe' and 
                                      day = ".$day." and atr_1 < ".$width_qty." and customer_group = '".$group_name."' order by atr_1 desc limit 1";
    
                    $widthprice = $readConnection->fetchOne($width_price_srg);
                 }
               
               $length_qty = ceil(($length - 14) / 100);
               $length_price_srg = "select price * ".$length_qty." * ".$qty." from material_product_price2 where atr_2 = '42mm Pipe' and 
                                      day = ".$day." and atr_1 = ".$length_qty." and customer_group = '".$group_name."'";
    
                $lengthprice = $readConnection->fetchOne($length_price_srg);
                 if (strlen($lengthprice) == 0)
                 {
                    $length_price_srg = "select price * ".$length_qty." * ".$qty." from material_product_price2 where atr_2 = '42mm Pipe' and 
                                      day = ".$day." and atr_1 < ".$length_qty." and customer_group = '".$group_name."' order by atr_1 desc limit 1";
    
                    $lengthprice = $readConnection->fetchOne($length_price_srg);
                 }
    
                $frameprice = ($lengthprice + $widthprice ) * 2;
                    
                $update_srg = "update ttrepro_calcart set frameprice = convert('".$frameprice."',decimal(18,2)) where item_id = ".$item_id;

                $queries_array[] = $update_srg;

      
    }
  
  
  }


?>