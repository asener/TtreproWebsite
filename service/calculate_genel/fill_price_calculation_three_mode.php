<?php
      $result_srg = "SELECT * FROM material_product_price where atr_2 = '".$materiall."' AND customer_group = '".$customer_group."' AND atr_1 IN (1,2,3,4,5) ORDER BY DAY,atr_1";
      $result = $readConnection->fetchAll($result_srg);
        if (count($result) == 0)
        {
        
        }        
        else
        {
          $calculation = $readConnection->fetchOne("SELECT calculation FROM matrix_product_calculation WHERE entity_id = ".$entity_id);
          $calculation_arr = json_decode($calculation,true);
          Mage::log($calculation_arr,null,"call.txt");
          
          $methods = [];
          
          foreach ($calculation_arr as $calc){
              $calc_type = $calc["calc_type"];
              if ($calc_type == 'three_mode'){
                $methods[] = "pp";
              }
          }
          $methods = "'".implode("','",$methods)."'";
          
          $days = $readConnection->fetchCol("SELECT distinct(DAY) FROM material_product_price WHERE type in (".$methods.") and  atr_2 = '".$materiall."' AND customer_group = '".$customer_group."' ORDER BY day");
          
          
          if ($numm > 0){
            foreach ($days as $day)
            {
                   $insert_srg = "INSERT INTO ttrepro_pricecalculation  (customer_id,item_id,product_id,material_name,atr_1,dayy,tar,customer_group,active) values 
                                                                             ('".$customer_id."','".$num."','".$entity_id."','".$materiall."','".$numm."','".$day."',now(),'".$customer_group."',1)";
                        $writeConnection->query($insert_srg);
            }
          }
          else{
            foreach ($days as $day)
                {
                    for ($i = 1;$i < 6;$i++)
                    {

                        $insert_srg = "INSERT INTO ttrepro_pricecalculation  (customer_id,item_id,product_id,material_name,atr_1,dayy,tar,customer_group,active) values 
                                                                             ('".$customer_id."','".$num."','".$entity_id."','".$materiall."','".$i."','".$day."',now(),'".$customer_group."',1)";
                        $writeConnection->query($insert_srg);
                    }

                   if ($ex_num > 5)
                  {
                        $insert_srg = "INSERT INTO ttrepro_pricecalculation  (customer_id,item_id,product_id,material_name,atr_1,dayy,tar,customer_group,active) values 
                                                                             ('".$customer_id."','".$num."','".$entity_id."','".$materiall."','".$ex_num."','".$day."',now(),'".$customer_group."',1)";
                        $writeConnection->query($insert_srg);
                  }

                }
          }
        }

?>