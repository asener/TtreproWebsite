<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');



$quuote_id = $_GET["qid"];
$srg = "select * from infogratic_uploadfilelist where quote_id = ".$quuote_id;
$result = $readConnection->fetchAll($srg);
if (count($result) > 0){
  $res = $result[0];
  $file_link = $res["file_link"];
  $file_name = $res["file_name"];
  $uzanti1 = $res["uzanti1"];
  
  $file_link = str_replace("https://uploadfiles.io/","https://eu-gra.uploadfiles.io/get/",$file_link);


  
  $file_name = explode(".",$file_name)[0].".".$uzanti1;
  $file_name_2 = explode(".",$file_name)[0].".pdf";
  
  $kisa_file_link = explode("/",$file_link);
  $kisa_file_link = $kisa_file_link[count($kisa_file_link) -1];
  $thumbnail_name = $quuote_id.".jpg";
  
  
  
  shell_exec("wget '".$file_link."'");
  shell_exec("mv '".$kisa_file_link."' '".$file_name_2."'");
  shell_exec("convert '".$file_name_2."' -background '#FFFFFF' -flatten -thumbnail 300x300 '".$thumbnail_name."'");
  
  $base_url = Mage::getBaseUrl();

  
  $command_1 = "update infogratic_uploadfilelist set thumbnail_file_link = '".$base_url."media/customer_thumbnail/".$quuote_id.".jpg' where quote_id = ".$quuote_id;
  $writeConnection->query($command_1);
  
  $command_2 = "update infogratic_uploadfilelist set local_link = '".$file_name_2."' where quote_id = ".$quuote_id;
  $writeConnection->query($command_2);
  
  echo $command_1;
  
  echo "<br>";
  
  echo $command_2;
  
  $base_path = Mage::getBaseDir('base');
  
  $thumbnail_yolu = $base_path."/media/customer_thumbnail/".$quuote_id.".jpg"; 
  $pdf_yolu = $base_path."/media/pdfdownload/".$file_name_2;
  
    shell_exec("mv '".$file_name_2."' '".$pdf_yolu."'");
    shell_exec("mv '".$thumbnail_name."' '".$thumbnail_yolu."'");
  
  echo $thumbnail_yolu;
  echo $pdf_yolu;
  
  
  
}










?>