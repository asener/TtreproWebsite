<?php
  $fields = "'uit standaard formaten of voer zelf je formaat in','go on','Calculate'";
  
  $delete_srg = "delete from ttrepro_calculate1 where cart_id = ".$cart_id." and code_str in (".$fields.")";
  $writeConnection->query($delete_srg);

  $item_ids = $readConnection->fetchAll("select distinct(item_id),product_id from ttrepro_calculate1 where cart_id = ".$cart_id);
  
  foreach ($item_ids as $item){
    $item_id    = $item["item_id"];
    $product_id = $item["product_id"]; 
    
    $options = $readConnection->fetchOne("select value_str from ttrepro_calculate1 where item_id = ".$item_id." and code_str = 'Options'");
    
    $options = trim($options);
    
    $product_type_atr_id = 238;
    $product_type = $readConnection->fetchOne("SELECT value FROM eav_attribute_option_value WHERE option_id = (SELECT value FROM catalog_product_entity_int AS t1 WHERE attribute_id = ".$product_type_atr_id." AND entity_id = ".$product_id.")");
    
    $accessories = $readConnection->fetchCol("SELECT option_id FROM catalog_product_option WHERE product_id = ".$product_id." AND (sort_order >= 1000 AND sort_order < 1050)");
    if ($product_type !== 'spandoekframe'){
      if (strlen($options) == 0){
        foreach ($accessories as $acs){
          $delete_srg = "delete from ttrepro_calculate1 where item_id = ".$item_id." and product_id = ".$product_id." and code = ".$acs;
          $writeConnection->query($delete_srg);
        }
      }
      else{
        $opts = explode(",",$options);
        
        $result = array_diff($accessories,$opts);
        foreach ($result as $res){
           $delete_srg = "delete from ttrepro_calculate1 where item_id = ".$item_id." and product_id = ".$product_id." and code = ".$res;
           $writeConnection->query($delete_srg);
        }
        
        $delete_srg = "delete from ttrepro_calculate1 where item_id = ".$item_id." and product_id = ".$product_id." and code_str = 'Options'";
           $writeConnection->query($delete_srg);
      }
    }
  }

?>