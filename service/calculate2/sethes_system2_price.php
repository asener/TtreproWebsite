<?php
$result = $readConnection->fetchAll("select * from ttrepro_calcart where cart_id = ".$cart_id);




foreach ($result as $res)
{
    $item_id    = $res["item_id"];
    $product_id = $res["product_id"];
  
    $calculation_json = $readConnection->fetchOne("SELECT calculation FROM matrix_product_calculation WHERE entity_id = ".$product_id);
    $calculation_arr = json_decode($calculation_json,true);

  
    $required = false;
    $no_system = false;
    $system_txt = [];
  
  
    foreach ($calculation_arr as $calc)
    {
        $calc_type = $calc["calc_type"];
      
        if ($calc_type == 'system2')
        {
          $required = true;
        }
 
    }
  
   $sytem_exclusion = $readConnection->fetchCol("SELECT DISTINCT(attributename) FROM ttrepro_killmethods where methodname = 'system2'");
   $item_exclusions = $readConnection->fetchCol("SELECT distinct(code_str) FROM ttrepro_calculate1 WHERE item_id = ".$item_id); 
  
  
  
  
  
    foreach ($item_exclusions as $item_exc){
      if (in_array($item_exc,$sytem_exclusion)){
            $system_txt[] = $item_exc;
      }
    }
  if (count($system_txt) > 0){
    foreach ($system_txt as $sys){  
        $met_str = $readConnection->fetchOne("SELECT value_str FROM ttrepro_calculate1 WHERE item_id = ".$item_id." AND code_str = '".$sys."'");
        $sys_str = $readConnection->fetchOne("SELECT attributevalue FROM ttrepro_killmethods WHERE methodname = 'system2' AND attributename = '".$sys."'");
        if ($sys_str == $met_str)
        {
            $no_system = true;  
        }
      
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
        $system = $res["system"];
      
        $formaat = str_replace(" ","",$formaat);
        $formaat = str_replace("cm","",$formaat);
      
        if ($system == NULL){
          $system = $material_name;
        }
      
      
        $m2price_srg = "SELECT price * ".$qty." FROM material_product_price2 
        WHERE TYPE='sys' AND format2 = '".$formaat."' AND customer_group = '".$group_name."' AND atr_1 = ".$qty." AND atr_2 = '".$system."'";

      

        
        $m2price = $readConnection->fetchOne($m2price_srg);
        
        if (strlen($m2price) == 0)
        {
            $m2price_srg = "SELECT price * ".$qty." FROM material_product_price2 
                                WHERE TYPE='sys' AND format2 = '".$formaat."' AND customer_group = '".$group_name."' 
                                AND atr_1 = ".$qty." AND atr_2 = '".$system."'";
  
            $m2price = $readConnection->fetchOne($m2price_srg);
          
            if (strlen($m2price) == 0)
            {
                  $m2price_srg = "SELECT price * ".$qty." FROM material_product_price2 
                                WHERE TYPE='sys' AND format2 = '".$formaat."' AND customer_group = '".$group_name."' 
                                AND atr_1 < ".$qty." AND atr_2 = '".$system."' order by atr_1 desc limit 1";
  
                  $m2price = $readConnection->fetchOne($m2price_srg);  
            }
        }
      
      if ($no_system == false)
      {
          
        
          $update_srg = "update ttrepro_calcart set systemprice = '".$m2price."' where item_id = ".$item_id;
          $queries_array[] = $update_srg;
      }  
        
   
    }
  
}

?>