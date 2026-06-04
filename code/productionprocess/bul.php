<?php

include("connection.php");
include("fetch.php");


$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$increment_ids_srg = "select order_increment_id from sales_flat_invoice_grid where store_id in (0,15) order by entity_id asc";
$increment_ids = fetchCol($mysqlitt,$increment_ids_srg,"order_increment_id");



foreach ($increment_ids as $increment_id)
{
    $cnt = (int)fetchOne($mysqli,"select count(entity_id) from sales_invoice_grid where order_increment_id = '".$increment_id."'");
    echo $cnt.PHP_EOL;

    if ($cnt == 0)
    {
       
            echo $increment_id.PHP_EOL;
      
            //$base_url = $_SERVER["SERVER_NAME"];
            //$link = "https://ttrepro.nl/createinvoice.php";
            //$data = "inc=".$increment_id;
            //$snc = post_data($link,$data);
            //echo $snc;
            
            exit;
        }
        else
        {
            echo $increment_id." daha once aktarilmis".PHP_EOL;
        }

    
    usleep(100);
}



?>