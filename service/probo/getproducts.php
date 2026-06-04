<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$writeConnection->query("delete from probo_products");

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.proboprints.com/products?per_page=1000",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
  CURLOPT_HTTPHEADER => array(
    "Authorization: Basic ZDkzZGZiZTFmNmYwNGRlZTg1OGRjOGNhMWQ4MDNjZDg6MzU4YzFBOGIwMzE1NGIyNEFkRGMxZDBkMGUwNTI2OTM=",
    "Content-Type: application/json"
  ),
));

$response = curl_exec($curl);

curl_close($curl);

$array = json_decode($response,true);
$data = $array["data"];

var_dump($data);

foreach ($data as $dat)
{
    $code               = $dat["code"];
    $alanlar            = "code,";
    $degerler           = "'".$code."',";
  
    $article_group_name = $dat["article_group_name"];
    $alanlar            .= "article_group_name,";
    $degerler           .= "'".$article_group_name."',";
  
    $unit_code          = $dat["unit_code"];
    $alanlar            .= "unit_code,";
    $degerler           .= "'".$unit_code."',";
  
    $translations       = $dat["translations"];
    
    $en_title           = $translations["en"]["title"];
    $alanlar            .= "en_title,";
    $degerler           .= "'".$en_title."',";
  
    $en_description     = $translations["en"]["description"];
    $alanlar            .= "en_description,";
    $degerler           .= "'".$en_description."',";
  
    $de_title           = $translations["de"]["title"];
    $alanlar            .= "de_title,";
    $degerler           .= "'".$de_title."',";
  
    $de_description     = $translations["de"]["description"];
    $alanlar            .= "de_description,";
    $degerler           .= "'".$de_description."',";
  
    $nl_title           = $translations["nl"]["title"];
    $alanlar            .= "nl_title,";
    $degerler           .= "'".$nl_title."',";
  
    $nl_description     = $translations["nl"]["description"];
    $alanlar            .= "nl_description,";
    $degerler           .= "'".$nl_description."',";
  
    $created_at         = $dat["created_at"];
    $alanlar            .= "created_at,";
    $degerler           .= "'".$created_at."',";
  
    $updated_at         = $dat["updated_at"];
    $alanlar            .= "updated_at";
    $degerler           .= "'".$updated_at."'";
  
    $insert_srg = "insert into probo_products (".$alanlar.") values (".$degerler.")";
    $writeConnection->query($insert_srg);
}




?>
