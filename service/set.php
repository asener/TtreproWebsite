<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');

    
    $srx = "select quote_item_id from sales_flat_order_item where product_options2 is NULL";
    $srcol = $readConnection->fetchCol($srx);
    
    foreach ($srcol as $sr){
    $srg = "select product_options from sales_flat_order_item where quote_item_id = ".$sr;
    $snc = $readConnection->fetchOne($srg);
    
    $product_id_srg = "select product_id from sales_flat_order_item where quote_item_id = ".$sr;
    $product_id = $readConnection->fetchOne($product_id_srg);

    //echo $snc;

    $serialized_arr = unserialize($snc);
    //var_dump($serialized_arr);

    //var_dump($serialized_arr["options"]);

    $yeni_options = [];
    $eski_options = $serialized_arr["options"];
    
   
    
    $forbidden_title_srg = "select atr from forbidden_title";
    $forbidden_title = $readConnection->fetchCol($forbidden_title_srg);
    

    
    
    
    $opt = option_varmi($serialized_arr["options"]);
   
    if ($opt == 0){
        foreach ($eski_options as $eski_opt){
            $label          = $eski_opt["label"];
            $value          = $eski_opt["value"];
            $print_value    = $eski_opt["print_value"];
            $option_id      = $eski_opt["option_id"];
            $option_type    = $eski_opt["option_type"];
            $option_value   = $eski_opt["option_value"];
            $custom_view    = $eski_opt["custom_view"];
            if (!in_array($label,$forbidden_title) &&  ($value !== "0")){
                $arr = [];
                $arr["label"]           = $eski_opt["label"];
                $arr["value"]           = $eski_opt["value"];
                $arr["print_value"]     = $eski_opt["print_value"];
                $arr["option_id"]       = $eski_opt["option_id"];
                $arr["option_type"]     = $eski_opt["option_type"];
                $arr["option_value"]    = $eski_opt["option_value"];
                $arr["custom_view"]     =  $eski_opt["custom_view"];
                $yeni_options[] = $arr;
            }
        }
    }
    if ($opt == 1){
        $dizi = [];
        for ($i = 1000; $i < 1090;$i++)
        {
            $dizi[] = $i;
        }
        $dizi_ar = implode(",", $dizi);
        $forbidden_title_arr = implode("','",$forbidden_title);
        
        $srg = "select t1.title from catalog_product_option_title as t1 left join catalog_product_option as t2 on t1.option_id = t2.option_id where t2.sort_order not in (".$dizi_ar.") and  t1.store_id = 0 and t2.product_id = ".$product_id." and t1.title not in ('".$forbidden_title_arr."') order by t2.sort_order";
        
        
        $izinli_title = $readConnection->fetchCol($srg);
        
        
        var_dump(option_value($serialized_arr["options"]));

        
        
        foreach ($eski_options as $eski_opt){
            $label          = $eski_opt["label"];
            $value          = $eski_opt["value"];
            $print_value    = $eski_opt["print_value"];
            $option_id      = $eski_opt["option_id"];
            $option_type    = $eski_opt["option_type"];
            $option_value   = $eski_opt["option_value"];
            $custom_view    = $eski_opt["custom_view"];
            if (in_array($label,$izinli_title) || in_array($option_id,option_value($serialized_arr["options"]))){
                $arr = [];
                $arr["label"]           = $eski_opt["label"];
                $arr["value"]           = $eski_opt["value"];
                $arr["print_value"]     = $eski_opt["print_value"];
                $arr["option_id"]       = $eski_opt["option_id"];
                $arr["option_type"]     = $eski_opt["option_type"];
                $arr["option_value"]    = $eski_opt["option_value"];
                $arr["custom_view"]     =  $eski_opt["custom_view"];
                $yeni_options[] = $arr;
            }
        }
        
        
        
        
        
        
        
    }

    
    $serialized_arr["options"] = $yeni_options;
    $last_serialized =  serialize($serialized_arr);
        
        $last_serialized = str_replace("'","''",$last_serialized);


   // echo $last_serialized;
        $update_srg = "update sales_flat_order_item set product_options = '".$last_serialized."',product_options2 = '".$last_serialized."' where quote_item_id = ".$sr;
        
        echo $update_srg."<br>";
        
        $writeConnection->query($update_srg);

    }

    
    
    function option_varmi($arr){
        $snc = 0;
        foreach ($arr as $ar){
            $label = $ar["label"];
            $value = $ar["value"];
            $option_id = $ar["option_id"];
            
            if ($label == 'Options'){
                $snc = 1;
            }
            
        }
        return $snc;
    }
    
    function option_value($arr){
        
        $val = "";
        foreach ($arr as $ar){
            $label = $ar["label"];
            $value = $ar["value"];
            $option_id = $ar["option_id"];
            
            if ($label == 'Options'){
                $val = $value;
            }
            
        }
        
        return explode(",",$val);
        
    }




?>
