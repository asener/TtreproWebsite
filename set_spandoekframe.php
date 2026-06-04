<?php
//include("code/productionprocess/connection.php");
//include("code/productionprocess/connection_local.php");
//include("code/productionprocess/fetch.php");


echo "set spandoekframe";


$srg        = "select * from kontrol9_0 limit 1";
$result     = fetchAll($mysqlitt,$srg);
//Stormfix
if (count($result) > 0)
{
    foreach ($result as $res)
    {
        $order_id2          = $res["order_id2"];
        $item_id            = $res["item_id"];
        $product_options2   = $res["product_options2"];
        if (strlen($product_options2) > 0)
        {
            $arr = unserialize($product_options2);
            if (is_array($arr))
            {
                if (array_key_exists("options",$arr))
                {
                    $options_array = $arr["options"];
                    $width  = (float)get_value($options_array, "Breedte");
                    $height = (float)get_value($options_array, "Hoogte");
                    
                    $width = $width - 5;
                    $height = $height - 5;
                    
                    $new_arr2 = [];
                    $new_arr2["atr_def"] = "Formaat Materiaal";
                    $new_arr2["atr_val"] = $width."x".$height."cm";
                    
                    $arr["options"][] = $new_arr2;
                }
            }
            
            $entity_id_srg = "select entity_id from sales_order where increment_id = '".$order_id2."'";
            $entity_id = fetchOne($mysqlitt,$entity_id_srg);
            
            $new_serialized = serialize($arr);
            //echo $new_serialized;
             $update_srg = "update sales_order_item set product_options2 = '" . $new_serialized . "' where order_id = ".$entity_id." and  item_id = " . $item_id;
            echo $update_srg;
            $mysqlitt->query($update_srg);
    
    
            //exit;
        }
    }
}

$srg1        = "select * from kontrol9_1 limit 1";
$result1     = fetchAll($mysqlitt,$srg1);
//Stormfix
if (count($result1) > 0)
{
    foreach ($result1 as $res1)
    {
        $order_id2          = $res1["order_id2"];
        $item_id            = $res1["item_id"];
        $product_options2   = $res1["product_options2"];
        if (strlen($product_options2) > 0)
        {
            $arr = unserialize($product_options2);
            if (is_array($arr))
            {
                if (array_key_exists("options",$arr))
                {
                    $options_array = $arr["options"];
                    $width  = (float)get_value($options_array, "Breedte");
                    $height = (float)get_value($options_array, "Hoogte");
                    
                    $width = $width - 20;
                    $height = $height - 20;
                    
                    $new_arr2 = [];
                    $new_arr2["atr_def"] = "Formaat Materiaal";
                    $new_arr2["atr_val"] = $width."x".$height."cm";
                    
                    $arr["options"][] = $new_arr2;
                }
            }
            
            $entity_id_srg = "select entity_id from sales_order where increment_id = '".$order_id2."'";
            $entity_id = fetchOne($mysqlitt,$entity_id_srg);
            
            $new_serialized = serialize($arr);
            //echo $new_serialized;
             $update_srg = "update sales_order_item set product_options2 = '" . $new_serialized . "' where order_id = ".$entity_id." and  item_id = " . $item_id;
            echo $update_srg;
            $mysqlitt->query($update_srg);
    
    
            //exit;
        }
    }
}

/*function get_value($array, $str)
{
    foreach ($array as $arr) {
        $atr_def = $arr["atr_def"];
        $atr_val = $arr["atr_val"];

        if ($atr_def == $str) {
            return $atr_val;
        }
    }
}*/





?>