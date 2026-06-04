<?php
  $srg = "select id,item_id,product_id,customer_id from ttrepro_calcart where cart_id = ".$cart_id;
  $result = $readConnection->fetchAll($srg);
   Mage::log($result,null,"bt2.txt"); 


  foreach ($result as $res)
{
    $id = $res["id"];
    $item_id    = $res["item_id"];
    $product_id = $res["product_id"];
    $customer_id = $res["customer_id"];
    
    $calculation_json = $readConnection->fetchOne("SELECT calculation FROM matrix_product_calculation WHERE entity_id = ".$product_id);
    $calculation_arr = json_decode($calculation_json,true);

  
    $required = false;
           $at2 = "";
        $at3 = "";
    foreach ($calculation_arr as $calc)
    {
        $calc_type = $calc["calc_type"];
 
      
 
      
        if ($calc_type == 'three_mode' || $calc_type == 'frame')
        {
          
          $at2 = $calc["item_1"];
          $at3 = $calc["item_2"];
          $required = true;
        }
      
      
      

    }
    
    if ($required == true)
    {
       $atr2_str_srg = "SELECT value_str FROM ttrepro_calculate1 WHERE cart_id = ".$cart_id." AND active = 1 AND code_str = '".$at2."'";
       Mage::log($atr2_str_srg,null,"bt1.txt"); 
      
       $atr2_str = $readConnection->fetchOne($atr2_str_srg);        
      
       $atr3_str_srg = "SELECT value_str FROM ttrepro_calculate1 WHERE cart_id = ".$cart_id." AND active = 1 AND code_str = '".$at3."'";
       Mage::log($atr3_str_srg,null,"bt1.txt"); 
       $atr3_str = $readConnection->fetchOne($atr3_str_srg);
      
       $update_str = "update ttrepro_calcart set atr_2 = '".$atr2_str."',atr_3 = '".$atr3_str."' where  item_id = ".$item_id;
      Mage::log($update_str,null,"bt10.txt"); 
       $writeConnection->query($update_str); 

        
    }
    
    
}   







?>