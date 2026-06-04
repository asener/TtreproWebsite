<?php

function clear($str)
{
    if (is_null($str)) {
        $str = "";
    }
    $str = str_replace("'","''",$str);
    return $str;
}
function revise_price($price)
{
    $price = $price * 0.75;
    $price = round($price,2);
    return $price;
}

function  fix_order($mysqli,$order_increment_id)
{
    $oid_srg = "select entity_id from sales_order where increment_id = ?";
    $oid = fetchOne_s($mysqli,$oid_srg,$order_increment_id,"entity_id");
    
    
    //$subtotal_srg = "select sum(round(row_total,2))  from sales_order_item where order_id = ".$oid;
    $subtotal_srg = "select sum(round(price,2) * qty_ordered)  from sales_order_item where order_id = ".$oid;
    
    $subtotal = fetchOne($mysqli,$subtotal_srg);
    
    
    $shipping_amount_srg = "select round(shipping_amount,2) from sales_order where entity_id = ".$oid;
    $shipping_amount = fetchOne($mysqli,$shipping_amount_srg);
    
    
    $billing_country_id_srg = "select country_id from sales_order_address where parent_id = ".$oid." and address_type = 'billing'";
    $billing_country_id = fetchOne($mysqli,$billing_country_id_srg);
    
    $grand_total;
    $tax_amount;
    
    $extrafee_srg = "select extrafee from sales_order where increment_id = '".$order_increment_id."'";
    $extrafee = fetchOne($mysqli,$extrafee_srg);
    
    $toeslag_srg = "select toeslag from sales_order where increment_id = '".$order_increment_id."'";
    $toeslag = fetchOne($mysqli,$toeslag_srg);
    
    $softwarepms_srg = "select softwarepms from sales_order where increment_id = '".$order_increment_id."'";
    $softwarepms = fetchOne($mysqli,$softwarepms_srg);
    
    $hardwarepms_srg = "select hardwarepms from sales_order where increment_id = '".$order_increment_id."'";
    $hardwarepms = fetchOne($mysqli,$hardwarepms_srg);
    
    $taxamount_srg = "select tax_amount from sales_order where increment_id = '".$order_increment_id."'";
    $taxamount = fetchOne($mysqli,$taxamount_srg);
    
    //$tot = (float)$subtotal + (float)$shipping_amount + (float)$extrafee + (float)$toeslag + (float)$softwarepms + (float)$hardwarepms;
    $discountamount_srg = "select discount_amount from sales_order where increment_id = '".$order_increment_id."'";
    $discountamount = fetchOne($mysqli,$discountamount_srg);
    
    $tot = (float)$subtotal + (float)$shipping_amount + (float)$extrafee + (float)$toeslag + (float)$softwarepms + (float)$hardwarepms + (float)$discountamount;
    
    
    
    
    
    //echo $tot;

    
    if ((float)$taxamount > 0)
    {
        
        $grand_total = $tot * 1.21;
        $grand_total = round($grand_total,2);
        
        $tax_amount  = $tot * 0.21;
        $tax_amount = round($tax_amount,2);
    }
    else
    {
       
        $grand_total = $tot * 1;
        $grand_total = round($grand_total,2);
        
        $tax_amount  = $tot * 0;
        $tax_amount = round($tax_amount,2);
    }
    
    
    $update_srg = "update sales_order set 
                                            base_grand_total = '".$grand_total."',
                                            grand_total = '".$grand_total."',
                                            tax_amount = '".$tax_amount."',
                                            base_tax_amount = '".$tax_amount."'
                                             where entity_id = ".$oid;
                                             
    $mysqli->query($update_srg);  
    $update_srg = "update sales_order_grid set 
                                            base_grand_total = '".$grand_total."',
                                            grand_total = '".$grand_total."'
                                             where entity_id = ".$oid;
                                             
    $mysqli->query($update_srg); 
    

}

function get_sheet_links($mysqlitt,$quote_item_id)
{
    $srg = "select product_options2 from sales_order_item where quote_item_id = ".$quote_item_id;
    $product_options2 = fetchOne($mysqlitt,$srg);
    
    $sheet_links = [];
    if (strlen($product_options2) > 0)
    
    {
        $serialized_option_array = unserialize($product_options2);
        $formaat = "";
        $options = $serialized_option_array["options"];
        $formaat = get_value($options,"Formaat");
        $formaat = str_replace(" ","",$formaat);
        
        $product_name_srg = "select name from sales_order_item where quote_item_id = ".$quote_item_id;
        $product_name = fetchOne($mysqlitt,$product_name_srg);
        
        $srg = "select file_link,thumbnail_link from sheet_links where product = '".$product_name."' and size = '".$formaat."'";
        $sheet_links = fetchAll($mysqlitt,$srg);
        if (count($sheet_links) > 0)
        {
            $sheet_links = $sheet_links[0];
        }
    }
    
    return $sheet_links;
}

function get_value($array, $str)
{
    foreach ($array as $arr) {
        $atr_def = $arr["atr_def"];
        $atr_val = $arr["atr_val"];

        if ($atr_def == $str) {
            return $atr_val;
        }
    }
}


$mysqlitt = new mysqli("localhost", "ttrepro12", "xhj6F5C4kNipsNem", "ttrepro12");
$mysqli3  = new mysqli("195.201.203.24", "vlaggenactie", "bEHrYXc2n6RDkipw", "vlaggenactie");
include("code/productionprocess/fetch.php");

$vlaggen_increment_id = "2025000237";
$ttrepro_increment_id = fetchOne($mysqlitt,"select increment_id from sales_order_grid where website_name = 'Vlaggenactie' and child_store_id = '".$vlaggen_increment_id."'");


$shipping_method_srg = "select shipping_method from sales_order where increment_id = '".$vlaggen_increment_id."'";
$shipping_method = clear(fetchOne($mysqli3, $shipping_method_srg,"shipping_method"));

$shipping_description_srg = "select shipping_description from sales_order where increment_id = '".$vlaggen_increment_id."'";
$shipping_description = clear(fetchOne($mysqli3, $shipping_description_srg,"shipping_description"));


if ($shipping_method == "pickup_pickup") {
    $shipping_method = "pickup_pickup";
    $shipping_description = "Afhalen De Meern na 16.30 uur (of volgende dag na 12.00, dit i.v.m. aangepaste tijden wegens Corona) - Afhalen De Meern";
}
if ($shipping_method == "customshipping_customshipping") {
    $shipping_method = "customshipping_customshipping";
    $shipping_description = "Dhl - Dhl";
}
if ($shipping_method == "onbezorg_onbezorg") {
    $shipping_method = "onbezorg_onbezorg";
    $shipping_description = "TTR Bezorgd";
}

$update_srg = "update sales_order set shipping_method = '" . $shipping_method . "' where increment_id = '".$ttrepro_increment_id
."'";
$mysqlitt->query($update_srg);

$update_srg = "update sales_order set shipping_description = '" . $shipping_description . "' where increment_id = '".$ttrepro_increment_id
."'";
$mysqlitt->query($update_srg);

$sn_order_srg = "select * from sales_order where increment_id = '" . $vlaggen_increment_id."'";
$sn_order = fetchAll($mysqli3, $sn_order_srg);
if (count($sn_order) > 0)
{
    $sn_order = $sn_order[0];

    $grand_total = $sn_order["grand_total"];
    $update_srg = "update sales_order set grand_total = '" . $grand_total . "' where increment_id = '".$ttrepro_increment_id."'";

    
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_grand_total = '" . $grand_total . "' where increment_id = '".$ttrepro_increment_id."'";
    $mysqlitt->query($update_srg);
    
     $update_srg = "update sales_order_grid set grand_total = '" . $grand_total . "' where increment_id = '".$ttrepro_increment_id."'";
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order_grid set base_grand_total = '" . $grand_total . "' where increment_id = '".$ttrepro_increment_id."'";
    $mysqlitt->query($update_srg);
    
    
    

    $shipping_amount = $sn_order["shipping_amount"];
    $update_srg = "update sales_order set shipping_amount = '" . $shipping_amount . "' where increment_id = '".$ttrepro_increment_id."'";
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_shipping_amount = '" . $shipping_amount . "' where increment_id = '".$ttrepro_increment_id."'";
    $mysqlitt->query($update_srg);

    $tax_amount = $sn_order["tax_amount"];
    $update_srg = "update sales_order set tax_amount = '" . $tax_amount . "' where increment_id = '".$ttrepro_increment_id."'";
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_tax_amount = '" . $tax_amount . "' where increment_id = '".$ttrepro_increment_id."'";
    $mysqlitt->query($update_srg);


    $subtotal = $sn_order["subtotal"];
    
    
    $newOrderId = fetchOne($mysqlitt,"select entity_id from sales_order where increment_id = '".$ttrepro_increment_id."'");
    
    
    $subtotal_srg = "select sum(round(price,2) * qty_ordered) from sales_order_item where order_id = ".$newOrderId;
    
    $subtotal = fetchOne($mysqlitt,$subtotal_srg);
    
    //$subtotal = revise_price($subtotal);
    
    
    $update_srg = "update sales_order set subtotal = '" . $subtotal . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_subtotal = '" . $subtotal . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $shipping_tax_amount = $sn_order["shipping_tax_amount"];
    $update_srg = "update sales_order set shipping_tax_amount = '" . $shipping_tax_amount . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_shipping_tax_amount = '" . $shipping_tax_amount . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $subtotal_incl_tax = $sn_order["subtotal_incl_tax"];
    $update_srg = "update sales_order set subtotal_incl_tax = '" . $subtotal_incl_tax . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_subtotal_incl_tax = '" . $subtotal_incl_tax . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);


    $shipping_incl_tax = $sn_order["shipping_incl_tax"];
    $update_srg = "update sales_order set shipping_incl_tax = '" . $shipping_incl_tax . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_shipping_incl_tax = '" . $shipping_incl_tax . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $toeslag        = clear($sn_order["toeslag"]);
    
    $toeslag = revise_price($toeslag);
    
    
    $update_srg = "update sales_order set toeslag = '" . $toeslag . "',base_toeslag = '". $toeslag."' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $discount_amount = clear($sn_order["discount_amount"]);
    $discount_amount = revise_price($discount_amount);
    
    
    $update_srg = "update sales_order set discount_amount = '" . $discount_amount . "',base_discount_amount = '" . $discount_amount . "'
where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $extrafee       = clear($sn_order["extrafee"]);
    $update_srg = "update sales_order set extrafee = '" . $extrafee . "',base_extrafee = '" . $extrafee . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $softwarepms    = clear($sn_order["softwarepms"]);
    $update_srg = "update sales_order set softwarepms = '" . $softwarepms . "',base_softwarepms = '" . $softwarepms . "'
where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $hardwarepms    = clear($sn_order["hardwarepms"]);
    $update_srg = "update sales_order set hardwarepms = '" . $hardwarepms . "',base_hardwarepms = '" . $hardwarepms . "'
where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);


    $ref_no         = clear($sn_order["ref_no"]);
    $update_srg = "update sales_order set ref_no = '" . $ref_no . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

}

$delete_srg = "delete from infogratic_uploadfilelist where order_id2 = '".$ttrepro_increment_id."'";
$mysqlitt->query($delete_srg);

$sn_order_items_srg = "SELECT * from sales_order_item where order_id = (SELECT entity_id FROM sales_order WHERE increment_id = '" . $vlaggen_increment_id . "')";
$sn_order_items = fetchAll($mysqli3, $sn_order_items_srg);


if (count($sn_order_items) > 0)
{
    foreach ($sn_order_items as $sn_order_item)
    {
        $sn_item_id = $sn_order_item["item_id"];
        $sn_quote_item_id = $sn_order_item["quote_item_id"];
        $sn_product_options = $sn_order_item["product_options"];
        $sn_product_options2 = $sn_order_item["product_options2"];
        $sn_sku = $sn_order_item["sku"];
        $sn_name = $sn_order_item["name"];
        $sn_qty_ordered = $sn_order_item["qty_ordered"];
        $sn_price = $sn_order_item["price"];
        $sn_price = revise_price($sn_price);
    
        $sn_tax_percent = $sn_order_item["tax_percent"];
        $sn_tax_amount = $sn_order_item["tax_amount"];
        $sn_tax_amount = revise_price($sn_tax_amount);
    
        $sn_discount_amount = $sn_order_item["discount_amount"];
        $sn_discount_amount = revise_price($sn_discount_amount);
    
    
        $sn_row_total = $sn_order_item["row_total"];
    
        $sn_row_total = $sn_price * $sn_qty_ordered;
    
        // $sn_row_total = revise_price($sn_row_total);
        $sn_row_total = round($sn_row_total,2);
    
        //$sn_price_incl_tax = $sn_order_item["price_incl_tax"];
        $sn_price_incl_tax = 0;
        $sn_row_total_incl_tax = 0;
        if ($sn_tax_amount == 0)
        {
            $sn_price_incl_tax = $sn_price;
            $sn_row_total_incl_tax = $sn_row_total;
        }
        else
        {
            $sn_price_incl_tax = $sn_price * 1.21;
            $sn_row_total_incl_tax = $sn_row_total * 1.21;
        }
    
    
        $sn_price_incl_tax = round($sn_price_incl_tax,2);
        
        //$sn_row_total_incl_tax = $sn_order_item["row_total_incl_tax"];
        //$sn_row_total_incl_tax = revise_price($sn_row_total_incl_tax);
        $sn_row_total_incl_tax = round($sn_row_total_incl_tax,2);
        
        $update_srg = "update sales_order_item set qty_ordered = ".$sn_qty_ordered." where it_id = ".$sn_item_id." and order_id = ".$newOrderId;
        $mysqlitt->query($update_srg);
        
        $update_srg = "update sales_order_item set 
                                                    price = '".$sn_price."',
                                                    base_price = '".$sn_price."',
                                                    original_price = '".$sn_price."',
                                                    base_original_price = '".$sn_price."'
                                                    
                                                where it_id = ".$sn_item_id." and order_id = ".$newOrderId;
        $mysqlitt->query($update_srg);
        
        
        $update_srg = "update sales_order_item set tax_percent = ".$sn_tax_percent." where it_id = ".$sn_item_id." and order_id = ".$newOrderId;
        $mysqlitt->query($update_srg);
        
        $update_srg = "update sales_order_item set tax_amount = '".$sn_tax_amount."',base_tax_amount = '".$sn_tax_amount."' where it_id = ".$sn_item_id." and order_id = ".$newOrderId;
        $mysqlitt->query($update_srg);
        
        
        $update_srg = "update sales_order_item set discount_amount = '".$sn_discount_amount."',base_discount_amount = '".$sn_discount_amount."' where it_id = ".$sn_item_id." and order_id = ".$newOrderId;
        $mysqlitt->query($update_srg);
        
        $update_srg = "update sales_order_item set row_total = '".$sn_row_total."',base_row_total = '".$sn_row_total."' where it_id = ".$sn_item_id." and order_id = ".$newOrderId;
        $mysqlitt->query($update_srg);
        
        $update_srg = "update sales_order_item set price_incl_tax = '".$sn_price_incl_tax."',base_price_incl_tax = '".$sn_price_incl_tax."' where it_id = ".$sn_item_id." and order_id = ".$newOrderId;
        $mysqlitt->query($update_srg);
        
        $update_srg = "update sales_order_item set row_total_incl_tax = '".$sn_row_total_incl_tax."',base_row_total_incl_tax = '".$sn_row_total_incl_tax."' where it_id = ".$sn_item_id." and order_id = ".$newOrderId;
        $mysqlitt->query($update_srg);
        
        
          $files_srg = "select * from infogratic_uploadfilelist where quote_id = " . $sn_quote_item_id;
    $files = fetchAll($mysqli3, $files_srg);
    
    $quote_id_srg = "select quote_item_id from sales_order_item where order_id = ".$newOrderId." and it_id = ".$sn_item_id;
    $quote_id = fetchOne($mysqlitt,$quote_id_srg);



    foreach ($files as $fll) 
    {
        $rm_file_link = $fll["file_link"];
        $rm_thumbnail_file_link = $fll["thumbnail_file_link"];
        $rm_file_qty = $fll["file_qty"];
        $rm_type_qty = $fll["type_qty"];
        $rm_fname = $fll["fname"];
        $rm_fname = "|" . $rm_fname;
        $rm_fname = str_replace("|" . $vlaggen_increment_id, $ttrepro_increment_id, $rm_fname);
        $rm_fname = str_replace("|0","",$rm_fname);



        $rm_file_size = $fll["file_size"];
        $rm_pmstextarea = $fll["pms_textarea"];
        $pms_case = $fll["pms_case"];
        $li_name = $fll["li_name"];
        $li_width = $fll["li_width"];
        $li_height = $fll["li_height"];
        $li_dpi = $fll["li_dpi"];
        $accept = $fll["accept"];

        $alan5 = "quote_id,";
        $deger5 = $quote_id . ",";
        
        $alan5 .= "`status`,";
        $deger5 .= "1,";
        
        

        $alan5 .= "order_id2,";
        $deger5 .= "'" . $ttrepro_increment_id . "',";

        $alan5 .= "file_link,";
        
        $sheet_links = get_sheet_links($mysqlitt,$quote_item_id);

        if (is_null($rm_file_link)) {
            if (count($sheet_links) > 0)
            {
                $deger5 .= "'".$sheet_links["file_link"]."',";
            }
            else
            {
                $deger5 .= "NULL,";
            }
            
            
            
            
        }
        else 
        {
            $deger5 .= "'" . $rm_file_link . "',";
        }

        $alan5 .= "thumbnail_file_link,";

        if (is_null($rm_thumbnail_file_link)) {
            if (count($sheet_links) > 0)
            {
                $deger5 .= "'".$sheet_links["thumbnail_link"]."',";
            }
            else
            {
                $deger5 .= "NULL,";
            }
        } else {
            $deger5 .= "'" . $rm_thumbnail_file_link . "',";
        }
        
        if (count($sheet_links) > 0)
        {
            $alan5 .= "waitingforfile,";
            $deger5 .= "1,";
        }
        else
        {
            $alan5 .= "checkforfile,";
            $deger5 .= "1,";
        }


        $alan5 .= "file_qty,";

        if (is_null($rm_file_qty)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $rm_file_qty . "',";
        }


        $alan5 .= "type_qty,";

        if (is_null($rm_type_qty)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $rm_type_qty . "',";
        }


        //$rm_fname
        $alan5 .= "fname,";
        if (is_null($rm_fname)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $rm_fname . "',";
        }


        //$rm_file_size
        $alan5 .= "file_size,";
        if (is_null($rm_file_size)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $rm_file_size . "',";
        }

        //$rm_pmstextarea
        $alan5 .= "pms_textarea,";
        if (is_null($rm_pmstextarea)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $rm_pmstextarea . "',";
        }


        //$pms_case
        $alan5 .= "pms_case,";
        if (is_null($pms_case)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $pms_case . "',";
        }


        //$li_name
        $alan5 .= "li_name,";
        if (is_null($li_name)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $li_name . "',";
        }

        //$li_width
        $alan5 .= "li_width,";
        if (is_null($li_width)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $li_width . "',";
        }



        //$li_height
        $alan5 .= "li_height,";
        if (is_null($li_height)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $li_height . "',";
        }


        //$li_dpi
        $alan5 .= "li_dpi,";
        if (is_null($li_dpi)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $li_dpi . "',";
        }

        //$accept
        $alan5 .= "accept";
        if (is_null($accept)) {
            $deger5 .= "NULL";
        } else {
            $deger5 .= "'" . $accept . "'";
        }

        $insert_srg5 = "insert into infogratic_uploadfilelist (" . $alan5 . ") values (" . $deger5 . ")";
        
        echo $insert_srg5;
        
        $mysqlitt->query($insert_srg5);

    }
        
        
    }
}

fix_order($mysqlitt,$ttrepro_increment_id);
set_fnames($mysqlitt,$ttrepro_increment_id);

function set_fnames($mysqli,$increment_id2)
{
    
    $item_ids = fetchCol_s($mysqli,"SELECT DISTINCT(quote_id) as dist FROM infogratic_uploadfilelist WHERE order_id2 = ?",$increment_id2,"dist");
 
   
    foreach ($item_ids as $item_id)
    {
        
        $dubbelzijdig = (int)fetchOne($mysqli,"SELECT COUNT(item_id) FROM sales_order_item where quote_item_id = ".$item_id." AND product_options2 LIKE '%dubbelzijdig%'");
       
     
        if ($dubbelzijdig == 0)
        {
            $snc = fetchAll_s($mysqli,"select * from infogratic_uploadfilelist where quote_id = ?",$item_id);
            
        
            
            
            
            for ($a = 0;$a < count($snc);$a++)
            {
                $active_file = $snc[$a];
                $_id = $active_file["id"];
                
                $new_file_name = $increment_id2."_".($a + 1)."_____".count($snc)."___ttr".$item_id;
                //echo $new_file_name.PHP_EOL;
                
                $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
               // echo $update_srg.PHP_EOL;
                $mysqli->query($update_srg);
            }
        }
        else
        {
            $type_qtys = fetchCol_s($mysqli,"select type_qty from infogratic_uploadfilelist where quote_id = ?",$item_id,"type_qty");
            
            
            foreach ($type_qtys as $type_qty)
            {
                $srg = "select count(type_qty) from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty;
                $count_type_qty = (int)fetchOne($mysqli,$srg);
                
                for ($i = 0;$i < $count_type_qty;$i++)
                {
                    $_id_srg = "select id from infogratic_uploadfilelist where quote_id = ".$item_id." and type_qty = ".$type_qty." limit ".$i.",1";
                    
                    $_id = fetchOne($mysqli,$_id_srg);
                    
                    $new_file_name = $increment_id2."_".($i + 1)."-".$count_type_qty."_".$type_qty."___ttr".$item_id;
                    
                    $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
                   // echo $update_srg.PHP_EOL;
                   
                   //revisiona ali
                    //$mysqli->query($update_srg);
                }
                
            }
            
        }
    }

    
}



?>