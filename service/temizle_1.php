<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$kalacak = ["2019002248_1.pdf","2019002248_2.pdf","2019002248_3.pdf","2019002248_4.pdf","20190022485.pdf","2019002249_1.pdf","2019002249_2.pdf"];

$pdf_download_link =  Mage::getBaseDir()."/media/pdfdownload/";

$files = scandir($pdf_download_link);
foreach ($files as $file){
  if (!in_array($file, $kalacak)){
      unlink($pdf_download_link.$file);
  }
}






?>