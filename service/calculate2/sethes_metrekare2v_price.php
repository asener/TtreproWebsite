<?php
$result = $readConnection->fetchAll("select * from ttrepro_calcart where cart_id = ".$cart_id);




foreach ($result as $res)
{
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

  
    
    if ($required == true){
       $qty         = $res["qty"];
       $day         = $res["day"];
       $width       = $res["width"];
       $length      = $res["length"];
       $formaat     = $res["formaat"];
       $group_name  = $res["group_name"];
       
        $material_name = $res["material_name"];
        
      $formaat2 = $formaat;
      $formaat2 = str_replace("cm","",$formaat2);
      $formaat2 = str_replace(" ","",$formaat2);
      
              $qty2 = $qty;
      
        $var_mi = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_ifgroupped WHERE material_name = '".$material_name."'");
          
           Mage::log("1-----".$var_mi,null,"mn1.txt");
      
      
      
      if ($site == 'ttrepro.nl' || $site == 'snelvlag.nextmp.net')
      {
            if ($var_mi > 0){
                    $material_count = (int)$readConnection->fetchOne("SELECT COUNT(material_name)  FROM ttrepro_calcart 
                                        WHERE cart_id = ".$cart_id." AND formaat = '".$formaat2."' and material_name = '".$material_name."' 
                                        AND item_id NOT IN(".$item_id.")");

                    if ($material_count > 0){
                        $top = $readConnection->fetchOne("SELECT sum(qty)  FROM ttrepro_calcart 
                                                              WHERE cart_id = ".$cart_id." AND formaat = '".$formaat2."' AND 
                                                              material_name = '".$material_name."' AND item_id NOT IN(".$item_id.") AND ifgroupped = 1");



                        $qty2 = $qty2 + $top;
                    }


              }
      
      }
      
      
      if ($framed == false)
      {
         
        
          $m2price_srg = "SELECT price * ".$qty." FROM material_product_price2  
                          WHERE atr_2 = '".$material_name."' AND TYPE = 'pv' AND customer_group = '".$group_name."' 
                          AND day = ".$day." AND format2 = '".$formaat2."' AND atr_1 = ".$qty2;
        
           Mage::log($m2price_srg,null,"oc1.txt"); 
        
           $m2price = $readConnection->fetchOne($m2price_srg);
            
           if (strlen($m2price) == 0)
           {
                  $m2price_srg = "SELECT price * ".$qty." FROM material_product_price2  
                          WHERE atr_2 = '".$material_name."' AND TYPE = 'pv' AND customer_group = '".$group_name."' 
                          AND day = ".$day." AND format2 = '".$formaat2."' AND atr_1 < ".$qty2." order by atr_1 desc limit 1";
                  $m2price = $readConnection->fetchOne($m2price_srg);
           }
        
        
      }  

      $update_srg = "update ttrepro_calcart set m2price = '".$m2price."' where item_id = ".$item_id;
      $queries_array[] = $update_srg;
    }
  
}







?>