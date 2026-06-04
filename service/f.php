<?php
include("../code/productionprocess/connection.php");
include("../code/productionprocess/fetch.php");

include("islem0.php");
$islem0 = new Doit0();

//$id =  $_POST["id"];
$id = 81519;

$quote_item_id_srg = "select quote_id from infogratic_uploadfilelist where id = ?";
$quote_item_id = fetchOne_s($mysqli,$quote_item_id_srg,$id,"quote_id");

$product_name_srg = "select name from sales_order_item where quote_item_id = ".$quote_item_id;
$product_name = fetchOne($mysqli,$product_name_srg);


$d_file_link_srg = "select download_file_link from infogratic_uploadfilelist where id = ?";
$d_file_link = fetchOne_s($mysqli,$d_file_link_srg,$id,"download_file_link");

$csvUrl = "https://docs.google.com/spreadsheets/d/e/2PACX-1vS4-aADiPz0zR1QL_MZ7dAVztlPA9kxengml4_y-3N7oCNTGaoZrJjLT8auCVnRT0KHivbmplrRIkGp/pub?output=csv";

$csvData = file_get_contents($csvUrl);
$rows = explode(PHP_EOL, $csvData);
foreach ($rows as $row) 
{
    $columns = str_getcsv($row);
    $product  = $columns[0];
    $size  = $columns[1];
    $file_link  = $columns[2];
    $thumbnail_link  = $columns[3];
    
    if ($product == $product_name)
    {
        if (strlen($d_file_link) == 0)
        {
            exit;
        }
    }
    
}


?>