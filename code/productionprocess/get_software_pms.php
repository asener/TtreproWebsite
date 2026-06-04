<?php
include("connection.php");
include("fetch.php");

$quote_id = $_GET["id"];

$srg = "SELECT softwarepms FROM quote WHERE entity_id = ".$quote_id;
$software_total = fetchOne($mysqli,$srg);



echo $software_total;                  

?>