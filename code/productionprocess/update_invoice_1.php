<?php
include("connection.php");
include("fetch.php");



$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");


$srg = "select * from sales_flat_invoice_grid where order_increment_id not in ('2019002120','2021002801','2021002866') order by entity_id asc";
$result = fetchAll($mysqlitt,$srg);

foreach ($result as $res)
{
    $increment_id       = $res["increment_id"];
    $order_increment_id = $res["order_increment_id"];
    $created_at         = $res["created_at"];
    $order_created_at   = $res["order_created_at"];
    
    $update_srg = "update sales_invoice_grid 
                            set increment_id = '".$increment_id."',
                            created_at = '".$created_at."',
                            order_created_at = '".$order_created_at."'
    
    where order_increment_id = '".$order_increment_id."'";
    
    echo $update_srg.PHP_EOL;
    $mysqli->query($update_srg);
    
    //exit;
}




?>