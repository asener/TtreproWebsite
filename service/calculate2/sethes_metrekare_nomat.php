<?php
$result = $readConnection->fetchAll("select * from ttrepro_calcart where cart_id = ".$cart_id);




foreach ($result as $res)
{
    $item_id    = $res["item_id"];
    $product_id = $res["product_id"];
  
    $calculation_json = $readConnection->fetchOne("SELECT calculation FROM matrix_product_calculation WHERE entity_id = ".$product_id);
    $calculation_arr = json_decode($calculation_json,true);
    var_dump($calculation_arr);
  
    $required = false;
    foreach ($calculation_arr as $calc)
    {
        $calc_type = $calc["calc_type"];

      
        
      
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
       $qty         = $res["qty"];
       $day         = $res["day"];
       $width       = $res["width"];
       $length      = $res["length"];
       $formaat     = $res["formaat2"];
       $group_name  = $res["group_name"];
       
        $material_name = $res["material_name"];
      
      
        $formaat = str_replace(" ","",$formaat);
        $formaat = str_replace("cm","",$formaat);
      
      
        $m2price_srg = "SELECT price * ".$qty." FROM material_product_price2 
                          WHERE atr_2 = '".$material_name."' AND TYPE = 'pv' AND customer_group = '".$group_name."' 
                          AND day = ".$day." AND format2 = '".$formaat."' AND atr_1 = ".$qty;
        $m2price = $readConnection->fetchOne($m2price_srg);
      
        if (strlen($m2price) == 0)
        {
               $m2price_srg = "SELECT price * ".$qty." FROM material_product_price2 
                          WHERE atr_2 = '".$material_name."' AND TYPE = 'pv' AND customer_group = '".$group_name."' 
                          AND day = ".$day." AND format2 = '".$formaat."' AND atr_1 < ".$qty." order by atr_1 desc limit 1";
               $m2price = $readConnection->fetchOne($m2price_srg);
        }
      
        
        $update_srg = "update ttrepro_calcart set m2price = '".$m2price."' where item_id = ".$item_id;
        $queries_array[] = $update_srg;
        
    }
  
}
?>