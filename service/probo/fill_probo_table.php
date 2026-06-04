<?php
require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

//fill_price_table("blockout",$writeConnection,$readConnection);
fill_parent("blockout",2,$readConnection,$writeConnection);
function fill_parent($product_name,$level,$readConnection,$writeConnection)
{
    $srg = "select * from probo_price where product_name = '".$product_name."'  and atr_".$level."_id > 0 and atr_".($level - 1)."_id is null limit 10000";
    $result = $readConnection->fetchAll($srg);
  
    if (count($result) > 0)
    {
      foreach ($result as $res)
      {
          $atr_id = $res["atr_".$level."_id"];
          $id     = $res["id"];
        
          $srg = "select * from probo_hie where id = (select parent_id from probo_hie where id = ".$atr_id.")";
       
        
          $result2 = $readConnection->fetchAll($srg);
        
          $res2 = $result2[0];
          
        
          $atr_code     = $res2["codee"];
          $atr_value    = $res2["valuee"];
          $atr_label    = $res2["name"];
          $atr_level    = $res2["level"];
          $atr_id       = $res2["id"];
        
          $update_srg = "update probo_price set 
                      atr_".$atr_level."_code = '".$atr_code."',
                      atr_".$atr_level."_value = '".$atr_value."',
                      atr_".$atr_level."_label = '".$atr_label."',
                      atr_".$atr_level."_id = '".$atr_id."' where id = ".$id;
         echo $update_srg."<br><br>";
        
          $writeConnection->query($update_srg);
       
      }
    }
    
}


  
function fill_price_table($product_name,$writeConnection,$readConnection)
{
    $srg = "select * from probo_hie where product_name = '".$product_name."' and (level = 8 or son = 1) and processed2 = 0 limit 10000";
  $result = $readConnection->fetchAll($srg);

  if (count($result) > 0)
  {
    foreach ($result as $res)
    {
        $product_name = $res["product_name"];
        $atr_code     = $res["codee"];
        $atr_value    = $res["valuee"];
        $atr_label    = $res["name"];
        $atr_level    = $res["level"];
        $atr_id       = $res["id"];
      
      
        $alan = "product_name,";
        $deger = "'".$product_name."',";
      
        $alan .= "atr_".$atr_level."_code,";
        $deger .= "'".$atr_code."',";
      
        $alan .= "atr_".$atr_level."_value,";
        $deger .= "'".$atr_value."',";
      
        $alan .= "atr_".$atr_level."_label,";
        $deger .= "'".$atr_label."',";
      
        $alan .= "atr_".$atr_level."_id";
        $deger .= "'".$atr_id."'";
      
        $insert_srg = "insert into probo_price (".$alan.") values (".$deger.")";
        $writeConnection->query($insert_srg);
      
        $update_srg = "update probo_hie set processed2 = 1 where id = ".$atr_id;
        $writeConnection->query($update_srg);
      
        echo $insert_srg."<br><br>";
        
    }
  }
}  



?>