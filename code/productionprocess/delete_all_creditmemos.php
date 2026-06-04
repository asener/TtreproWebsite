<?php

include("connection.php");
include("fetch.php");


$entity_ids_srg = "select entity_id from sales_creditmemo";
$entity_ids = fetchCol($mysqli,$entity_ids_srg,"entity_id");

var_dump($entity_ids);

foreach ($entity_ids as $entity_id)
{
    echo $entity_id.PHP_EOL;
    
     $link = "https://ttrepro.nl/delete_creditmemo.php";
            $data = "id=".$entity_id;
            $snc = post_data($link,$data);
            echo $snc;
            
            
    usleep(100);
}




?>