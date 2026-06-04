<?php

$result = $readConnection->fetchAll("select * from ttrepro_pricecalculation where item_id = ".$num." and active = 1");
Mage::log($result,null,"acs0.txt");
 
foreach ($result as $res)
{
            $id         = $res["id"];
            $item_id    = $res["item_id"];
            $product_id = $res["product_id"];
            $qty        = $res["atr_1"];
            $day        = $res["dayy"];
            $width      = $res["width"];
            $length     = $res["length"];
            $customer_group    = $res["customer_group"];

            $calculation_json = $readConnection->fetchOne("SELECT calculation FROM matrix_product_calculation WHERE entity_id = ".$product_id);
            $calculation_arr = json_decode($calculation_json,true);
          
            Mage::log($calculation_arr,null,"acs1.txt");
           

            $required = false;
            $acs_price = 0;
            
  
  
            foreach ($calculation_arr as $calc)
            {
                          $calc_type = $calc["calc_type"];

                          if ($calc_type == 'acs')
                          {
                            $required = true;
                          }
            }
  
  
  
            if ($required == true)
                {
              
             

                    $accessories = $readConnection->fetchCol("SELECT t2.title FROM catalog_product_option AS t1

                                                          LEFT JOIN catalog_product_option_title AS t2
                                                          ON t2.option_id = t1.option_id

                                                          WHERE t1.sort_order >= 1000 AND t1.sort_order < 1050 AND t1.product_id = ".$product_id);

                   $item_attributes =  $readConnection->fetchAll("SELECT code_str,value_str,value FROM ttrepro_calculate2 WHERE item_id = ".$item_id);
                    
                 Mage::log($item_attributes,null,"acs2.txt");
              
              foreach ($item_attributes as $item_attribute)
                    
                    {
                              $attribute = $item_attribute["code_str"];
                              $attribute_qty = $item_attribute["value_str"];
                              $attribute_value =  $item_attribute["value"];
                
               
                
                
                      
                              if (in_array($attribute,$accessories))
                              {
                         
                                
                                if ($attribute !== 'Lengte'){
                                  if ($attribute_qty > 0){
                                    
                                    if (is_numeric($attribute_qty))
                                    {
                                      $p_srg = "SELECT t3.price * ".$attribute_qty." * ".$qty." FROM catalog_product_option AS t1

                                                    LEFT JOIN catalog_product_option_title AS t2
                                                    ON t2.option_id = t1.option_id

                                                    LEFT JOIN catalog_product_option_price AS t3
                                                    ON t3.option_id = t1.option_id 

                                                    WHERE t1.sort_order >= 1000 AND t1.sort_order < 1050 AND t1.product_id = ".$product_id." AND t2.title = '".$attribute."'";

                                        Mage::log($p_srg,null,"acs_3.txt");



                                         $price = (float)$readConnection->fetchOne($p_srg);


                                        $acs_price = $acs_price + $price ;
                                    }
                                    
                                        
                                    
                                    
                                    
                                  } 
                                   
                                }
                                else{
                                   $product = Mage::getModel('catalog/product')->load($product_id); 
                                   $pipe_diameter =  $product->getAttributeText('pipe');
                                  
                                       $_width = $width;
                                       $_length = $length; 
                                  
                                   $breedte_srg = "select (atr_1 * price / 100 * 2) from material_product_price 
                                                        where atr_2 = '" . $pipe_diameter . "' and type = 'pm' and day = " . $day . " and atr_1 = " . $_width." and 
                                                        customer_group = '".$customer_group."'";
                                   $breedte_price = (float)$readConnection->fetchOne($breedte_srg);

                                   if ($breedte_price == 0){
                                        $breedte_srg = "select (atr_1 * price / 100 * 2) from material_product_price 
                                                              where atr_2 = '" . $pipe_diameter . "' and type = 'pm' and day = " . $day . " and 
                                                              customer_group = '".$customer_group."'  order by atr_1 desc limit 1";
                                        $breedte_price = (float)$readConnection->fetchOne($breedte_srg);
                                   }


                                        $hoogte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where atr_2 = '" . $pipe_diameter . "' and type = 'pm' and 
                                                                                          day = " . $day . " and atr_1 = " . $_length." and customer_group = '".$customer_group."'";
                                        
                                  
                                        $hoogte_price = (float)$readConnection->fetchOne($hoogte_srg);

                                        if ($hoogte_price == 0){
                                            $hoogte_srg = "select (atr_1 * price / 100 * 2) from material_product_price where atr_2 = '" . $pipe_diameter . "' and type = 'pm' and 
                                                      day = " . $day . " and customer_group = '".$customer_group."' order by atr_1 desc limit 1";
                                            $hoogte_price = (float)$readConnection->fetchOne($hoogte_srg);
                                        }

                                        $bre_hoo_price = ($breedte_price + $hoogte_price) * $qty;
                                        $acs_price = $acs_price + ($bre_hoo_price ); 
                                  
                                }
                                
                              }
                    }
              
              
                              
            $update_srg = "update ttrepro_pricecalculation set acsprice = '".$acs_price."' where id = ".$id;
              
              Mage::log($update_srg,null,"uppx1.txt");
              
        
              
            $writeConnection->query($update_srg);
            }
                                                            
}                                                              
                                                                
?>