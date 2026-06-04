<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');


/*$sorgu = "select * from matrix_product_price where product_type = 'roll-up_banner' and atr_1 = 'Budget' and atr_2 = 'M(80x200)' and atr_3 = 'Zeildoek' and day = 'Same' order by qty asc";*/

$atr_1 = (string)"Budget";
$atr_2 = (string)"M(80x200)";
$sorgu = "select * from matrix_product_price where gun = 'sameday'";// where day = 'Same'"  ;

echo $sorgu;
echo "<br>";

$sonuc = $readConnection->fetchAll($sorgu);

var_dump($sonuc);






?>