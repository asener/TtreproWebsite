<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$srg = "SELECT product_options FROM sales_flat_order_item WHERE order_id = 12205 AND quote_item_id = 28372";
$product_options = $readConnection->fetchOne($srg);

$production_arr = unserialize($product_options);



$new_option_arr = [];

$arr0 = [];
$arr0["label"] = "Type baniervlag";
$arr0["value"] = "Staand model";
$arr0["option_type"] = "field";
$arr0["option_id"] = 99999;
$new_option_arr[] = $arr0;

$arr1 = [];
$arr1["label"] = "Formaat";
$arr1["value"] = "100x300cm";
$arr1["option_type"] = "field";
$arr1["option_id"] = 99999;
$new_option_arr[] = $arr1;

$arr2 = [];
$arr2["label"] = "Afwerking bovenzijde";
$arr2["value"] = "Met tunnel";
$arr2["option_type"] = "field";
$arr2["option_id"] = 99999;
$new_option_arr[] = $arr2;

$arr3 = [];
$arr3["label"] = "Materiaal";
$arr3["value"] = "Flag 115 grams";
$arr3["option_type"] = "field";
$arr3["option_id"] = 99999;
$new_option_arr[] = $arr3;

$arr4 = [];
$arr4["label"] = "Afwerking zijde";
$arr4["value"] = "Links";
$arr4["option_type"] = "field";
$arr4["option_id"] = 99999;
$new_option_arr[] = $arr4;

$arr5 = [];
$arr5["label"] = "Aantal orgineel";
$arr5["value"] = "1";
$arr5["option_type"] = "field";
$arr5["option_id"] = 99998;
$new_option_arr[] = $arr5;

$arr6 = [];
$arr6["label"] = "Productiedagen";
$arr6["value"] = "4";
$arr6["option_type"] = "field";
$arr6["option_id"] = 99998;
$new_option_arr[] = $arr6;

$arr6 = [];
$arr6["label"] = "leverdatum";
$arr6["value"] = "Maandag 8-2-2021";
$arr6["option_type"] = "field";
$arr6["option_id"] = 99998;
$new_option_arr[] = $arr6;

$production_arr["options"] = $new_option_arr;
$serial = serialize($production_arr);

$update_srg = "update sales_flat_order_item set product_options = '".$serial."' ,product_options2 = '".$serial."' WHERE order_id = 12205 AND quote_item_id = 28372";
$writeConnection->query($update_srg);

?>