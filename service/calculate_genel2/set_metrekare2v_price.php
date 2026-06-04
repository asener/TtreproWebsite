<?php

try {
$result = $readConnection->fetchAll("select * from ttrepro_pricecalculation where active = 1 and item_id = ".$num);




foreach ($result as $res)
{
    $id         = $res["id"];
    $item_id    = $res["item_id"];
    $product_id = $res["product_id"];
  
    $calculation_json = $readConnection->fetchOne("SELECT calculation FROM matrix_product_calculation WHERE entity_id = ".$product_id);
    $calculation_arr = json_decode($calculation_json,true);
   
  
    $required = false;
    $framed = false;
  
    foreach ($calculation_arr as $calc)
    {
        $calc_type = $calc["calc_type"];
 
        if ($calc_type == 'frame')
        {
          $framed = true;
        }
        
      
        if ($calc_type == 'metrekare2v')
        {
          $required = true;
        }
 
    }
    
      if ($required == true)
      {
        $qty         = $res["atr_1"];
        $day         = $res["dayy"];
        $width       = $res["width"];
        $length      = $res["length"];
        $formaat     = $res["formaat"];
        $group_name  = $res["customer_group"];
       
        $material_name = $res["material_name"];
        $formaat20 = $formaat;
        $formaat = str_replace("cm","",$formaat);
       
        $qty2 = $qty;
              $sites = ["dev.ttrepro.nl","snelvlag.nextmp.net","dev.ttrepro.nl"];
      
        
            if (in_array($site,$sites))
            {
                      $cart_id = $readConnection->fetchOne("SELECT entity_id FROM sales_flat_quote WHERE reserved_order_id IS NULL 
                                      AND customer_id = ".$customer_id);
                      $var_mi = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_ifgroupped 
                                                        WHERE material_name = '".$material_name."'");
                
                
                
                      if ($var_mi > 0){
                            $material_count = (int)$readConnection->fetchOne("SELECT COUNT(material_name)  FROM ttrepro_calcart 
                                                WHERE cart_id = ".$cart_id." AND formaat = '".$formaat20."' 
                                                      and material_name = '".$material_name."'");
                             if ($material_count > 0){
                                $top = $readConnection->fetchOne("SELECT sum(qty)  FROM ttrepro_calcart 
                                                                      WHERE cart_id = ".$cart_id." AND formaat = '".$formaat20."' AND 
                                                                      material_name = '".$material_name."' AND ifgroupped = 1");
                                $qty2 = $qty2 + $top;
                            }


                      }
            }
            $m2price_srg = "SELECT convert(price,decimal(18,2)) * ".$qty." FROM material_product_price2 
                                                      WHERE atr_2 = '".$material_name."' AND TYPE = 'pv' 
                                                      AND customer_group = '".$group_name."' 
                                                      AND day = ".$day." AND format2 = '".$formaat."' AND atr_1 = ".$qty2;
        
            
                           $m2price = $readConnection->fetchOne($m2price_srg);
                        if (strlen($m2price) == 0)
                        {
                                  $m2price_srg = "SELECT convert(price,decimal(18,2)) * ".$qty." FROM material_product_price2 
                                                      WHERE atr_2 = '".$material_name."' AND TYPE = 'pv' 
                                                      AND customer_group = '".$group_name."' 
                                                      AND day = ".$day." AND format2 = '".$formaat."' AND atr_1 < ".$qty2."  
                                                      order by atr_1 desc limit 1";
                                  $m2price = $readConnection->fetchOne($m2price_srg);
                        }
                $_m2price = number_format((float)$m2price, 2, '.', '');
      
                $update_srg = "update ttrepro_pricecalculation set m2price = m2price + '".$_m2price."' where id = ".$id;
        
                $queries_array[] = $update_srg;
    
      }
  
    if ($framed == true)
    {
        $qty         = $res["atr_1"];
        $day         = $res["dayy"];
        $width       = $res["width"];
        $length      = $res["length"];
        $formaat     = $res["formaat"];
        $group_name  = $res["customer_group"];
       
        $material_name = $res["material_name"];
        $formaat20 = $formaat;
        $formaat = str_replace("cm","",$formaat);
        $qty2 = $qty;
      
        $sites = ["dev.ttrepro.nl","snelvlag.nextmp.net"];
        if (in_array($site,$sites))
            {
                
            }
                     $mat_names = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', Mage::app()->getStore());
                     $mat_names = "'".str_replace(",","','",$mat_names)."'";

                     $mat_name_srg = "SELECT value FROM ttrepro_calculate2 WHERE active = 1 AND item_id = ".$num." 
                                            AND code_str in (".$mat_names.") 
                                            AND value_str NOT IN ('".$material_name."')";
                     $mat_name = $readConnection->fetchOne($mat_name_srg);

                     $m2price_srg = "SELECT convert(price,decimal(18,2)) * ".$qty." FROM material_product_price2 
                                  WHERE atr_2 = '".$mat_name."' AND TYPE = 'pv' AND customer_group = '".$group_name."' 
                                  AND day = ".$day." 
                                    AND format2 = '".$formaat."' AND atr_1 = ".$qty2;
                     $m2price = $readConnection->fetchOne($m2price_srg);

                     if (strlen($m2price) == 0)
                     {
                             $m2price_srg = "SELECT convert(price,decimal(18,2)) * ".$qty." FROM material_product_price2
                                                WHERE atr_2 = '".$mat_name."' AND TYPE = 'pv' AND customer_group = '".$group_name."' 
                                                  AND day = ".$day." AND format2 = '".$formaat."' and atr_1 < ".$qty2."  
                                                      ORDER BY atr_1 DESC LIMIT 1";

                            $m2price = $readConnection->fetchOne($m2price_srg); 
                     }
              $_m2price = number_format((float)$m2price, 2, '.', '');
      
              $update_srg = "update ttrepro_pricecalculation set m2price = m2price + '".$_m2price."' where id = ".$id;
        
              $queries_array[] = $update_srg;

    } 
  
    

      

        
    
  
}
}
catch(Exception $e){
	Mage::log($e->getMessage(),"metrekare2vhata.txt");
}
?>