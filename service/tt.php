<?php
include("islem.php");

$holiday = ["01/01/2023"];
$islem = new Doit();
$previous_date = $islem->get_previous_date("26-06-2023",$holiday);
echo $previous_date;


?>