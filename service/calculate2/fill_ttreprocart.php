<?php

$delete_srg = "delete from ttrepro_calcart where cart_id = ".$cart_id;
$writeConnection->query($delete_srg);

$srg = "INSERT INTO ttrepro_calcart (cart_id,item_id,qty,product_id,day,material_name,system,m2price,mtulprice,acsprice,systemprice,qtyprice,width,length,formaat)
        SELECT quote_id,item_id,qty,product_id, 
        (SELECT value  FROM ttrepro_calculate1 WHERE item_id = t1.item_id AND code_str = 'Productiedagen') AS day,
        (SELECT value_str  FROM ttrepro_calculate1 WHERE item_id = t1.item_id AND (code_str = 'Materiaal' OR code_str = 'Model')) AS material,
        (select value_str from ttrepro_calculate1 where item_id = t1.item_id and (code_str = 'Cassette')) as system
        
        ,0,0,0,0,0,0,0,0
        FROM sales_flat_quote_item AS t1 
        WHERE t1.quote_id =".$cart_id;
$writeConnection->query($srg);

$mat_srg = "select item_id,product_id from ttrepro_calcart AS t1 where material_name is NULL;";
$mats = $readConnection->fetchAll($mat_srg);

foreach ($mats as $mat){
  $item_id = $mat["item_id"];
  $product_id = $mat["product_id"];
  
  $mat_name = '';
  if ($mat_name == ''){
    $mat_name = $readConnection->fetchOne("select value_str from ttrepro_calculate1 where cart_id =" .$cart_id." and item_id = ".$item_id." and code_str = 'Materiaal' and active = 1");
  }
  if ($mat_name == '')
  {
    $mat_name = $readConnection->fetchOne("select value_str from ttrepro_calculate1 where cart_id =" .$cart_id." and item_id = ".$item_id." and code_str = 'Model' and active = 1");
  }
  if ($mat_name == '')
  {
           $obj = Mage::getModel('catalog/product');
           $_product = $obj->load($product_id); 
           $mat_name =  $_product->getMatName();
           $mat_name = $readConnection->fetchOne("select value from ttrepro_calculate2 where active = 1 and code_str = '".$mat_name."'");
  }
  
  if ($mat_name == ''){
      $obj = Mage::getModel('catalog/product');
           $_product = $obj->load($product_id); 
           $mat_name =  $_product->getName();
  }
  
  $update_srg = "update ttrepro_calcart set material_name = '".$mat_name."' where item_id = ".$item_id;
  $writeConnection->query($update_srg);
}

$srg2 = "select * from ttrepro_calcart where system is NULL and cart_id = ".$cart_id;
$result2 = $readConnection->fetchAll($srg2);
foreach ($result2 as $res2){
  $material_name = $res2["material_name"];
  
  $var_mi = (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_ifgroupped WHERE material_name = '".$material_name."'");
  if ($var_mi > 0){
    $update_srg = "update ttrepro_calcart set ifgroupped = 1 where material_name = '".$material_name."' and system is NULL  and cart_id = ".$cart_id;
    $writeConnection->query($update_srg);
  }
  
}







?>