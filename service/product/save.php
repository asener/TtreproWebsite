<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

require_once("../../vendor/autoload.php");

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');


$product_id = $_POST["pid"];


$srg = "select * from catalog_product_entity_media_gallery as t1 where t1.entity_id = ".$product_id;
Mage::log($srg,null,"sx.txt");


$result = $readConnection->fetchAll($srg);



if (count($result) > 0)
{
      foreach ($result as $res)
      {
          $value    = $res["value"];
          $bol = explode("/",$value);
          $first = $bol[1];
          $second = $bol[2];
          $file   = $bol[3];
        
          $params = array( 
                    "f" => $first, 
                    "s" => $second,
                    "file" => $file 
                );
        
        
        
        Mage::log($params,null,"sx.txt");
 
         $e1 =  httpPost("https://snell1.ttrepro.nl/media/catalog/product/down_file.php",$params);
         Mage::log($e1,null,"sx.txt");        
         
           
        
        
        
      }

}

function httpPost($url,$params) { 
    $postData = '';
    foreach($params as $k => $v) { 
        $postData .= $k . '='.$v.'&'; 
    } 
    rtrim($postData, '&'); 
    
    $ch = curl_init(); 

    curl_setopt($ch,CURLOPT_URL,$url); 
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
    curl_setopt($ch,CURLOPT_HEADER, false); 
    curl_setopt($ch, CURLOPT_POST, count($postData));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData); 
    
    $output=curl_exec($ch); 

    curl_close($ch); 
    return $output; 
}



?>