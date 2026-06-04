<?php

include("connection.php");
include("fetch.php");


$entity_ids_srg = "select entity_id from sales_invoice";
$entity_ids = fetchCol($mysqli,$entity_ids_srg,"entity_id");



foreach ($entity_ids as $entity_id)
{
    echo $entity_id.PHP_EOL;
    
     $link = "https://ttrepro.nl/delete_invoice.php";
            $data = "id=".$entity_id;
            $snc = post_data($link,$data);
            echo $snc;
            
            
    usleep(100);
}




?>