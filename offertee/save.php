<?php 



include ("../code/productionprocess/connection.php");
include ("../code/productionprocess/fetch.php");

// JSON verisini al  
$data = file_get_contents("php://input");

//file_put_contents("dat.txt",$data.PHP_EOL,FILE_APPEND);

/*$data = '[{"name":"Vlag (eigen formaat)","offid":"6","quantity":"1","price":"7.33",
"options":[{"atr_def":"Breedte","atr_val":"30"},{"atr_def":"Hoogte","atr_val":"20"},{"atr_def":"Type","atr_val":"Staand model"},{"atr_def":"Materiaal","atr_val":"Flag"},{"atr_def":"Mastzijde","atr_val":"Links"},{"atr_def":"Gewenste afwerking","atr_val":"Met tunnel (boven)"},{"atr_def":"Kleur band, haken en garen","atr_val":"Wit"}],"shipping_method":"0","shipping_fee":"0","shipping_company":"ttrepro test","shipping_contact_name":"fatih test kaya test","shipping_street":"molenstein","shipping_postcode":"3454pt","shipping_housenumber":"5","shipping_toevoeging":"d","shipping_city":"de meern","select_country":"NL","tax_rate":"21","date_expire":"2024-12-11","date_delivery":"2024-12-28","payment_type":"0","payment_description":"","cash_amount":"0"}]';*/




$data_array = json_decode($data,true);


if (count($data_array) > 0)
{
    $first_array = $data_array[0];
    $offid                  = $first_array["offid"];
    
   
 
    
    $srg = "SELECT * FROM sales_order_grid WHERE offerte_id = ?";
    $orders = fetchAll_s($mysqli,$srg,$offid);
    
    
 
    if (count($orders) > 0)
    {
        $out = [];
        $out["stat"] = "fail";
        $out["msg"] = "There is an order associated with this offerte already";
        
        echo json_encode($out);
        exit;
    }
    
    
    
    $shipping_method        = $first_array["shipping_method"];
    $shipping_fee           = $first_array["shipping_fee"];
    $shipping_company       = $first_array["shipping_company"];
    $shipping_contact_name  = $first_array["shipping_contact_name"];
    $shipping_street        = $first_array["shipping_street"];
    $shipping_postcode      = $first_array["shipping_postcode"];
    $shipping_housenumber   = $first_array["shipping_housenumber"];
    $shipping_toevoeging    = $first_array["shipping_toevoeging"];
    $shipping_city          = $first_array["shipping_city"];
    $select_country         = $first_array["select_country"];
    $tax_rate               = $first_array["tax_rate"];
    $date_expire            = $first_array["date_expire"];
    $date_delivery          = $first_array["date_delivery"];
    $payment_type           = $first_array["payment_type"];
    $payment_description    = $first_array["payment_description"];
    $cash_amount            = $first_array["cash_amount"];
    
    

    
    $delete_srg = "delete from vlaggenactie_offerteitemoptions where offerte_id = ?";
    insert_query_s($mysqli,$delete_srg,$offid);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"payment_type",$payment_type);
    

    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"cash_amount",$cash_amount);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"payment_description",$payment_description);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"tax_rate",$tax_rate);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"date_expire",$date_expire);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"date_delivery",$date_delivery);
    
    $update_srg = "update vlaggenactie_offerte set expire_date = ? where id = ?";
    insert_query_ss($mysqli,$update_srg,$date_expire,$offid);
    
    $update_srg = "update vlaggenactie_offerte set delivery_date = ? where id = ?";
    insert_query_ss($mysqli,$update_srg,$date_delivery,$offid);
    
    
    $update_srg = "update vlaggenactie_offerte set stat = 1 where id = ?";
    insert_query_s($mysqli,$update_srg,$offid);
    
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_method",$shipping_method);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_fee",$shipping_fee);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_company",$shipping_company);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_contact_name",$shipping_contact_name);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_street",$shipping_street);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_postcode",$shipping_postcode);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_housenumber",$shipping_housenumber);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_toevoeging",$shipping_toevoeging);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"shipping_city",$shipping_city);
    
    $insert_srg = "insert into vlaggenactie_offerteitemoptions (offerte_id,option_name,option_value) values (?,?,?)";
    insert_query_sss($mysqli,$insert_srg,$offid,"select_country",$select_country);
    
    $delete_srg = "delete from vlaggenactie_offerteitems where offerte_id = ?";
    insert_query_s($mysqli,$delete_srg,$offid);
    
    foreach ($data_array as $data_arr)
    {
        $product_name = $data_arr["name"];
        $options      = json_encode($data_arr["options"]);
        $qty          = $data_arr["quantity"];
        $price        = $data_arr["price"];
        
        $insert_srg = "insert into vlaggenactie_offerteitems (offerte_id, product_name, options, qty, price, tar) values (?,?,?,?,?,now())";
        insert_query_sssss($mysqli,$insert_srg,$offid,$product_name,$options,$qty,$price);
        
    }
    
    $link = "https://fileapi.ttrepro.nl/code/productionprocess/offerte_created_email.php";
    $post_data = "id=".$offid;
    post_data($link,$post_data);
    
    
    $link2 = "https://fileapi.ttrepro.nl/code/pdf/create_offerte_pdf.php";
    $post_data2 = "inc=".$offid;
    post_data($link2,$post_data2);
    
    
    $out = [];
    $out["stat"] = "ok";
    $out["msg"] = "";
    echo json_encode($out);
}



?>  