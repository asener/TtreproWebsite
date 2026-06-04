<?php



$result = $readConnection->fetchAll("select * from ttrepro_pricecalculation where active = 1 and item_id = ".$num);


foreach ($result as $res)
{
    $id = $res["id"];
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
        
        if ($calc_type == 'metrekare')
        {
          $required = true;
        }
        if ($calc_type == 'metrekare2')
        {
          $required = true;
        }
         if ($calc_type == 'metrekare_nomat')
        {
          $required = true;
        }
        if ($calc_type == 'metrekare2_nomat')
        {
          $required = true;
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
       
       $_width = 0;
       $_length = 0;
       if ($formaat == "0")
       {
         $_width = $width;
         $_length = $length;
       } 
       else
       {
         $_width = (int)explode("x",$formaat)[0];
         $_width = str_replace("cm","",$_width);
         
         $_length = (int)explode("x",$formaat)[1];
         $_length = str_replace("cm","",$_length);
         
       }
      
      if ($product_type == 'spandoekframe'){
        $_width = $_width - 14 ;
        $_length = $_length - 14;
      }
      
        
        $material_name = $res["material_name"];
      
     
      
      
      
        if ($width == null && $length == null){
                $m2price_srg = "SELECT  ".$qty." * price FROM material_product_price2 
                        WHERE atr_2 = '".$material_name."' AND customer_group = '".$group_name."' AND day = ".$day." 
                        AND atr_1 = ".ceil($qty2)." AND TYPE = 'pp'";
                $m2price = $readConnection->fetchOne($m2price_srg);
                if (strlen($m2price) == 0)
                { 
                     
                      $m2price_srg = "SELECT  ".$qty." * price FROM material_product_price2 
                                            WHERE atr_2 = '".$material_name."' AND customer_group = '".$group_name."' AND day = ".$day." 
                                        AND atr_1 < ".ceil($qty2)." AND TYPE = 'pp' order by atr_1 desc limit 1";
                      $m2price = $readConnection->fetchOne($m2price_srg);
                }
          
                $_m2price = number_format((float)$m2price, 2, '.', '');
          
                $update_srg = "update ttrepro_pricecalculation set m2price = m2price + '".$_m2price."' where id = ".$id;
               
                $queries_array[] = $update_srg;
    
        }
        
        else{
                $qty2 = ceil($_width * $_length * $qty / 10000);
        
        //$cart_id = $readConnection->fetchOne("SELECT entity_id FROM sales_flat_quote WHERE reserved_order_id IS NULL AND customer_id = ".$customer_id);
          
          
          
          
          
            if ($site == 'dev.ttrepro.nl' || $site == 'dev.ttrepro.nl')
            {

                  $cart_id = $readConnection->fetchOne("SELECT entity_id  FROM sales_flat_quote 
                                                                                WHERE customer_id = ".$customer_id." AND is_active = 1 
                                                                                AND items_qty > 0 ORDER BY entity_id DESC LIMIT 1");



                       if (strlen($cart_id) > 0)
                       {
                            $var_mi = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_ifgroupped WHERE material_name = '".$material_name."'");

                              if ($var_mi > 0){
                                 $material_count = (int)$readConnection->fetchOne("SELECT COUNT(material_name) FROM ttrepro_calcart 
                                                                              WHERE cart_id = ".$cart_id." and customer_id = ".$customer_id." 
                                                                              AND material_name = '".$material_name."' AND ifgroupped = 1");
                                 if ($material_count > 0){
                                   $top = (float)$readConnection->fetchOne("SELECT ifnull(sum(width * length * qty / 10000),0)  FROM ttrepro_calcart 
                                                                      WHERE cart_id = ".$cart_id." and  customer_id = ".$customer_id." 
                                                                      AND material_name = '".$material_name."' AND ifgroupped = 1");
                                   $qty2 = $qty2 + $top;
                                 } 


                              } 
                        }
   
         
            }
      
              if ($framed == false)
              {
                  $m2price_srg = "SELECT  ".$qty." * (price  *  ".$_width." * ".$_length." / 10000) FROM material_product_price2 
                                  WHERE atr_2 = '".$material_name."' AND customer_group = '".$group_name."' AND day = ".$day." 
                                  AND atr_1 = ".ceil($qty2)." AND TYPE = 'pp'";

                  

                  $m2price = $readConnection->fetchOne($m2price_srg);
                
                  if (strlen($m2price) == 0)
                  {
                      $m2price_srg = "SELECT  ".$qty." * (price  *  ".$_width." * ".$_length." / 10000) FROM material_product_price2 
                                  WHERE atr_2 = '".$material_name."' AND customer_group = '".$group_name."' AND day = ".$day." 
                                  AND atr_1 < ".ceil($qty2)." AND TYPE = 'pp' order by atr_1 desc limit 1";

                      

                      $m2price = $readConnection->fetchOne($m2price_srg);
                  }
                
                
                
                
                
                  
              }
              else
              {
                 $mat_names = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10', Mage::app()->getStore());
                 $mat_names = "'".str_replace(",","','",$mat_names)."'";

                 $mat_name_srg = "SELECT value FROM ttrepro_calculate2 WHERE active = 1 AND item_id = ".$num." 
                                        AND code_str in (".$mat_names.") 
                                        AND value_str NOT IN ('".$material_name."')";

                 



                $mat_name = $readConnection->fetchOne($mat_name_srg);
                
                
                $m2price_srg = "SELECT  ".$qty." * (price  *  ".$_width." * ".$_length." / 10000) FROM material_product_price2 
                                  WHERE atr_2 = '".$mat_name."' AND customer_group = '".$group_name."' AND day = ".$day." 
                                  AND atr_1 = ".ceil($qty2)." AND TYPE = 'pp'";
                

                $m2price = $readConnection->fetchOne($m2price_srg);
                
                 
                  
                if (strlen($m2price) == 0)
                {
                    $m2price_srg = "SELECT  ".$qty." * (price  *  ".$_width." * ".$_length." / 10000) FROM material_product_price2 
                                  WHERE atr_2 = '".$mat_name."' AND customer_group = '".$group_name."' AND day = ".$day." 
                                  and atr_1 < ".ceil($qty2)." AND TYPE = 'pp'  order by atr_1 desc limit 1";
 

                    $m2price = $readConnection->fetchOne($m2price_srg);
                }
                
                
                
                
                
                
                
              }
                $_m2price = number_format((float)$m2price, 2, '.', '');
            
                $update_srg = "update ttrepro_pricecalculation set m2price = m2price +  '".$_m2price."' where id = ".$id;
          
                $queries_array[] = $update_srg;
          
              }
      
    
   
    
    
    }
  
}








?>