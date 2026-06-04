<?php
  $codes_str = "SELECT t1.code,t2.title FROM ttrepro_calculate1 AS t1
              LEFT JOIN catalog_product_option_title AS t2
              ON t1.code = t2.option_id where t1.cart_id = ".$cart_id;
  
  $codes = $readConnection->fetchAll($codes_str);

  foreach ($codes as $cd){
    $_code = $cd["code"];
    $_title = $cd["title"];
    
    $update_srg = "update ttrepro_calculate1 set code_str = '".$_title."' where code = ".$_code." and cart_id = ".$cart_id;
    $writeConnection->query($update_srg);
    
    
    
  }


?>