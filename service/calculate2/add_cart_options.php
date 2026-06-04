<?php
  $srg = "SELECT item_id,product_id,SUBSTRING_INDEX(CODE,'_',-1) AS code,value from sales_flat_quote_item_option 
        where item_id IN (SELECT item_id  FROM sales_flat_quote_item  WHERE quote_id = ".$cart_id.") AND CODE NOT IN ('info_buyRequest','option_ids') AND VALUE <> 0";

$result = $readConnection->fetchAll($srg);
if (count($result) > 0)
{
    foreach ($result as $res){
        $item_id    = $res["item_id"];
        $product_id = $res["product_id"];
        $code = $res["code"];
        $value = $res["value"];
      
       $insert_srg = "insert into ttrepro_calculate1 (item_id,product_id,code,value,cart_id,active) values ('".$item_id."','".$product_id."','".$code."','".$value."',".$cart_id.",1)";
 
      
       $writeConnection->query($insert_srg);
    }
   
}


?>