<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$entity_id = 943;
$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

$sorgu = "select product_template from matrix_product_template where entity_id = ".$entity_id;
$snc = $readConnection->fetchOne($sorgu);

$json = json_decode($snc);
$day_definition = $json[0]->productiagen;

$atr_1 = "Budget";
$atr_2 = "M (80x200)";
$atr_3	= "Zeildoek";


$day_arr = explode(",", $day_definition);

$kriter = "";

foreach ($day_arr as $day_arx) {
	$parca = explode("|",$day_arx);
	$parca = $parca[0];
	$kriter .= " (select price from matrix_product_price  where atr_1 = '".$atr_1."' and atr_2 = '".$atr_2."' and atr_3 = '".$atr_3."' and entity_id = ".$entity_id." and day = ".$parca." and qty = t1.qty) as price_".$parca.",";
}

$kriter = substr($kriter, 0, strlen($kriter) - 1);


$sorgu = "select qty, ".$kriter." from matrix_product_price as t1 where atr_1 = '".$atr_1."' and atr_2 = '".$atr_2."' and atr_3 = '".$atr_3."' and entity_id = ".$entity_id;
echo $sorgu;


?>