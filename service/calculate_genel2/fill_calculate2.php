<?php

$update_srg = "update ttrepro_calculate2 set active = 0 where customer_id = '".$customer_id."'";
$writeConnection->query($update_srg);


$insert_queries = "";


if (strlen($json) > 0){
  $myArray2 = json_decode($json, true);


foreach ($myArray2 as $myArray)
   {
      $name = $myArray["name"];
      $value = $myArray["value"];
      
      $type = explode("_",$name)[0];
      $code = explode("_",$name)[1];
     
      $insert_srg = "insert into ttrepro_calculate2 (customer_id,item_id,product_id,type,code,value,active,tar) 
                          values 
                                                    ('".$customer_id."','".$num."','".$entity_id."','".$type."','".$code."','".$value."',1,now());";
   
      $insert_queries .= $insert_srg;
 
     
     
   } 
}
else
{
 
  $value =  $readConnection->fetchOne("SELECT value FROM catalog_product_entity_varchar WHERE attribute_id = 71 AND entity_id = ".$entity_id." AND store_id = 0");
  
  
  $insert_srg = "insert into ttrepro_calculate2 (customer_id,item_id,product_id,type,code,value,code_str,value_str,active,tar) 
                          values 
                                                    ('".$customer_id."','".$num."','".$entity_id."','".$type."','Materiaal','".$value."','Materiaal','".$value."',1,now());";
      
  $insert_queries .= $insert_srg;
  
 
  
}

if (strlen($insert_queries) > 0)
{
    $writeConnection->query($insert_queries);
}





$res = $readConnection->fetchAll("SELECT DISTINCT(CODE) code ,COUNT(CODE) count_code FROM ttrepro_calculate2  WHERE item_id = '".$num."' 
GROUP BY CODE HAVING COUNT(CODE) > 1");
if (count($res) > 0){
    foreach ($res as $re){
      $code = $re["code"];
      
      $srg1 = "select id FROM ttrepro_calculate2 where item_id = '".$num."' and code = '".$code."'";
      
      
      
     $cods = $readConnection->fetchCol($srg1);
      
      $i = 0;
      foreach ($cods as $cod)
      {
        if ($i > 0)
        {
            $delete_srg = "delete from ttrepro_calculate2 where id = ".$cod;
            $writeConnection->query($delete_srg);
        }
          
        
        
      $i++;
      }
      
      
    }
}



?>