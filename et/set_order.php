<?php

include("code/connection.php");
include("code/fetch.php");

//$order_increment_id = $_POST["inc"];
$order_increment_id = "2022007927";
$oid_srg = "select entity_id from sales_order where increment_id = ?";
$oid = fetchOne($mysqli,$oid_srg,$order_increment_id,"entity_id");
echo $oid;



?>