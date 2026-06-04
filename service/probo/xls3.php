<?php


$data = [];
$head_arr = ['width','price','priced'];

$data[] = $head_arr;

$srg = "select distinct(t1.width),t1.price,(select price from probo_frame42d_price where width = t1.width limit 1) as priced from probo_frame42_price as t1 order by t1.width asc ";

$result = $readConnection->fetchAll($srg);

foreach ($result as $res)
{
    $width = $res["width"];
    $price     = $res["price"];
    $priced        = $res["priced"];

    
    $new_arr = [$width,$price,$priced];
    $data[] = $new_arr;
}
    

    $writer = new XLSXWriter();
    $writer->writeSheet($data);
    $writer->writeToFile($file_3_name);




?>