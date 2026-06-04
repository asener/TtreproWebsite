<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();
  
$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$materials = Mage::getStoreConfig('matrixprice2/matrixprice2/matrixprice_text10');
$materials_a =explode(",",$materials);
$materials = "'".implode("','",$materials_a)."'";

$sql = "SELECT *  FROM 
        (SELECT t1.option_id,(SELECT title FROM catalog_product_option_title WHERE option_id = t1.option_id) AS option_title,t1.option_type_id,
        (SELECT title FROM catalog_product_option_type_title WHERE option_type_id =  t1.option_type_id) value
        from catalog_product_option_type_value AS t1 ) AS t2 
            WHERE t2.option_title IN (".$materials.") ORDER BY option_id asc";

$result = $readConnection->fetchAll($sql);

$option_id_arr = [];
$material_arr = [];

foreach ($result as $res){
    $option_id  = $res["option_id"];
    $value      = $res["value"];
    $option_id_arr[] = $option_id;
    $material_arr[]  = trim($value);
}
    $option_id_arr = array_unique($option_id_arr);
    $material_arr = array_unique($material_arr);

    $option_ids = implode(",",$option_id_arr);


$sql_2 = "SELECT * FROM (SELECT (SELECT VALUE FROM catalog_product_entity_varchar WHERE entity_id = t2.entity_id AND attribute_id = 71) name FROM catalog_product_entity AS t2 WHERE entity_id NOT IN (

SELECT product_id FROM catalog_product_option WHERE option_id IN (".$option_ids."))) AS t3 WHERE t3.NAME <> 'Shipment'";

$names = $readConnection->fetchCol($sql_2);
foreach ($names as $name){
  $material_arr[] = trim($name);
}

$material_arr = array_unique($material_arr);

$material_arr_text  = "'".implode("','",$material_arr)."'";

$sil_srg = "delete from infogratic_price_for_product where product_name not in (".$material_arr_text.")";
$writeConnection->query($sil_srg);
echo $sil_srg;


?>