<?php
    
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');

    $forbidden_title = ["uit standaard formaten of voer zelf je formaat in (B x H cm)","Calculate","Productiedagen","Options","go on"];


    $srg_a = "select quote_id from infogratic_uploadfilelist where serialized2 is NULL";
    $srg_arr = $readConnection->fetchCol($srg_a);

    foreach ($srg_arr as $srg_ax){

    $srg = "select product_id,quote_item_id,product_options,
                (select (select value  from eav_attribute_option_value where option_id = t1.value) as atr_val from catalog_product_entity_int as t1 
            where entity_id = t2.product_id and attribute_id = (select attribute_id from eav_attribute where attribute_code = 'product_type')) as product_type 
            from sales_flat_order_item as t2 where quote_item_id = ".$srg_ax;
    $result = $readConnection->fetchAll($srg);
    $output_arr = [];
    $output_arr2 = [];    

    foreach ($result as $res){
        $product_id     = $res["product_id"];
        $quote_item_id  =  $res["quote_item_id"];
        $product_options = $res["product_options"];
        $product_type = $res["product_type"];

        $product_options = unserialize ($product_options )["options"];

       
        $opt = option_varmi($product_options); 
       ;
 

        if ($opt == 0){
            foreach ($product_options as $product_opt){
                $label = $product_opt["label"];
                $value = $product_opt["value"];
                $option_id = $product_opt["option_id"];

                if (!in_array($label,$forbidden_title)){
                    if ($value !== "0"){
                        $output_arr[$label] = $value;
                        $output_arr2[] = $label;
                    }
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

            $srg = "select t1.title from catalog_product_option_title as t1 
                     left join catalog_product_option as t2 
                    on t1.option_id = t2.option_id 
                    where t2.sort_order not in (".$dizi_ar.") and  t1.store_id = 0 and t2.product_id = ".$product_id." and 
                            t1.title not in ('".$forbidden_title_arr."')
                            order by t2.sort_order";

           
            $izinli_title = $readConnection->fetchCol($srg); 

           
            
            foreach ($product_options as $product_opt){
                $label = $product_opt["label"];
                $value = $product_opt["value"];
                $option_id = $product_opt["option_id"];

                

                if (in_array($label,$izinli_title) || in_array($option_id,option_value($product_options))){
                   
                        $output_arr[$label] = $value;
                        $output_arr2[] = $label;
                   
                }
            }
        }
        var_dump($output_arr);
        $ser = serialize($output_arr);
        echo $ser;

        $ser2 = serialize($output_arr2);

        $update_srg = "update infogratic_uploadfilelist set serialized = '".$ser."' where quote_id = ".$srg_ax;
        $writeConnection->query( $update_srg);

        $update_srg2 = "update infogratic_uploadfilelist set serialized2 = '".$ser2."' where quote_id = ".$srg_ax;
    
        $writeConnection->query( $update_srg2);

    }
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