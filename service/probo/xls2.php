<?php
$data = [];
$head_arr = ['product_name','quantity','width','height', 'atr_1', 'atr-2', 'atr_3', 'atr_4', 'atr_5', 'atr_6', 'atr_7', 'atr_8', 'atr_9', 'atr_10', 'atr_11', 'atr_12', 'atr_13',  'atr_14', 'price', 'day'];

$data[] = $head_arr;

$srg = "select * from probo_price3 where width is not NULL and width <> '' and product_name <> 'spandoekframe' order by product_name,atr_2 asc,atr_1,atr_3,atr_4,atr_5,atr_6,atr_7,atr_8,atr_9,atr_10,atr_11,atr_12,atr_13,atr_14,quantity,day desc";

$result = $readConnection->fetchAll($srg);

foreach ($result as $res)
{
    $product_name = $res["product_name"];
    $quantity     = $res["quantity"];
    $width        = $res["width"];
    $height       = $res["height"];
    $atr_1        = $res["atr_1"];
    $atr_2        = $res["atr_2"];
    $atr_3        = $res["atr_3"];
    $atr_4        = $res["atr_4"];
    $atr_5        = $res["atr_5"];
    $atr_6        = $res["atr_6"];
    $atr_7        = $res["atr_7"];
    $atr_8        = $res["atr_8"];
    $atr_9        = $res["atr_9"];
    $atr_10       = $res["atr_10"];
    $atr_11       = $res["atr_11"];
    $atr_12       = $res["atr_12"];
    $atr_13       = $res["atr_13"];
    $atr_14       = $res["atr_14"];
    $day          = $res["day"];
    $price        = $res["price"];
    
    $new_arr = [$product_name,$quantity,$width,$height,$atr_1,$atr_2,$atr_3,$atr_4,$atr_5,$atr_6,$atr_7,$atr_8,$atr_9,$atr_10,$atr_11,$atr_12,$atr_13,$atr_14,$day,$price];
    $data[] = $new_arr;
}
    

    $writer = new XLSXWriter();
    $writer->writeSheet($data);
    $writer->writeToFile($file_2_name);




?>