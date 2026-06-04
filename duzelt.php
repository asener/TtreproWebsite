<?php
include("code/productionprocess/connection.php");
$mysqli3 = new mysqli("195.201.203.24", "tcechcaawa", "w62hPDz5sz", "tcechcaawa");
include("code/productionprocess/fetch.php");

$orderId = 46942;
//$order_increment_id_srg = "select increment_id from sales_order where entity_id = ".$orderId;
//$order_increment_id = fetchOne($mysqli,$order_increment_id_srg);
//echo $order_increment_id;

$srg = "select * from sales_order_payment where parent_id = ".$orderId;
$result = fetchAll($mysqli,$srg);

$shipping_amount_srg = "select shipping_amount from sales_order where entity_id = ".$orderId;
$shipping_amount = fetchOne($mysqli,$shipping_amount_srg);

$grand_total_srg    = "select grand_total from sales_order where entity_id = ".$orderId;
$grand_total        = fetchOne($mysqli,$grand_total_srg);

if (count($result) == 0)
{
    $alan               = "parent_id,";
    $deger              = $orderId.",";
    
    $alan               .= "base_shipping_amount,";
    $deger              .= "'".$shipping_amount."',";
    
    $alan               .= "shipping_amount,";
    $deger              .= "'".$shipping_amount."',";
    
    $alan               .= "base_amount_ordered,";
    $deger              .= "'".$shipping_amount."',";
    

    
    $alan               .= "amount_ordered,";
    $deger              .= "'".$grand_total."',";
    
    $alan               .= "method,";
    $deger              .= "'banktransfer',";
    
    $alan               .= "additional_information";
    $deger              .= "'{\"method_title\":\"Bank Transfer Payment\",\"instructions\":\"\"}'";
    
    $insert_srg = "insert into sales_order_payment (".$alan.") values (".$deger.")";
    $mysqli->query($insert_srg);
}

$target_increment_id = "2024013011";
$target_entity_id = "46943";
$sn_increment_id  = "2024007903";
$sn_entity_id_srg = "select entity_id from sales_order where increment_id = '".$sn_increment_id."'";
$sn_entity_id = fetchOne($mysqli3,$sn_entity_id_srg);



$billing_address_srg = "select * from sales_order_address where addrress_type = 'billing' and parent_id = ".$target_entity_id;
$billing_address = fetchAll($mysqli,$billing_address_srg);
echo count($billing_address);


if (count($billing_address) == 0)
{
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
) select '".$target_entity_id."' as `parent_id`,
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
    `toevoeging` from sales_order_address where address_type = 'billing' and parent_id = ".$orderId;
    echo $insert_srg;
    $mysqli->query($insert_srg);
}


$shipping_address_srg = "select * from sales_order_address where addrress_type = 'shipping' and parent_id = ".$target_entity_id;
$shipping_address = fetchAll($mysqli,$shipping_address_srg);
if (count($billing_address) == 0)
{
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
) select '".$target_entity_id."' as `parent_id`,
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
    `toevoeging` from sales_order_address where address_type = 'shipping' and parent_id = ".$orderId;
    $mysqli->query($insert_srg);
}
//


$sn_order_items_srg = "SELECT * from sales_order_item where order_id = (SELECT entity_id FROM sales_order WHERE increment_id = '". $sn_increment_id."')";
$sn_order_items = fetchAll($mysqli3, $sn_order_items_srg);


$cart_id = get_cart_id($mysqli);





foreach ($sn_order_items as $sn_order_item)
{
    $sn_item_id             = $sn_order_item["item_id"];
    $sn_quote_item_id       = $sn_order_item["quote_item_id"];
    $sn_product_options     = $sn_order_item["product_options"];
    $sn_product_options2    = $sn_order_item["product_options2"];
    $sn_sku                 = $sn_order_item["sku"];
    $sn_name                = $sn_order_item["name"];
    $sn_qty_ordered         = $sn_order_item["qty_ordered"];
    $sn_price               = $sn_order_item["price"];
    $sn_tax_percent         = $sn_order_item["tax_percent"];
    $sn_tax_amount          = $sn_order_item["tax_amount"];
    $sn_discount_amount     = $sn_order_item["discount_amount"];
    $sn_row_total           = $sn_order_item["row_total"];
    $sn_price_incl_tax      = $sn_order_item["price_incl_tax"];
    $sn_row_total_incl_tax  = $sn_order_item["row_total_incl_tax"];

    $tt_pr_id = get_product_id($mysqli, $sn_sku);
    $tt_sku = get_sku($mysqli, $tt_pr_id);

   
    add_to_cart($mysqli, $tt_sku, $sn_qty_ordered, $cart_id);
    $update_srg = "update quote_item set it_id = " . $sn_item_id . " where it_id is NULL and quote_id =  " . $cart_id;
 
    
    $mysqli->query($update_srg);

    $quote_item_id_srg = "select item_id from quote_item where it_id = " . $sn_item_id;
  echo $quote_item_id_srg;
  exit;
    $quote_item_id = fetchOne($mysqli,$quote_item_id_srg);
      echo $quote_item_id;
    exit;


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
    $deger4 .= "'". $sn_product_options."',";

    $alan4 .= "product_options2,";
    $deger4 .= "'" . $sn_product_options2 . "',";

    $alan4 .= "is_virtual,";
    $deger4 .= "0,";

    $alan4 .= "sku,";
    $deger4 .= "'". $tt_sku."',";

    $alan4 .= "name,";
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

    $insert_srg4 = "insert into sales_order_item (".$alan4.") values (".$deger4.")";
    echo $insert_srg4;
    exit;

    $mysqli->query($insert_srg4);

    $files_srg = "select * from infogratic_uploadfilelist where quote_id = " . $sn_quote_item_id;
    $files = fetchAll($mysqli3, $files_srg);



    foreach ($files as $fll)
    {
        $rm_file_link           = $fll["file_link"];
        $rm_thumbnail_file_link = $fll["thumbnail_file_link"];
        $rm_file_qty               = $fll["file_qty"];
        $rm_type_qty               = $fll["type_qty"];
        $rm_fname                  = $fll["fname"];
        $rm_fname = "|".$rm_fname;
        $rm_fname = str_replace("|".$order_increment_id,$new_increment_id,$rm_fname);



        $rm_file_size              = $fll["file_size"];
        $rm_pmstextarea            = $fll["pmstextarea"];
        $pms_case                  = $fll["pms_case"];
        $li_name                   = $fll["li_name"];
        $li_width                  = $fll["li_width"];
        $li_height                 = $fll["li_height"];
        $li_dpi                    = $fll["li_dpi"];
        $accept                    = $fll["accept"];

        $alan5 = "quote_id,";
        $deger5 = $quote_item_id . ",";

        $alan5 .= "file_link,";

        if (is_null($rm_file_link)) {
            $deger5 .= "NULL,";
        } else
        {
            $deger5 .= "'". $rm_file_link."',";
        }

        $alan5 .= "thumbnail_file_link,";

        if (is_null($rm_thumbnail_file_link)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $rm_thumbnail_file_link . "',";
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
        $alan5 .= "pmstextarea,";
        if (is_null($rm_pmstextarea)) {
            $deger5 .= "NULL,";
        } else {
            $deger5 .= "'" . $rm_pmstextarea . "',";
        }


        //$pms_case
        $alan5 .= "pmscase,";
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

        $insert_srg5 = "insert into infogratic_uploadfilelist (".$alan5.") values (".$deger5.")";
        $mysqli->query($insert_srg5);



    }





}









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
            CURLOPT_POSTFIELDS => '{"username":"info@snellermedia.nl" ,"password":"As5070995"}',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Cookie: PHPSESSID=0ndc8gika7s4rqg9388c2t0k96'
            ),
        )
    );

    $token = curl_exec($curl);
    $token = str_ireplace('"', '', $token);
    curl_close($curl);

    $curl = curl_init();

    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => 'https://ttrepro.nl/rest/V1/carts/mine',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token,
                'Cookie: PHPSESSID=0ndc8gika7s4rqg9388c2t0k96'
            ),
        )
    );

    $response = curl_exec($curl);
    curl_close($curl);
    $response_array = json_decode($response, true);
    $cart_id = $response_array["id"];

    $delete_srg = "delete FROM quote_item WHERE quote_id = " . $cart_id;
    $mysqlitt->query($delete_srg);
    return $cart_id;
}

function add_to_cart($mysqlitt,$sku,$acs_count, $cart_id)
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
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"username":"info@snellermedia.nl" ,"password":"As5070995"}',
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
                    "cartItem":{"sku":"'.$sku.'","qty":'.$acs_count.',"quote_id":'.$cart_id.'}

                   }';

    $link =  'https://'.$_SERVER['SERVER_NAME'].'/rest/V1/carts/mine/items';


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $link ,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      	  CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_SSL_VERIFYPEER =>  false,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => $quote_json,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer '.$token,
        'Content-Type: application/json'
      ),
    ));

    curl_exec($curl);
    curl_close($curl);


}

function get_product_id($mysqlitt,$sku)
{
    $srg = "SELECT entity_id FROM catalog_product_entity WHERE sku = '". $sku."'";
    $pr_id = fetchOne($mysqlitt, $srg);
    if (strlen($pr_id) == 0)
    {
        $pr_id = 2371;
    }
    return $pr_id;
}


function get_sku($mysqlitt, $pr_id)
{
    $srg = "SELECT sku FROM catalog_product_entity WHERE entity_id = ".$pr_id;
    $sku = fetchOne($mysqlitt, $srg);

    return $sku;
}

?>