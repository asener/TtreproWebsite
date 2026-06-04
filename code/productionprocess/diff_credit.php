<?php
include ("connection.php");
include ("fetch.php");

$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$srg = "select increment_id from sales_flat_creditmemo where increment_id like '20%'";
$tt_result = fetchCol($mysqlitt,$srg,"increment_id");


$srg1 = "select increment_id from sales_creditmemo";
$result = fetchCol($mysqli,$srg1,"increment_id");

$result2=array_diff($tt_result,$result);



foreach ($result2 as $res2)
{
    if ($res2 > 2001900611)
    
    {
        $credit_grand_total = fetchOne($mysqlitt,"select grand_total from sales_flat_creditmemo where increment_id = '".$res2."'","grand_total");
        $order_increment_id = fetchOne($mysqlitt,"select order_increment_id from sales_flat_creditmemo_grid where increment_id = '".$res2."'","grand_total");
        $order_grand_total = fetchOne($mysqlitt,"select grand_total from sales_flat_order where increment_id = '".$order_increment_id."'","grand_total");
        $msg = "";
        if ($credit_grand_total == $order_grand_total)
        {
            $msg = "full credit";
        }
        else
        {
            $msg = "partial";
        }
        echo $res2."-----credit grand_total : ".$credit_grand_total."---order grand_total :".$order_grand_total ;
        echo PHP_EOL;
        echo "msg : ".$msg."---- order : ".$order_increment_id.PHP_EOL;
        exit;
    }
    
}




?>