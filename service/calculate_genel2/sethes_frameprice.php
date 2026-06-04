<?php
$frame_res_srg = "select * from ttrepro_pricecalculation where active = 1 and customer_id = '".$customer_id."' and item_id = ".$num;
$result = $readConnection->fetchAll($frame_res_srg);




foreach ($result as $res)
{
    $id = $res["id"];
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
               $qty         = $res["atr_1"];
               $day         = $res["dayy"];
               $width       = $res["width"];
               $length      = $res["length"];
               $formaat     = $res["formaat"];
               $group_name  = $res["customer_group"];
               $customer_id = $res["customer_id"]; 

               $atr_2 = $res["atr_2"];
               $atr_3 = $res["atr_3"];  


                if ($site == 'dev.ttrepro.nl' || $site == 'dev.ttrepro.nl' || $site == 'snelvlag.nextmp.net')
                {

                      $cart_id = $readConnection->fetchOne("SELECT entity_id FROM sales_flat_quote WHERE reserved_order_id IS NULL AND customer_id = ".$customer_id);


                      $var_mi = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_ifgroupped WHERE material_name = '".$materiall."'");
                      $qty2 = $qty;
                      if ($var_mi > 0){
                         $material_count = (int)$readConnection->fetchOne("SELECT COUNT(material_name) FROM ttrepro_calcart 
                                                                      WHERE cart_id = ".$cart_id." and customer_id = ".$customer_id." AND material_name = '".$materiall."' AND ifgroupped = 1");
                         if ($material_count > 0){
                           $top = (float)$readConnection->fetchOne("SELECT ifnull(sum(qty) ,0)  FROM ttrepro_calcart 
                                                              WHERE cart_id = ".$cart_id." and  customer_id = ".$customer_id." AND material_name = '".$materiall."' AND ifgroupped = 1");
                           $qty2 = $qty2 + $top;
                         } 
                      } 
                }






               $frameprice_srg = "SELECT  ".$qty." * CONVERT(price,decimal(18,2)) FROM material_product_price2 
                                WHERE atr_2 = '".$materiall."' and atr_3 = '".$atr_2."' and atr_4 = '".$atr_3."' 
                                AND customer_group = '".$group_name."' AND day = ".$day." AND atr_1 = ".ceil($qty2)." AND TYPE = 'pv'";





                $frameprice = $readConnection->fetchOne($frameprice_srg);

                if (strlen($frameprice) == 0)
                {
                    $frameprice = $readConnection->fetchOne("SELECT convert(price,decimal(18,2)) * ".$qty." FROM material_product_price2 
                                                          WHERE atr_2 = '".$materiall."'  and atr_3 = '".$atr_2."' and atr_4 = '".$atr_3."' AND type = 'pv' AND day = ".$day." 
                                                          and atr_1 < ".ceil($qty2)." ORDER BY atr_1 DESC LIMIT 1");
                }



      
               $_frameprice = number_format((float)$frameprice, 2, '.', '');
    
                $update_srg = "update ttrepro_pricecalculation set frameprice = frameprice + '".$_frameprice."' where id = ".$id;
                
                $queries_array[] = $update_srg;
      
      
      
    }
  if ($spframe == true)
  {
    

    
    
                $qty         = $res["atr_1"];
               $day         = $res["dayy"];
               $width       = $res["width"];
               $length      = $res["length"];
               $formaat     = $res["formaat"];
               $group_name  = $res["customer_group"];
               $customer_id = $res["customer_id"];
    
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

                $_frameprice = number_format((float)$frameprice, 2, '.', '');
    
                $update_srg = "update ttrepro_pricecalculation set frameprice = frameprice + '".$_frameprice."' where id = ".$id;
                
                $queries_array[] = $update_srg;
    
  }
  
  
}





?>