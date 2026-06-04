<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');


$fn = fopen("rollup_list.txt", "r") or die("Unable to open file!");
  while(! feof($fn))  {
	$result = fgets($fn);

    $result_bol = explode("|",$result);
    $say          = $result_bol[0];
    $en           = $result_bol[1];
    $boy          = $result_bol[2];
    $sistem_tipi  = $result_bol[3];
    $sistem       = $result_bol[4];
    $material     = $result_bol[5];
    $fiyat         = $result_bol[6];
    
      $fiyat   = str_replace(",",".",$fiyat);
    

    
    
    
    if (strpos($say,"-")){
        $say2_bol = explode("-",$say);
        $bas = $say2_bol[0];
        $bit = $say2_bol[1];
      
        for ($i = $bas;$i <= $bit ;$i++){
           $srg = "insert into rollup_ship (adet,en, boy,sistem_tipi,sistem,material,fiyat) 
                    values                 (".$i.",'".$en."','".$boy."','".$sistem_tipi."','".$sistem."','".$material."','".$fiyat."')";
          $writeConnection->query($srg);
           echo $srg."<br>";
        }
    }
    else{
          $srg = "insert into rollup_ship (adet,en, boy,sistem_tipi,sistem,material,fiyat) 
                    values                 (".$say.",'".$en."','".$boy."','".$sistem_tipi."','".$sistem."','".$material."','".$fiyat."')";
      $writeConnection->query($srg);
           echo $srg."<br>";
    }
      
    
    

    
    
    
  }

  fclose($fn);

?>