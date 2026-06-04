<?php
include("connection.php");
include("fetch.php");

file_put_contents("set_pt.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);
  
$cart_id    = $_POST["c"];
file_put_contents("set_pt.txt",$cart_id.PHP_EOL,FILE_APPEND);

$yapilacaklar_srg = "select  pt,name,item_id,product_id from quote_item  where  (pt is NULL or pt = '') and quote_id = ?";
$yapilacaklar = fetchall_s($mysqli,$yapilacaklar_srg,$cart_id);

if (count($yapilacaklar) > 0)
{
    foreach ($yapilacaklar as $yap)
    {
        $product_id = $yap["product_id"];
        $srg = "SELECT (SELECT value FROM eav_attribute_option_value WHERE option_id = t1.value) as pr FROM catalog_product_entity_int AS t1 
        WHERE t1.entity_id = ?  AND t1.attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'producttype')";
        $pr = fetchOne_s($mysqli,$srg,$product_id,"pr");
        $pname = strtoupper($pr);
        $pname = str_replace(",","",$pname);
        $pname = str_replace(".","",$pname);
        $pname = str_replace("(","",$pname);
        $pname = str_replace(")","",$pname);
        $pname = str_replace("/","",$pname);
        $pname = str_replace("+","",$pname);
        $pname = str_replace("-","",$pname);
        $pname = str_replace(" ","",$pname);
        
        $item_id = $yap["item_id"];
        
        $update_srg = "update quote_item set pt = '" + $pname + "' where  quote_id = ? and item_id = ".$item_id;
        file_put_contents("set_pt.txt",$update_srg.PHP_EOL,FILE_APPEND);
        insert_query_s($mysqli,$update_srg,$cart_id);
        
        $update_srg2 = "update quote_item set price_0 = 0,price_1 = 0,price_2 = 0,price_3 = 0,price_4 = 0,price_5 = 0,price_6 = 0, price_7 = 0,price_8 = 0,price_9 = 0,price_10 = 0,hes_mode = null,hes_rate = null where quote_id = ? and pt = '" + $pname + "'";
        insert_query_s($mysqli,$update_srg2,$cart_id);
        
    }
}

?>