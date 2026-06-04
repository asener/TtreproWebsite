<?php
    $result = $readConnection->fetchAll("select * from ttrepro_calculate2 where item_id = ".$num);
    
    foreach ($result as $res)
    {
        $type = $res["type"];
        $code = $res["code"];
      
        if ($type== 'select')
        {
            $select_title = $readConnection->fetchOne("SELECT title FROM catalog_product_option_title WHERE option_id = ".$code);
            $update_srg = "update ttrepro_calculate2 set code_str = '".$select_title."',value_str = value where type = 'select' and item_id = '".$num."' and code = ".$code;
            $writeConnection->query($update_srg);
        }
        if ($type == 'options')
        {
            $select_title = $readConnection->fetchOne("SELECT title FROM catalog_product_option_title WHERE option_id = ".$code);
            $update_srg = "update ttrepro_calculate2 set code_str = '".$select_title."',value_str = value where type = 'options' and item_id = '".$num."' and code = ".$code;
            $writeConnection->query($update_srg);
        }
      
      
    }




?>