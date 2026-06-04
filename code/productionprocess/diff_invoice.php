<?php
include ("connection.php");
include ("fetch.php");

$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$srg = "select order_increment_id from sales_flat_invoice_grid where order_increment_id like '20%'";
$tt_result = fetchCol($mysqlitt,$srg,"order_increment_id");


$srg1 = "select order_increment_id from sales_invoice_grid";
$result = fetchCol($mysqli,$srg1,"order_increment_id");

$result2=array_diff($tt_result,$result);

var_dump($result2);

foreach ($result2 as $res2)
{
    echo "'".$res2."',";
}


$result3=array_diff($result,$tt_result);
var_dump($result3);

?>