<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');


$atr_arr = ["Cassette","Materiaal","Model"];

$products = $readConnection->fetchCol("select entity_id from catalog_product_entity");

  $product = Mage::getModel('catalog/product')->load(957);
foreach ($product->getOptions() as $_option) {
       $values = $_option->getValues();
        var_dump($values);
  exit;
    
        foreach ($values as $v) {
            print_r($v->getTitle());
            echo "<br />";
        }
    }
exit;


foreach ($products as $product_id){
  echo $product_id;
  $product = Mage::getModel('catalog/product')->load($product_id);
  var_dump($product->getOptions());
  exit;


    foreach ($product->getOptions() as $o) {
        $optionType = $o->getType();
        echo 'Type = '.$optionType;

        if ($optionType == 'drop_down') {
            $values = $o->getValues();

            foreach ($values as $k => $v) {
                print_r($v);
            }
        }
        else {
            print_r($o);
        }
    }


    exit;

}








?>