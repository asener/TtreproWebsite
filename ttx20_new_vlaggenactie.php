<?php
//$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");
//$mysqli3 = new mysqli("195.201.203.24", "tcechcaawa", "w62hPDz5sz", "tcechcaawa");
//include("code/productionprocess/fetch.php");

$storeId = 19;
//$orderId = 46942;
$cart_id = get_cart_id($mysqlitt);



//$newOrderId = 46965;
$target_entity_id = $newOrderId;
$target_increment_id_srg = "select increment_id from sales_order where entity_id = '".$newOrderId."'";
$target_increment_id = clear(fetchOne($mysqlitt, $target_increment_id_srg,"increment_id"));

//$sn_increment_id = "2024007912";

$sn_entity_id_srg = "select entity_id from sales_order where increment_id = '" . $sn_increment_id . "'";
$sn_entity_id = clear(fetchOne($mysqli3, $sn_entity_id_srg,"entity_id"));


$shipping_method_srg = "select shipping_method from sales_order where entity_id = " . $sn_entity_id;
$shipping_method = clear(fetchOne($mysqli3, $shipping_method_srg,"shipping_method"));

$shipping_description_srg = "select shipping_description from sales_order where entity_id = " . $sn_entity_id;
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

$update_srg = "update sales_order set shipping_method = '" . $shipping_method . "' where entity_id = " . $newOrderId;
$mysqlitt->query($update_srg);

$update_srg = "update sales_order set shipping_description = '" . $shipping_description . "' where entity_id = " . $newOrderId;
$mysqlitt->query($update_srg);


$delivery_time_srg = "SELECT delivery_time FROM sales_order_grid where increment_id = '". $sn_increment_id."'";
$delivery_time = clear(fetchOne($mysqli3, $delivery_time_srg));

$update_srg1 = "update sales_order_grid set delivery_time = '". $delivery_time."' where entity_id = ".$newOrderId;
$mysqlitt->query($update_srg1);


$production_day_srg = "SELECT production_day FROM sales_order_grid where increment_id = '" . $sn_increment_id."'";
$production_day = clear(fetchOne($mysqli3, $production_day_srg));
$update_srg1 = "update sales_order_grid set production_day = '" . $production_day . "' where entity_id = " . $newOrderId;
$mysqlitt->query($update_srg1);


$ref_no_srg = "SELECT ref_no FROM sales_order_grid where increment_id = '" . $sn_increment_id."'";
$ref_no = clear(fetchOne($mysqli3, $ref_no_srg));
$update_srg1 = "update sales_order_grid set ref_no = '" . $ref_no . "' where entity_id = " . $newOrderId;
$mysqlitt->query($update_srg1);

$um_order_reference_srg = "SELECT um_order_reference FROM sales_order_grid where increment_id = '" . $sn_increment_id."'";
$um_order_reference = clear(fetchOne($mysqli3, $um_order_reference_srg));
$update_srg1 = "update sales_order_grid set um_order_reference = '" . $um_order_reference . "' where entity_id = " . $newOrderId;
$mysqlitt->query($update_srg1);


$_sn_shipping_name_srg = "SELECT shipping_name FROM sales_order_grid where increment_id = '" . $sn_increment_id."'";
$_sn_shipping_name = clear(fetchOne($mysqli3, $_sn_shipping_name_srg));
$update_srg1 = "update sales_order_grid set shipping_name = '" . $_sn_shipping_name . "' where entity_id = " . $newOrderId;
$mysqlitt->query($update_srg1);

$_sn_shipping_address_srg = "SELECT shipping_address FROM sales_order_grid where increment_id = '" . $sn_increment_id."'";
$_sn_shipping_address = clear(fetchOne($mysqli3, $_sn_shipping_address_srg));
$update_srg1 = "update sales_order_grid set shipping_address = '" . $_sn_shipping_address . "' where entity_id = " . $newOrderId;
$mysqlitt->query($update_srg1);


//bas


$sn_order_srg = "select * from sales_order where increment_id = '" . $sn_increment_id."'";
$sn_order = fetchAll($mysqli3, $sn_order_srg);
if (count($sn_order) > 0)
{
    $sn_order = $sn_order[0];

    $grand_total = $sn_order["grand_total"];
    $update_srg = "update sales_order set grand_total = '" . $grand_total . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_grand_total = '" . $grand_total . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);
    
     $update_srg = "update sales_order_grid set grand_total = '" . $grand_total . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order_grid set base_grand_total = '" . $grand_total . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);
    
    
    

    $shipping_amount = $sn_order["shipping_amount"];
    $update_srg = "update sales_order set shipping_amount = '" . $shipping_amount . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_shipping_amount = '" . $shipping_amount . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);


    $tax_amount = $sn_order["tax_amount"];
    $update_srg = "update sales_order set tax_amount = '" . $tax_amount . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);

    $update_srg = "update sales_order set base_tax_amount = '" . $tax_amount . "' where entity_id = " . $newOrderId;
    $mysqlitt->query($update_srg);


    $subtotal = $sn_order["subtotal"];
    
    $subtotal_srg = "select sum(row_total) from sales_order_item where order_id = ".$newOrderId;
    
    $subtotal_srg = "select sum(round(price,2) * qty_ordered) from sales_order_item where order_id = ".$newOrderId;
    
    $subtotal = fetchOne($mysqlitt,$subtotal_srg);
    
    $subtotal = revise_price($subtotal);
    
    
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




//bit













//$order_increment_id_srg = "select increment_id from sales_order where entity_id = ".$orderId;
//$order_increment_id = fetchOne($mysqlitt,$order_increment_id_srg);
//echo $order_increment_id;




$srg = "select * from sales_order_payment where parent_id = " . $orderId;
$result = fetchAll($mysqlitt, $srg);

$shipping_amount_srg = "select shipping_amount from sales_order where entity_id = " . $orderId;
$shipping_amount = clear(fetchOne($mysqlitt, $shipping_amount_srg));

$grand_total_srg = "select grand_total from sales_order where entity_id = " . $orderId;
$grand_total = clear(fetchOne($mysqlitt, $grand_total_srg));

if (count($result) == 0) {
    $alan = "parent_id,";
    $deger = $orderId . ",";

    $alan .= "base_shipping_amount,";
    $deger .= "'" . $shipping_amount . "',";

    $alan .= "shipping_amount,";
    $deger .= "'" . $shipping_amount . "',";

    $alan .= "base_amount_ordered,";
    $deger .= "'" . $shipping_amount . "',";



    $alan .= "amount_ordered,";
    $deger .= "'" . $grand_total . "',";

    $alan .= "method,";
    $deger .= "'banktransfer',";

    $alan .= "additional_information";
    $deger .= "'{\"method_title\":\"Bank Transfer Payment\",\"instructions\":\"\"}'";

    $insert_srg = "insert into sales_order_payment (" . $alan . ") values (" . $deger . ")";
    $mysqlitt->query($insert_srg);
}








$billing_address_srg = "select * from sales_order_address where address_type = 'billing' and parent_id = " . $target_entity_id;
$billing_address = fetchAll($mysqlitt, $billing_address_srg);
echo count($billing_address);

$billing_address = [];




if (count($billing_address) == 0) {
    $insert_srg = "insert into sales_order_address ( `parent_id`,
    `customer_address_id`,
    `quote_address_id`,
    `region_id`,
    `customer_id`,
    `fax`,
    `region`,
    `postcode`,
    `lastname`,
    `street`,
    `city`,
    `email`,
    `telephone`,
    `country_id`,
    `firstname`,
    `address_type`,
    `prefix`,
    `middlename`,
    `suffix`,
    `company`,
    `vat_id`,
    `vat_is_valid`,
    `vat_request_id`,
    `vat_request_date`,
    `vat_request_success`,
    `vertex_vat_country_code`,
    `house_number`,
    `toevoeging`
) select '" . $target_entity_id . "' as `parent_id`,
    `customer_address_id`,
    `quote_address_id`,
    `region_id`,
    `customer_id`,
    `fax`,
    `region`,
    `postcode`,
    `lastname`,
    `street`,
    `city`,
    `email`,
    `telephone`,
    `country_id`,
    `firstname`,
    `address_type`,
    `prefix`,
    `middlename`,
    `suffix`,
    `company`,
    `vat_id`,
    `vat_is_valid`,
    `vat_request_id`,
    `vat_request_date`,
    `vat_request_success`,
    `vertex_vat_country_code`,
    `house_number`,
    `toevoeging` from sales_order_address where address_type = 'billing' and parent_id = 48842";
    echo $insert_srg;
    $mysqlitt->query($insert_srg);
}


$shipping_address_srg = "select * from sales_order_address where address_type = 'shipping' and parent_id = " . $target_entity_id;
$shipping_address = fetchAll($mysqlitt, $shipping_address_srg);
if (count($shipping_address) == 0) {
    $insert_srg = "insert into sales_order_address (`parent_id`,
    `customer_address_id`,
    `quote_address_id`,
    `region_id`,
    `customer_id`,
    `fax`,
    `region`,
    `postcode`,
    `lastname`,
    `street`,
    `city`,
    `email`,
    `telephone`,
    `country_id`,
    `firstname`,
    `address_type`,
    `prefix`,
    `middlename`,
    `suffix`,
    `company`,
    `vat_id`,
    `vat_is_valid`,
    `vat_request_id`,
    `vat_request_date`,
    `vat_request_success`,
    `vertex_vat_country_code`,
    `house_number`,
    `toevoeging`
) select '" . $target_entity_id . "' as `parent_id`,
    `customer_address_id`,
    `quote_address_id`,
    `region_id`,
    `customer_id`,
    `fax`,
    `region`,
    '.' as `postcode`,
    '.' as `lastname`,
    '.' as `street`,
    '.' as `city`,
    `email`,
    '.' as  `telephone`,
    '.' as `country_id`,
    '.' as `firstname`,
    `address_type`,
    `prefix`,
    `middlename`,
    `suffix`,
    `company`,
    `vat_id`,
    `vat_is_valid`,
    `vat_request_id`,
    `vat_request_date`,
    `vat_request_success`,
    `vertex_vat_country_code`,
    '.' as `house_number`,
    '.' as `toevoeging` from sales_order_address where address_type = 'shipping' and parent_id = " . $orderId;
    $mysqlitt->query($insert_srg);
}


$shipping_address_id_srg = "select entity_id from sales_order_address where address_type = 'shipping' and parent_id = " . $newOrderId;
$shipping_address_id = clear(fetchOne($mysqlitt, $shipping_address_id_srg));

$update_srg = "update sales_order set shipping_address_id = ".$shipping_address_id." where entity_id = ".$newOrderId;
$mysqlitt->query($update_srg);

$sn_shipping_address_srg = "select * from sales_order_address where address_type = 'shipping' and parent_id = " . $sn_entity_id;
$sn_shipping_address = fetchAll($mysqli3, $sn_shipping_address_srg);

if (count($sn_shipping_address) > 0)
{
    $sn_shipping_address = $sn_shipping_address[0];
    $sn_shipping_region_id      = clear($sn_shipping_address["region_id"]);
    $update_srg = "update sales_order_address set region_id = '". $sn_shipping_region_id."' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_fax            = clear($sn_shipping_address["fax"]);
    $update_srg = "update sales_order_address set fax = '" . $sn_shipping_fax . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_region         = clear($sn_shipping_address["region"]);
    $update_srg = "update sales_order_address set region = '" . $sn_shipping_region . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_postcode       = clear($sn_shipping_address["postcode"]);
    $update_srg = "update sales_order_address set postcode = '" . $sn_shipping_postcode . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_lastname       = clear($sn_shipping_address["lastname"]);
    $update_srg = "update sales_order_address set lastname = '" . $sn_shipping_lastname . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_street         = clear($sn_shipping_address["street"]);
    //$update_srg = "update sales_order_address set street = '" . $sn_shipping_street . "' where entity_id = " . $shipping_address_id;
    //$mysqlitt->query($update_srg);
    
    $update_srg = "update sales_order_address set street = ?  where entity_id = ?";
    insert_query_ss($mysqlitt,$update_srg,$sn_shipping_street,$shipping_address_id);


    $sn_shipping_city           = clear($sn_shipping_address["city"]);
    //$update_srg = "update sales_order_address set city = '" . $sn_shipping_city . "' where entity_id = " . $shipping_address_id;
    //$mysqlitt->query($update_srg);
    
    $update_srg = "update sales_order_address set city = ? where entity_id = ?";
    insert_query_ss($mysqlitt,$update_srg,$sn_shipping_city,$shipping_address_id);
    

    $sn_shipping_email          = clear($sn_shipping_address["email"]);
    $update_srg = "update sales_order_address set email = '" . $sn_shipping_email . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_telephone      = clear($sn_shipping_address["telephone"]);
    $update_srg = "update sales_order_address set telephone = '" . $sn_shipping_telephone . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_country_id     = clear($sn_shipping_address["country_id"]);
    $update_srg = "update sales_order_address set country_id = '" . $sn_shipping_country_id . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_firstname      = clear($sn_shipping_address["firstname"]);
    $update_srg = "update sales_order_address set firstname = '" . $sn_shipping_firstname . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_prefix         = clear($sn_shipping_address["prefix"]);
    $update_srg = "update sales_order_address set prefix = '" . $sn_shipping_prefix . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_middlename     = clear($sn_shipping_address["middlename"]);
    $update_srg = "update sales_order_address set middlename = '" . $sn_shipping_middlename . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_suffix         = clear($sn_shipping_address["suffix"]);
    $update_srg = "update sales_order_address set suffix = '" . $sn_shipping_suffix . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_company        = clear($sn_shipping_address["company"]);
    $update_srg = "update sales_order_address set company = '" . $sn_shipping_company . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_vat_id         = clear($sn_shipping_address["vat_id"]);
    $update_srg = "update sales_order_address set vat_id = '" . $sn_shipping_vat_id . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_vat_is_valid   = clear($sn_shipping_address["vat_is_valid"]);
    $update_srg = "update sales_order_address set vat_is_valid = '" . $sn_shipping_vat_is_valid . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_vat_request_id = clear($sn_shipping_address["vat_request_id"]);
    $update_srg = "update sales_order_address set vat_request_id = '" . $sn_shipping_vat_request_id . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);

    $sn_shipping_vat_request_date = clear($sn_shipping_address["vat_request_date"]);
    $update_srg = "update sales_order_address set vat_request_date = '" . $sn_shipping_vat_request_date . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_vat_request_success        = clear($sn_shipping_address["vat_request_success"]);
    $update_srg = "update sales_order_address set vat_request_success = '" . $sn_shipping_vat_request_success . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_vertex_vat_country_code    = clear($sn_shipping_address["vertex_vat_country_code"]);
    $update_srg = "update sales_order_address set vertex_vat_country_code = '" . $sn_shipping_vertex_vat_country_code . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_house_number               = clear($sn_shipping_address["house_number"]);
    $update_srg = "update sales_order_address set house_number = '" . $sn_shipping_house_number . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);


    $sn_shipping_toevoeging                 = clear($sn_shipping_address["toevoeging"]);
    $update_srg = "update sales_order_address set toevoeging = '" . $sn_shipping_toevoeging . "' where entity_id = " . $shipping_address_id;
    $mysqlitt->query($update_srg);
}






//


$sn_order_items_srg = "SELECT * from sales_order_item where order_id = (SELECT entity_id FROM sales_order WHERE increment_id = '" . $sn_increment_id . "')";
$sn_order_items = fetchAll($mysqli3, $sn_order_items_srg);

var_dump($sn_order_items);


//$cart_id = get_cart_id($mysqlitt);

$update_srg = "update sales_order set quote_id = ". $cart_id." where entity_id = " . $newOrderId;
$mysqlitt->query($update_srg);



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
    

    $tt_pr_id = get_product_id($mysqlitt, $sn_sku);

    $tt_sku = get_sku($mysqlitt, $tt_pr_id);


    add_to_cart($mysqlitt, $tt_sku, $sn_qty_ordered, $cart_id);
    $update_srg = "update quote_item set it_id = " . $sn_item_id . " where it_id is NULL and quote_id =  " . $cart_id;


    $mysqlitt->query($update_srg);

    $quote_item_id_srg = "select item_id from quote_item where it_id = " . $sn_item_id;
    echo $quote_item_id_srg.PHP_EOL;
    //exit;
    $quote_item_id = fetchOne($mysqlitt, $quote_item_id_srg);
    //echo $quote_item_id;
    //exit;


    $alan4 = "order_id,";
    $deger4 = $target_entity_id . ",";

    $alan4 .= "quote_item_id,";
    $deger4 .= $quote_item_id . ",";

    $alan4 .= "store_id,";
    $deger4 .= $storeId . ",";

    $alan4 .= "created_at,";
    $deger4 .= "NOW(),";


    $alan4 .= "updated_at,";
    $deger4 .= "NOW(),";

    $alan4 .= "product_id,";
    $deger4 .= $tt_pr_id . ",";

    $alan4 .= "product_type,";
    $deger4 .= "'simple',";

    $alan4 .= "product_options,";
    $deger4 .= "'" . $sn_product_options . "',";

    $alan4 .= "product_options2,";
    $deger4 .= "'" . $sn_product_options2 . "',";

    $alan4 .= "is_virtual,";
    $deger4 .= "0,";

    $alan4 .= "sku,";
    $deger4 .= "'" . $tt_sku . "',";

    $alan4 .= "`name`,";
    $deger4 .= "'" . $sn_name . "',";

    $alan4 .= "qty_ordered,";
    $deger4 .= "'" . $sn_qty_ordered . "',";

    $alan4 .= "price,";
    $deger4 .= "'" . $sn_price . "',";

    $alan4 .= "base_price,";
    $deger4 .= "'" . $sn_price . "',";

    $alan4 .= "original_price,";
    $deger4 .= "'" . $sn_price . "',";

    $alan4 .= "base_original_price,";
    $deger4 .= "'" . $sn_price . "',";

    $alan4 .= "tax_percent,";
    $deger4 .= "'" . $sn_tax_percent . "',";

    $alan4 .= "tax_amount,";
    $deger4 .= "'" . $sn_tax_amount . "',";

    $alan4 .= "base_tax_amount,";
    $deger4 .= "'" . $sn_tax_amount . "',";

    $alan4 .= "discount_amount,";
    $deger4 .= "'" . $sn_discount_amount . "',";

    $alan4 .= "base_discount_amount,";
    $deger4 .= "'" . $sn_discount_amount . "',";

    $alan4 .= "row_total,";
    $deger4 .= "'" . $sn_row_total . "',";

    $alan4 .= "base_row_total,";
    $deger4 .= "'" . $sn_row_total . "',";

    $alan4 .= "price_incl_tax,";
    $deger4 .= "'" . $sn_price_incl_tax . "',";

    $alan4 .= "base_price_incl_tax,";
    $deger4 .= "'" . $sn_price_incl_tax . "',";


    $alan4 .= "row_total_incl_tax,";
    $deger4 .= "'" . $sn_row_total_incl_tax . "',";

    $alan4 .= "base_row_total_incl_tax,";
    $deger4 .= "'" . $sn_row_total_incl_tax . "',";

    $alan4 .= "it_id,";
    $deger4 .= "'" . $sn_item_id . "',";

    $alan4 .= "processed";
    $deger4 .= "1";

    $insert_srg4 = "insert into sales_order_item (" . $alan4 . ") values (" . $deger4 . ")";
    //echo $insert_srg4;
    //exit;

    $mysqlitt->query($insert_srg4);

    $files_srg = "select * from infogratic_uploadfilelist where quote_id = " . $sn_quote_item_id;
    $files = fetchAll($mysqli3, $files_srg);



    foreach ($files as $fll) 
    {
        $rm_file_link = $fll["file_link"];
        $rm_thumbnail_file_link = $fll["thumbnail_file_link"];
        $rm_file_qty = $fll["file_qty"];
        $rm_type_qty = $fll["type_qty"];
        $rm_fname = $fll["fname"];
        $rm_fname = "|" . $rm_fname;
        $rm_fname = str_replace("|" . $sn_increment_id, $target_increment_id, $rm_fname);



        $rm_file_size = $fll["file_size"];
        $rm_pmstextarea = $fll["pms_textarea"];
        $pms_case = $fll["pms_case"];
        $li_name = $fll["li_name"];
        $li_width = $fll["li_width"];
        $li_height = $fll["li_height"];
        $li_dpi = $fll["li_dpi"];
        $accept = $fll["accept"];

        $alan5 = "quote_id,";
        $deger5 = $quote_item_id . ",";
        
        $alan5 .= "`status`,";
        $deger5 .= "1,";
        
        

        $alan5 .= "order_id2,";
        $deger5 .= "'" . $target_increment_id . "',";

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
            
            
            
            
        } else {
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
        
    
            
        $alan5 .= "download_file_link,";
        $deger5 .= "'',";
        
        $alan5 .= "download_thumbnail_link,";
        $deger5 .= "'',";
        
        $alan5 .= "download_local_link,";
        $deger5 .= "'',";
            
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
        $mysqlitt->query($insert_srg5);

    }
}



fix_order($mysqlitt,$target_increment_id);





echo $cart_id;

function get_cart_id($mysqlitt)
{
    $curl = curl_init();

    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => 'https://ttrepro.nl/rest/V1/integration/customer/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"username":"info@vlaggenactie.nl" ,"password":"As5070995"}',
            CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Cookie: PHPSESSID=0ndc8gika7s4rqg9388c2t0k96'
                ),
        )
    );

    $token = curl_exec($curl);
    $token = str_ireplace('"', '', $token);
    curl_close($curl);
    
    echo $token;
    sleep(5);
   
   


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://ttrepro.nl/rest/V1/carts/mine',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{"customerId":8951}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Bearer '.$token,
    'Cookie: PHPSESSID=th2pblk9o2e36eo00qvf092sfh; X_CACHE_KEY=6782fb5f8c47a7a859f22f0ccd5d75b2'
  ),
));

$response = curl_exec($curl);

curl_close($curl);

echo $response;
sleep(5);



   
   
   
   
    

   
    
  //  $response_array = json_decode($response, true);
//    $cart_id = $response_array["id"];

    $delete_srg = "delete FROM quote_item WHERE quote_id = " . $response;
    $mysqlitt->query($delete_srg);
    return $response;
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
    
    
    
    
    
    echo $tot;

    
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
    
    
    
    $update_srg = "update sales_order set customer_id = 8951 ,customer_email = 'info@vlaggenactie.nl',customer_firstname = 'Vlaggenactie', customer_lastname = '.' where entity_id = ".$oid;
    $mysqli->query($update_srg); 
    
    $update_srg = "update sales_order_grid set customer_id = 8951, customer_email = 'info@vlaggenactie.nl',customer_name = 'Vlaggenactie'  where entity_id = ".$oid;
    $mysqli->query($update_srg); 
    


			

    
    
    
}


function add_to_cart($mysqlitt, $sku, $acs_count, $cart_id)
{
    $curl = curl_init();
    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => 'https://ttrepro.nl/rest/V1/integration/customer/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"username":"info@vlaggenactie.nl" ,"password":"As5070995"}',
            CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Cookie: PHPSESSID=0ndc8gika7s4rqg9388c2t0k96'
                ),
        )
    );

    $token = curl_exec($curl);
    $token = str_ireplace('"', '', $token);
    curl_close($curl);





    $quote_json = '{
                    "cartItem":{"sku":"' . $sku . '","qty":' . (int)$acs_count . ',"quote_id":' . $cart_id . '}

                   }';
                   
    echo $quote_json;
    sleep(2);

    $link = 'https://ttrepro.nl/rest/V1/carts/mine/items';


    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $link,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $quote_json,
        CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$token,
        'Content-Type: application/json'
      ),
    ));

    $resp = curl_exec($curl);
    curl_close($curl);
    echo $resp;
    sleep(2);


}

function get_product_id($mysqlitt,$sku)
{
    $srg = "SELECT entity_id FROM catalog_product_entity WHERE sku = '". $sku."'";
    $pr_id = fetchOne($mysqlitt, $srg);
    if (strlen($pr_id) == 0)
    {
        $pr_id = 2371;
    }
    $pr_id = 2371;
    return $pr_id;
}


function get_sku($mysqlitt, $pr_id)
{
    $srg = "SELECT sku FROM catalog_product_entity WHERE entity_id = ".$pr_id;
    $sku = fetchOne($mysqlitt, $srg);

    return $sku;
}


?>