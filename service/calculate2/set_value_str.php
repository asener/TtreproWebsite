<?php
  $srg = "SELECT value,code,product_id FROM ttrepro_calculate1 WHERE cart_id = ".$cart_id;
  $result = $readConnection->fetchAll($srg);

  foreach ($result as $res){
    $option_code = $res["code"];
    $option_value = $res["value"];
    $product_id = $res["product_id"];

    $type = $readConnection->fetchOne("SELECT type FROM catalog_product_option WHERE product_id = ".$product_id." AND option_id = ".$option_code);
   
    
    if ($type == 'drop_down'){
      $type_value = $readConnection->fetchOne("SELECT title FROM catalog_product_option_type_title WHERE option_type_id = ".$option_value);
      $update_srg = "update ttrepro_calculate1 set value_str = '".$type_value."' where  code = '".$option_code."' and value = '".$option_value."' and cart_id = ".$cart_id;
      $writeConnection->query($update_srg);  
      
      
      
    }
    if ($type == 'field')
    {
       $update_srg = "update ttrepro_calculate1 set value_str = value where  code = '".$option_code."'  and cart_id = ".$cart_id;
        $writeConnection->query($update_srg); 
    }
    
    
    
  }

  


?>