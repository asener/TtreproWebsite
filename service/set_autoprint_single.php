<?php
include ("../code/productionprocess/connection.php");
include ("../code/productionprocess/fetch.php");

$id = $_POST["id"];
$update_srg = "update infogratic_uploadfilelist set productionbona_printed = 1 where id = '".$id."'";
$mysqli->query($update_srg);
?>