<?php
$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");
$mysqli3 = new mysqli("195.201.203.24", "tcechcaawa", "w62hPDz5sz", "tcechcaawa");
include("code/productionprocess/fetch.php");

$quote_item_id = 10005;

function get_sheet_links($mysqlitt,$quote_item_id)
{
    $srg = "select product_options2 from sales_order_item where quote_item_id = ".$quote_item_id;
    $product_options2 = fetchOne($mysqlitt,$srg);
    
    $serialized_option_array = unserialize($product_options2);
    $formaat = "";
    $options = $serialized_option_array["options"];
    $formaat = get_value($options,"Formaat");
    $formaat = str_replace(" ","",$formaat);
    
    $product_name_srg = "select name from sales_order_item where quote_item_id = ".$quote_item_id;
    $product_name = fetchOne($mysqlitt,$product_name_srg);
    
    $srg = "select file_link,thumbnail_link from sheet_links where product = '".$product_name."' and size = '".$formaat."'";
    $sheet_links = fetchAll($mysqlitt,$srg);
    if (count($sheet_links) > 0)
    {
        $sheet_links = $sheet_links[0];
    }
    return $sheet_links;
}








function get_value($array, $str)
{
    foreach ($array as $arr) {
        $atr_def = $arr["atr_def"];
        $atr_val = $arr["atr_val"];

        if ($atr_def == $str) {
            return $atr_val;
        }
    }
}

?>