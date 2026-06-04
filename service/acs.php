<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

$srg = "SELECT entity_id FROM catalog_product_entity";
$result = $readConnection->fetchCol($srg);

$mat_dizi = [];
foreach ($result as $res){
    $product = Mage::getModel('catalog/product')->load($res);
    $product_name = $product->getName();
    $options = $product->getProductOptionsCollection();

  if (isset($options)) 
  {
    
     $material_name = ""; 
     $material_id = "";
    
           foreach ($options as $o)
      {
         $title = $o->getTitle();
          $option_id = $o->getOptionId();
             

             if ($title == 'Materiaal'){
                $material_id = $option_id;
             }
             if ($title == 'Model'){
                $material_id = $option_id;
             }
             if ($title == 'Cassette'){
                $material_id = $option_id;
             }
        
         
      } 
  
    if ($material_id == ''){
      $material_name = $product_name;
      $mat_dizi[] = $material_name;
    }
    else{
         $srg = "SELECT TRIM(t2.title) FROM catalog_product_option_type_value AS t1 
                    LEFT JOIN catalog_product_option_type_title AS t2 
                    ON t2.option_type_id = t1.option_type_id

                    WHERE t1.option_id = ".$material_id." AND t2.store_id = 0"; 
      
        $result2 = $readConnection->fetchCol($srg);
        foreach ($result2 as $res2){
            $res2 = str_replace("..","",$res2);
            $res2 = str_replace(".","",$res2);
            $mat_dizi[] = trim($res2);
        }
     
        
    }
  }
}
$mat_dizi = array_unique($mat_dizi);

$cat_dizi = $readConnection->fetchCol("SELECT DISTINCT(TRIM(material)) FROM acs_ship");

$arra = array_diff($mat_dizi,$cat_dizi);

foreach ($arra as $arr){
  echo "---".$arr."----<br>";
}








?>