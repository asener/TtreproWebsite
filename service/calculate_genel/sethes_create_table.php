<?php

Mage::log($ex_num,null,"ppd.txt");

   $silinecek_method = [];
        
   $keys = array_keys($new_array);
   foreach ($keys as $key)
   {
      $k = $key;  
      $v = $new_array[$key];
          
      $method_srg = "SELECT DISTINCT(methodname) FROM ttrepro_killmethods WHERE attributename = '".$k."' AND attributevalue = '".$v."'";
     
     Mage::log($method_srg,null,"pp1.txt");
      $methods = $readConnection->fetchAll($method_srg);
          
      
            if (count($methods) > 0)
            {
                foreach ($methods as $met)
                {
                    $silinecek_method[] = $met["methodname"];
                }  
            }
   }


      $update_srg = "update ttrepro_pricecalculation set active = 0 where customer_id = ".$customer_id;
      $writeConnection->query("$update_srg");

        



      $result = $readConnection->fetchAll("SELECT * FROM material_product_price where atr_2 = '".$materiall."' AND customer_group = '".$customer_group."' AND atr_1 IN (1,2,3,4,5) ORDER BY DAY,atr_1");
        if (count($result) == 0)
        {
        
        }        
        else
        {
          $days = $readConnection->fetchCol("SELECT distinct(DAY) FROM material_product_price WHERE atr_2 = '".$materiall."' AND customer_group = '".$customer_group."' ORDER BY day");
          foreach ($days as $day)
          {
              for ($i = 1;$i < 6;$i++)
              {
                
                  $insert_srg = "INSERT INTO ttrepro_pricecalculation  (customer_id,item_id,material_name,atr_1,dayy,tar,customer_group,active) values 
                                                                       ('".$customer_id."','".$num."','".$materiall."','".$i."','".$day."',now(),'".$customer_group."',1)";
                  $writeConnection->query($insert_srg);
              }
            
            if ($ex_num > 5)
            {
                  $insert_srg = "INSERT INTO ttrepro_pricecalculation  (customer_id,item_id,material_name,atr_1,dayy,tar,customer_group,active) values 
                                                                       ('".$customer_id."','".$num."','".$materiall."','".$ex_num."','".$day."',now(),'".$customer_group."',1)";
                  $writeConnection->query($insert_srg);
            }
          }
        }



          








?>