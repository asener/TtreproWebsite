<?php
    $result = $readConnection->fetchAll("select * from ttrepro_calculate2 where item_id = ".$num);
    $delete_srg = $writeConnection->query("delete from ttrepro_calculate2 where item_id = ".$num);
    foreach ($result as $res)
    {
        $type       = $res["type"];
        $code       = $res["code"];
        $product_id = $res["product_id"];
        $item_id = $res["item_id"];
        $value = $res["value"];
        $customer_id = $res["customer_id"];
      
        $select_title = $readConnection->fetchOne("SELECT title FROM catalog_product_option_title WHERE option_id = ".$code);
      
        if ($type== 'select')
        {
            $insert_srg = "insert into ttrepro_calculate2 (customer_id,item_id,product_id,type,code,value,code_str,value_str,tar,active ) 
                              values
                           ('".$customer_id."','".$item_id."','".$product_id."','".$type."','".$code."','".$value."','".$select_title."','".$value."',now(),1)";
                     
   
          $writeConnection->query($insert_srg);
        }
        if ($type == 'options')
        {
            $insert_srg = "insert into ttrepro_calculate2 (customer_id,item_id,product_id,type,code,value,code_str,value_str,tar,active ) 
                              values
                           ('".$customer_id."','".$item_id."','".$product_id."','".$type."','".$code."','".$value."','".$select_title."','".$value."',now(),1)";
            $writeConnection->query($insert_srg);

        }
      
      
    }




?>