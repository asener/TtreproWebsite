<?php

$prices = [];
    
$days2_arr = explode(",",$days2);





$atr3_srg = "SELECT DISTINCT(atr_1) FROM ttrepro_pricecalculation WHERE  item_id = ".$num." AND customer_id = '".$customer_id."' and active = 1";
Mage::log($atr3_srg,null,"s_2.txt");


$atr3 = $readConnection->fetchCol($atr3_srg);

foreach ($atr3 as $at3){
  $srg = "SELECT atr_1";
      foreach ($days2_arr as $d2)
      {
          $srg .= ", (SELECT (m2price + mtulprice + systemprice + acsprice + qtyprice + holeprice + frameprice) FROM ttrepro_pricecalculation WHERE item_id= ".$num." and  customer_id = '".$customer_id."' and atr_1 = ".$at3." AND dayy = ".$d2." and active = 1 ) AS price_".$d2." ";
      }
  
  $srg .= " FROM ttrepro_pricecalculation WHERE item_id = ".$num." and customer_id = '".$customer_id."' and atr_1 = ".$at3." LIMIT 1";
  
  Mage::log($srg,null,"s_3.txt");
  
  
  
  $pr_result = $readConnection->fetchAll($srg);
  $pr_res = $pr_result[0];
  
  $arr = [];
  $arr["adet"] = $pr_res["atr_1"];
  
  foreach ($days2_arr as $d2)
  {
    $arr["price_".$d2]  =  $pr_res["price_".$d2];
  }
  $prices[] = $arr;
}


    





?>