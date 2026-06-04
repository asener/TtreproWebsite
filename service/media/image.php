<?php

  require_once('../../app/Mage.php'); //Path to Magento
  umask(0);
  Mage::app();

  require_once("../../vendor/autoload.php");

$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";
$region = "ams3";
$space = new SpacesConnect($key, $secret, $space_name, $region);




  $folder = Mage::getBaseDir()."/media/catalog/product/cache";

  $files = getDirContents($folder);


foreach ($files as $file){
  $file = str_replace("/home/424728.cloudwaysapps.com/pnanxnhhxn/public_html/","../../",$file);
  $file1 = str_replace("media/catalog/product/cache/15/","media/catalog/product/cache/16/",$file);
  echo $file1;

  exec("scp ".$file." ".$file1);
  exit;
  
  
  $up1 = $space->UploadFile($file, "public");
  echo $file."<br>";  
}


function getDirContents($path) {
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));

    $files = array(); 
    foreach ($rii as $file)
        if (!$file->isDir())
            $files[] = $file->getPathname();

    return $files;
}



?>