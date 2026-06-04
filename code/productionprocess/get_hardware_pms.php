<?php
include("connection.php");
include("fetch.php");

$quote_id = $_GET["id"];

$srg = "SELECT hardwarepms FROM quote WHERE entity_id = ".$quote_id;
$hardware_total = fetchOne($mysqli,$srg);



echo $hardware_total;                  

?>