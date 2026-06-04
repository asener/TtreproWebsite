<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');

  $quote_id = 199;
  $srg = "SELECT product_options FROM sales_flat_order_item WHERE quote_item_id = ".$quote_id;
  $options = unserialize($readConnection->fetchOne($srg))["options"];
  
  

  var_dump(filter_opts($options,$quote_id,$readConnection));

function filter_opts($options,$quote_id,$readConnection){
       $product_id = $readConnection->fetchOne("SELECT product_id FROM sales_flat_order_item WHERE quote_item_id = ".$quote_id);
      $Options = [];
  
      foreach ($options as $opt){
        if ($opt["label"] == 'Options'){
            $Options = explode(",",$opt["value"]);
        }
      }
      
      $product = Mage::getModel('catalog/product')->load($product_id); 

      $productType = $product->getAttributeText('product_type');

      $aksesuarlar = $readConnection->fetchCol("SELECT option_id FROM catalog_product_option WHERE product_id = ".$product_id." AND sort_order >= 1000 AND TYPE = 'field'");

      $yasakli = [];

      if ($productType == 'spandoekframe'){
        $yasakli = [];
      }
      else{
        $yasakli = array_diff($aksesuarlar,$Options);
      }
      $ops = [];
      foreach ($options as $opti){
          $label = $opti["label"];
          $value = $opti["value"];
          $option_id = $opti["option_id"];
          if (!in_array($option_id,$yasakli)){
              if ($value !== '0')
              {
                 $new_arr = [];
                 $new_arr["value"] = $value;
                 $new_arr["label"] = $label;
                 $ops[] = $new_arr;
              }

          }
      }
  return $ops;
}









?>