<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');


$fn = fopen("acs_list.txt", "r") or die("Unable to open file!");
  while(! feof($fn))  {
	$result = fgets($fn);

    $result_bol = explode("|",$result);
    $say          = $result_bol[0];
    $mat           = $result_bol[1];
    $fiyat          = $result_bol[2];
    
  
      $fiyat   = str_replace(",",".",$fiyat);
    $max_adet          = $result_bol[3];
    

    
    
    
    if (strpos($say,"-")){
        $say2_bol = explode("-",$say);
        $bas = $say2_bol[0];
        $bit = $say2_bol[1];
      
        for ($i = $bas;$i <= $bit ;$i++){
           $srg = "insert into acs_ship (adet,material,fiyat,max_adet) 
                    values                 (".$i.",'".$mat."','".$fiyat."','".$max_adet."')";
          $writeConnection->query($srg);
           echo $srg."<br>";
        }
    }
    else{
          $srg = "insert into acs_ship (adet,material,fiyat,max_adet) 
                    values                 (".$say.",'".$mat."','".$fiyat."','".$max_adet."')";
      $writeConnection->query($srg);
           echo $srg."<br>";
    }
      
    
    

    
    
    
  }

  fclose($fn);

?>