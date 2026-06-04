<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
    
    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');
    
    
    $srg =  "select item_id,qty,product_id from sales_flat_quote_item where width is NULL";
    $result = $readConnection->fetchAll( $srg);
    
    
    
    foreach ($result as $ress){

        $srg2 = "select product_id,code,value  from sales_flat_quote_item_option  where item_id = ".$ress['item_id']." and value not like '%:%' and value not like '%,%' and  value not like '%-%' and value <> 0;";
        
        $results = $readConnection->fetchAll($srg2);
        
        $output = [];
        
        foreach ($results as $res){
            $code   = $res["code"];
            $value  = $res["value"];
            
            $code_id = explode("_",$code)[1];
            
            $code_srg = "SELECT title FROM  catalog_product_option_title WHERE option_id = ".$code_id;
            $code_str = $readConnection->fetchOne($code_srg);
            
            $day;
            $oplage;
            $width;
            $length;
            $material;
            
            
            
            if ($code_str == 'Formaat'){
                $value_srg = "SELECT title FROM  catalog_product_option_type_title where option_type_id = ".$value;
                $value_str = $readConnection->fetchOne($value_srg);
                
                
                
                $output[$code_str] = $value_str;
                $bol = explode("x",$value_str);
                $width = $bol[0];
                $width = trim(str_replace("cm","",$width));
                
                $length = $bol[1];
                $length = trim(str_replace("cm","",$length));
                
                
            }
            if ($code_str == 'Materiaal'){
                $value_srg = "SELECT title FROM  catalog_product_option_type_title where option_type_id = ".$value;
                $value_str = $readConnection->fetchOne($value_srg);
                $output[$code_str] = $value_str;
                $material = $value_str;
            }
            if ($code_str == 'Aantal orgineel'){
                $output[$code_str] = $value;
                $oplage = (int)$value;
                $qty    = (int)$ress["qty"];
                
                $qty = $oplage * $qty;
                
            }
            if ($code_str == 'Productiedagen'){
                $output[$code_str] = $value;
                $day = $value;
                
            }
            if ($code_str == 'Breedte'){
                $output[$code_str] = $value;
                $width = $value;
            }
            if ($code_str == 'Hoogte'){
                $output[$code_str] = $value;
                $length = $value;
            }
        }
        
        if (strlen($day) == 0){
            $day = 99;
        }
        
        $if_groupped_srg = "select  count(product_id) from infogratic_ifgroupped where product_id = ".$ress['product_id']." and material_name = '".$material."' and groupped = 1";
        $groupped = $readConnection->fetchOne($if_groupped_srg);
        
        
        
        $update_srg = "update sales_flat_quote_item set width = ".$width.",length = ".$length.",material='".$material."',day=".$day.",oplage=".$oplage.",extra_fee = 0,top_acs = 0,groupped = ".$groupped." where item_id = ".$ress["item_id"];
        echo $update_srg."<br>";
        $writeConnection->query($update_srg);
        
        
        
        //var_dump($output);
        
        
        //echo "Width ---".$width."<br>";
        //echo "Length ---".$length."<br>";
        //echo "Day ---".$day."<br>";
        //echo "Material ---".$material."<br>";
       // echo "Oplage ---".$oplage."<br>";
       // echo "Qty ---".$qty."<br>";
        
    }
    
    
    
    
    
    

    ?>
