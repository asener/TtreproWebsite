<?php
$result = $readConnection->fetchAll("select * from ttrepro_pricecalculation where active = 1 and item_id = ".$num);

$update_queries = "";



foreach ($result as $res)
{
    $id = $res["id"];
    $item_id    = $res["item_id"];
    $product_id = $res["product_id"];
  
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

  ;
    
    if ($required){
      // bas 
      
      
          $geen_count = (int)$readConnection->fetchOne("SELECT COUNT(item_id) FROM ttrepro_calculate2 WHERE active = 1 AND value LIKE '%Geen%'");
         
          if ($geen_count > 0)
          {
             $delete_srg = "delete from ttrepro_calculate2 
                              where active = 1  AND code_str IN ('Boorgat rond (mm)','Hartmaat (mm)','Aangegeven in bestand');";
              
            
              
             $writeConnection->query($delete_srg);
          }
        

      // bit
      
      
      
      
      
      
      

       $atr2_str_srg = "SELECT value_str FROM ttrepro_calculate2 WHERE customer_id = ".$customer_id." AND active = 1 AND code_str = '".$at2."'";
      
      
       $atr2_str = $readConnection->fetchOne($atr2_str_srg);        
      
       $atr3_str_srg = "SELECT value_str FROM ttrepro_calculate2 WHERE customer_id = ".$customer_id." AND active = 1 AND code_str = '".$at3."'";
        
       $atr3_str = $readConnection->fetchOne($atr3_str_srg); 
      
      
      
       $qty         = $res["atr_1"];
       $day         = $res["dayy"];
       $width       = $res["width"];
       $length      = $res["length"];
       $formaat     = $res["formaat"];
       $group_name  = $res["customer_group"];
       $customer_id = $res["customer_id"]; 
      
       $update_str = "update ttrepro_pricecalculation set atr_2 = '".$atr2_str."' where active = 1 and customer_id = ".$customer_id." and id = ".$id.";";
       $update_queries .= $update_str; 
   
      

      
       $update_str2 = "update ttrepro_pricecalculation set atr_3 = '".$atr3_str."' where active = 1 and customer_id = ".$customer_id." and id = ".$id.";";
       $update_queries .= $update_str2;  
    }
  
}


if (strlen($update_queries) > 0)
{
    $writeConnection->query($update_queries);
}







?>

