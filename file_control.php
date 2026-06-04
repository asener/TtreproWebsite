<?php
//$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");
//$mysqli3 = new mysqli("195.201.203.24", "tcechcaawa", "w62hPDz5sz", "tcechcaawa");
//include("code/productionprocess/fetch.php");

$srg = "select * from kontrolfileeksik2";
$result = fetchAll($mysqlitt, $srg);
if (count($result) > 0)
{
    foreach ($result as $row)
    {
        $increment_id       = $row["increment_id"];
        $quote_item_id      = $row["quote_item_id"];
        $product_options2   = $row["product_options2"];
        $name               = $row["name"];
        $cnt2               = (int)$row["cnt2"];
        $cnt3               = (int) $row["cnt3"];
        if ($cnt2 == 0)
        {
            insert_file($mysqlitt, $quote_item_id, $product_options2, $name, $increment_id);
        }
        if ($cnt3 > 0)
        {
            update_file($mysqlitt, $quote_item_id, $product_options2, $name,$increment_id);
        }

    }
}


function insert_file($mysqlitt, $quote_item_id, $product_options2, $name,$increment_id)
{
    $alan5 = "quote_id,";
    $deger5 = $quote_item_id . ",";

    $alan5 .= "`status`,";
    $deger5 .= "1,";



    $alan5 .= "order_id2,";
    $deger5 .= "'" . $increment_id . "',";

    $alan5 .= "file_link,";

    $sheet_links = get_sheet_links($mysqlitt, $quote_item_id);


    if (count($sheet_links) > 0)
    {
        $deger5 .= "'" . $sheet_links["file_link"] . "',";
    } else
    {
        $deger5 .= "NULL,";
    }

    $alan5 .= "thumbnail_file_link,";


    if (count($sheet_links) > 0) {
        $deger5 .= "'" . $sheet_links["thumbnail_link"] . "',";
    }
    else
    {
            $deger5 .= "NULL,";
    }


    if (count($sheet_links) > 0) {
        $alan5 .= "waitingforfile,";
        $deger5 .= "1,";
    } else {
        $alan5 .= "checkforfile,";
        $deger5 .= "1,";
    }


    $alan5 .= "file_qty,";

    $qty_srg    = "select qty_ordered from sales_order_item where quote_item_id = " . $quote_item_id;
    $qty = fetchOne($mysqlitt, $qty_srg);


    $deger5 .= $qty.",";



    $alan5 .= "type_qty";
    $deger5 .= "0";

    $insert_srg5 = "insert into infogratic_uploadfilelist (" . $alan5 . ") values (" . $deger5 . ")";
     echo $insert_srg5.PHP_EOL;
    $mysqlitt->query($insert_srg5);

}
function update_file($mysqlitt, $quote_item_id, $product_options2, $name,$increment_id)
{
    $serialized_option_array = unserialize($product_options2);
    $formaat = "";
    $options = $serialized_option_array["options"];
    $formaat = get_value($options, "Formaat");
    $formaat = str_replace(" ", "", $formaat);

    $srg = "select file_link,thumbnail_link from sheet_links where product = '" . $name . "' and size = '" . $formaat . "'";
    $sheet_links = fetchAll($mysqlitt, $srg);
    if (count($sheet_links) > 0) {
        $sheet_links = $sheet_links[0];
        $file_link = $sheet_links["file_link"];
        $thumbnail_link = $sheet_links["thumbnail_link"];

        $update_srg = "update infogratic_uploadfilelist  set checkforfile = 0 , waitingforfile = 1 , file_link = '".$file_link."',local_link = '".$file_link."',thumbnail_file_link = '". $thumbnail_link."' 
        where order_id2 = '".$increment_id."' and  quote_id = " . $quote_item_id;
        echo $update_srg.PHP_EOL;
        $mysqlitt->query($update_srg);
    }




}


/*function get_value($array, $str)
{
    foreach ($array as $arr) {
        $atr_def = $arr["atr_def"];
        $atr_val = $arr["atr_val"];

        if ($atr_def == $str) {
            return $atr_val;
        }
    }
}*/
?>