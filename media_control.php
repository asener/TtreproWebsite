<?php
$srg = "SELECT * FROM kontrolmateriaaleksik";
$result = fetchAll($mysqlitt, $srg);

if (count($result) > 0)
{
    foreach ($result as $row)
    {
        
        $entity_id      = $row["entity_id"];
        $increment_id   = $row["increment_id"];
        
        $quote_item_id = $row["quote_item_id"];
        $name = $row["name"];
        $product_options2 = $row["product_options2"];
        $product_name2 = strtolower($name);

        if (strpos($product_name2, "puntvlag") !== false) {
            echo "puntvlag" . PHP_EOL;
            set_puntvlag_option($mysqlitt, $quote_item_id, $product_options2,$entity_id,$increment_id);

        } else if (strpos($product_name2, "wimpel") !== false) {
            echo "wimpel" . PHP_EOL;
            set_wimpel_option($mysqlitt, $quote_item_id, $product_options2,$entity_id,$increment_id);

        } else if (strpos($product_name2, "vlag") !== false) {
            echo "vlag" . PHP_EOL;
            set_vlag_option($mysqlitt, $quote_item_id, $product_options2,$entity_id,$increment_id);

        } else if (strpos($product_name2, "banner") !== false) {
            echo "banner" . PHP_EOL;
            set_banner_option($mysqlitt, $quote_item_id, $product_options2,$entity_id,$increment_id);

        } else if (strpos($product_name2, "spandoek") !== false) {
            echo "banner" . PHP_EOL;
            set_banner_option($mysqlitt, $quote_item_id, $product_options2,$entity_id,$increment_id);

        }



    }
}

function set_puntvlag_option($mysqli, $_item_id, $product_options2,$entity_id,$increment_id)
{
    $_item_id_srg = "select item_id from sales_order_item where quote_item_id = " . $_item_id;
    $item_id = fetchOne($mysqli, $_item_id_srg);

    $serialized_option_array = unserialize($product_options2);

    $q_id = $serialized_option_array["q_id"];
    $options = $serialized_option_array["options"];

    $new_arr = [];
    $new_arr["atr_def"] = "Materiaal";
    $new_arr["atr_val"] = "Flag";

    $options[] = $new_arr;

    $new_arr2 = [];
    $new_arr2["atr_def"] = "afwerking boven";
    $new_arr2["atr_val"] = "band touw en lusje";

    $options[] = $new_arr2;

    $new_array = [];
    $new_array["q_id"] = $q_id;
    $new_array["options"] = $options;

    $srlzd = serialize($new_array);

    $update_srg = "update sales_order_item set product_options2 = '" . $srlzd . "' where order_id = ".$entity_id." and item_id = " . $item_id;
    echo $update_srg;
    $mysqli->query($update_srg);
}


function set_banner_option($mysqli, $_item_id, $product_options2,$entity_id,$increment_id)
{
    $_item_id_srg = "select item_id from sales_order_item where quote_item_id = " . $_item_id;
    $item_id = fetchOne($mysqli, $_item_id_srg);

    $serialized_option_array = unserialize($product_options2);

    $q_id = $serialized_option_array["q_id"];
    $options = $serialized_option_array["options"];

    $new_arr = [];
    $new_arr["atr_def"] = "Materiaal";
    $new_arr["atr_val"] = "Spandoek";
    $options[] = $new_arr;

    $new_arr2 = [];
    $new_arr2["atr_def"] = "Afwerking voor alle zijden / per zijde";
    $new_arr2["atr_val"] = "Voor alle zijden";
    $options[] = $new_arr2;

    $new_arr3 = [];
    $new_arr3["atr_def"] = "Gewenste afwerking";
    $new_arr3["atr_val"] = "Ringen";
    $options[] = $new_arr3;

    $new_arr4 = [];
    $new_arr4["atr_def"] = "Positie ringen";
    $new_arr4["atr_val"] = "Om de 50cm";
    $options[] = $new_arr4;

    $new_array = [];
    $new_array["q_id"] = $q_id;
    $new_array["options"] = $options;

    $srlzd = serialize($new_array);

    $update_srg = "update sales_order_item set product_options2 = '" . $srlzd . "' where order_id = ".$entity_id." and  item_id = " . $item_id;
    echo $update_srg;
    $mysqli->query($update_srg);
}



function set_wimpel_option($mysqli, $_item_id, $product_options2,$entity_id,$increment_id)
{
    $_item_id_srg = "select item_id from sales_order_item where quote_item_id = " . $_item_id;
    $item_id = fetchOne($mysqli, $_item_id_srg);

    $serialized_option_array = unserialize($product_options2);

    $q_id = $serialized_option_array["q_id"];
    $options = $serialized_option_array["options"];


    $new_arr = [];
    $new_arr["atr_def"] = "Materiaal";
    $new_arr["atr_val"] = "Flag";

    $options[] = $new_arr;

    $new_arr2 = [];
    $new_arr2["atr_def"] = "afwerking boven";
    $new_arr2["atr_val"] = "band touw en lusje";

    $options[] = $new_arr2;

    $new_array = [];
    $new_array["q_id"] = $q_id;
    $new_array["options"] = $options;

    $srlzd = serialize($new_array);

    $update_srg = "update sales_order_item set product_options2 = '" . $srlzd . "' where  order_id = ".$entity_id." and  item_id = " . $item_id;
    echo $update_srg;
    $mysqli->query($update_srg);
}
function set_vlag_option($mysqli, $_item_id, $product_options2,$entity_id,$increment_id)
{
    $_item_id_srg = "select item_id from sales_order_item where quote_item_id = " . $_item_id;
    $item_id = fetchOne($mysqli, $_item_id_srg);

    $serialized_option_array = unserialize($product_options2);


    $q_id = $serialized_option_array["q_id"];
    $options = $serialized_option_array["options"];
    $formaat = get_value($options, "Formaat");

    if (in_array($formaat, ["20x30cm", "40x60cm", "50x75cm", "70x100cm", "80x120cm"])) {
        $new_arr = [];
        $new_arr["atr_def"] = "Materiaal";
        $new_arr["atr_val"] = "Flag";

        $options[] = $new_arr;

        $new_arr2 = [];
        $new_arr2["atr_def"] = "afwerking links";
        $new_arr2["atr_val"] = "band met touw en lusje";

        $options[] = $new_arr2;
    }

    if (in_array($formaat, ["100x150cm", "120x180cm", "150x225cm", "200x300cm", "225x350cm", "300x450cm"])) {
        $new_arr = [];
        $new_arr["atr_def"] = "Materiaal";
        $new_arr["atr_val"] = "Flag";

        $options[] = $new_arr;

        $new_arr2 = [];
        $new_arr2["atr_def"] = "afwerking links";
        $new_arr2["atr_val"] = "band met haakje";

        $options[] = $new_arr2;
    }

    $new_array = [];
    $new_array["q_id"] = $q_id;
    $new_array["options"] = $options;

    $srlzd = serialize($new_array);

    $update_srg = "update sales_order_item set product_options2 = '" . $srlzd . "' where order_id = ".$entity_id." and  item_id = " . $item_id;
    echo $update_srg;
    $mysqli->query($update_srg);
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