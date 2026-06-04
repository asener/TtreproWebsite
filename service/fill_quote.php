<?php

  include("connection.php");
  include("fetch.php");
  

  $cart_id    = $_POST["c"];
  $product_id = $_POST["p"];

  $params     = json_decode($_POST["params"],true);
  file_put_contents("1001.txt",$_POST["params"]);
  

  $quote_item_id  = fetchOne_s($mysqli,"SELECT item_id FROM quote_item WHERE quote_id = ? ORDER BY created_at DESC LIMIT 1",$cart_id,"item_id");
  $sku            = fetchOne_s($mysqli,"SELECT sku FROM catalog_product_entity WHERE entity_id = ?",$product_id,"sku");
  $name           = fetchOne_s($mysqli,"SELECT value FROM catalog_product_entity_varchar WHERE entity_id = ? AND attribute_id = 70",$product_id,"value");
  
  $pt_srg         =  "SELECT (SELECT value FROM eav_attribute_option_value WHERE option_id = t1.value ) as  pt FROM catalog_product_entity_int AS t1 
    WHERE t1.entity_id = ? AND t1.attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'producttype')";
  $pt             = fetchOne_s($mysqli,$pt_srg,$product_id,"pt");  
  
  file_put_contents("pt.txt", $pt);
  
  $update_srg = "update quote_item set pt = ? , product_id = ?,name = ?, sku = ? where item_id = ? ";
  insert_query_sssss($mysqli,$update_srg,$pt,$product_id,$name,$sku,$quote_item_id);


   $delete_srg = "delete from alisener_quote where stat = 1 and quote_item_id = ".$quote_item_id;
   $mysqli->query($delete_srg);


      foreach ($params as $key => $value)
          {
              
        
        
        
             if (strpos($key,")"))
             {
               $key = str_replace(")","",$key);
               
               $insert_srg = "insert into alisener_quote (quote_id,quote_item_id,atr,atr_val,tar,type) 
                                  values 
                              ('".$cart_id."','".$quote_item_id."','".$key."','".$value."',now(),'acs')";
            
               $mysqli->query($insert_srg);
             }
             else
             {
                $insert_srg = "insert into alisener_quote (quote_id,quote_item_id,atr,atr_val,tar) 
                                  values 
                              ('".$cart_id."','".$quote_item_id."','".$key."','".$value."',now())";
               
               file_put_contents("1002.txt",$insert_srg,FILE_APPEND);
            
                $mysqli->query($insert_srg);
             } 
            
              
          }


$update_srg = "update quote_item set name = '".$name."' where item_id = ".$quote_item_id;
          $mysqli->query($update_srg);

?>