<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/connection_local.php");
include("code/productionprocess/fetch.php");

$srg = "select increment_id from pdf_location where pdf_type = 1";
$result = fetchCol($mysqli,$srg,"increment_id");

foreach ($result as $res)
{
    $link = "https://fileapi.ttrepro.nl/code/pdf/create_invoice_pdf.php";
    $post_data = "inc=".$res;
    echo $post_data.PHP_EOL;
    post_data($link,$post_data);
   sleep(1);
}

?>