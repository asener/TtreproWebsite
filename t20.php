<?php
function clear($str)
{
    if (is_null($str)) {
        $str = "";
    }
    $str = str_replace("'","''",$str);
    return $str;
}


session_start();

$mysqlitt = new mysqli("localhost", "ttrepro12", "xhj6F5C4kNipsNem", "ttrepro12");
$mysqli3 = new mysqli("195.201.203.24", "tcechcaawa", "w62hPDz5sz", "tcechcaawa");
include("code/productionprocess/fetch.php");

$orderId = 46942;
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




$izinli_emails = ["info@vlagzo.nl"];

$izinli_emails = [3540,3740,3741,3883,4294,3632,3862,5057,5113];

try
{

    $_firstName = 'Snellermedia';
    $_lastName = 'B.V.';
    $_email = 'info@snellermedia.nl';

  $srg = "SELECT child_store_id FROM sales_order_grid
WHERE  length(child_store_id) > 0 and website_name = 'Snellermedia'";
   $result =  fetchCol($mysqlitt,$srg,"child_store_id");
   $result = "'".implode("','",$result)."'";



   $srg1    = "SELECT entity_id,increment_id,shipping_address_id,quote_id,customer_email,customer_id FROM sales_order where increment_id not in (".$result.")
    and entity_id > 13592 AND status <> 'canceled' and mollie_transaction_id is not NULL and customer_email <> 'asener1980@gmail.com' order by entity_id asc limit 20";


    $srg1 = "SELECT entity_id,increment_id,shipping_address_id,quote_id,customer_email,customer_id FROM sales_order where increment_id not in (".$result.")
    and entity_id > 13592 AND status <> 'canceled' and mollie_transaction_id is not NULL and customer_email <> 'asener1980@gmail.com' or increment_id in (select `increment_id` from sales_order_grid where child_store_id like '%bol.com%') order by entity_id asc limit 10000";
    
    
/* $srg1 = "SELECT entity_id,increment_id,shipping_address_id,quote_id,customer_email,customer_id FROM sales_order where increment_id not in (".$result.")
    and entity_id > 13592 AND status <> 'canceled' and mollie_transaction_id is not NULL and customer_email <> 'asener1980@gmail.com' or increment_id in (select `increment_id` from sales_order_grid where child_store_id like '%bol.com%') or increment_id = '2024008334' order by entity_id asc limit 10000";/*
    
    
    
    
   // $srg1 = "SELECT entity_id,increment_id,shipping_address_id,quote_id,customer_email,customer_id FROM sales_order where increment_id = '2024008243'";
    
    //mollieden gelen expired larda sıkıntı var
    /*$srg1 = "SELECT entity_id,increment_id,shipping_address_id,quote_id,customer_email,customer_id FROM sales_order where increment_id not in (".$result.")
    and entity_id > 13592 AND increment_id like '2024%' and   mollie_transaction_id is not NULL and customer_email <> 'asener1980@gmail.com' or increment_id in (select `increment_id` from sales_order_grid where child_store_id like '%bol.com%') order by entity_id asc limit 10000";*/


    //$srg1 = "select entity_id,increment_id,customer_id from sales_order where status <> 'canceled' and mollie_transaction_id is not NULL and customer_email <> 'asener1980@gmail.com'  order by entity_id desc limit 500";


   $result1 = fetchAll($mysqli3,$srg1);
  // var_dump($result1);



    if (count($result1) > 0)
    {
        foreach ($result1 as $res1)
        {
            $increment_id           = $res1["increment_id"];
            $entity_id              = $res1["entity_id"];
            $customer_email         = (int)$res1["customer_id"];
            
             
            

            echo $increment_id.PHP_EOL;
            if ($increment_id == "2024008243")
            {
                //echo "aktar";
               // exit;
            }

            $c_store_id_srg = "select child_store_id from sales_order_grid where entity_id = ".$entity_id;
            $c_store_id = fetchOne($mysqli3,$c_store_id_srg);



            $post_res = "";

            if (strpos($c_store_id,"bol.com") !== false)
            {
                $post_res = "paid";
            }
            else
            {
                $post_res = "";
                $post_res_srg = "select status from mollie_payment_status where increment_id = '".$increment_id."'";
                $post_res = fetchOne($mysqli3,$post_res_srg);
               
                if ($increment_id == "2024009121")
            {
              // echo $post_res;
                //exit;
                $post_res = "paid";
                
            }
            
            //option_kontrol
            $xproducts_srg = "select * from sales_order_item where order_id = ".$entity_id." and (product_options2 is NULL)";
            $xproducts = fetchAll($mysqli3,$xproducts_srg);
            if (count($xproducts) > 0)
            {
                $link = "https://snellermedia.nl/set_order_data.php";
                $post_data  = "oid=".$entity_id;
                post_data($link,$post_data);
            }

            
            
            
               
                if ($post_res !== "paid")
                {
                    $link       = "https://snellermedia.nl/code/payment/paymentcontrol2.php";
                    $post_data  = "inc=".$entity_id;
                    $pos_result = post_data($link,$post_data);
    
    
                    $post_result_array = json_decode($pos_result,true);
                    $post_res = $post_result_array["status"];
                    echo $post_res.PHP_EOL;
                }
                
                

                if (in_array($customer_email,$izinli_emails))
                {
                    $post_res = "paid";
                }
                echo $post_res.PHP_EOL;
                
                
                
                $allowed_order_id_srg = "select block_id from blockmail where type = 'allowed_order_id_sn'";
                $allowed_order_id = fetchOne($mysqlitt, $allowed_order_id_srg);
                
                echo $allowed_order_id;
                if (strlen($allowed_order_id) > 0)
                {
                     if ($increment_id == (string)$allowed_order_id)
                    {
                        $post_res = "paid";
                    }
                }
               


                $quote_id = $res1["quote_id"];

                
            }



            $production_day_srg = "select length(production_day) as cnt from sales_order_grid where entity_id = ?";
            $production_day  = (int)fetchOne_s($mysqli3,$production_day_srg,$entity_id,"cnt");
            echo "production day : ".$production_day.PHP_EOL;



            if (strlen($production_day) == 0 || is_null($production_day))
            {
                $hata_email = "asener1980@gmail.com";
                $subject = "snellermedia order id :".$entity_id." eksikler var. Acil düzeltir misin. Siparişi aktaramıyorum";
                $mailbody = $subject;
                send_hata_email($hata_email,$subject,$mailbody);
                send_hata_email("erhandemir2018@gmail.com",$subject,$mailbody);

                exit;
            }



            echo "knm : 0".PHP_EOL;

            $sn_sira_srg = "select * from sn_sira where increment_id = '".$increment_id."' and site = 'Snellermedia'";

            $sn_sira = fetchAll($mysqlitt,$sn_sira_srg);
            echo count($sn_sira);



            file_put_contents("sn_sira.txt",$increment_id."---".count($sn_sira).PHP_EOL,FILE_APPEND);

            if ($post_res == "paid" && $production_day >= 0 && count($sn_sira) == 0)
            {
                $insert_srg = "insert into sn_sira (increment_id,site) values ('".$increment_id."','Snellermedia');";
                file_put_contents("sn_sira.txt",$insert_srg.PHP_EOL,FILE_APPEND);
                $mysqlitt->query($insert_srg);
                echo $insert_srg;
                
               // exit;
               include("ttx2.php");
               
                
                //exit;


                $incrementId = "";
                echo "knm : 1".PHP_EOL;
                echo "knm : 2".PHP_EOL;
                // Submit the quote and create the order
                echo "knm : 30".PHP_EOL;
                echo time().PHP_EOL;

                echo "knm : 31".PHP_EOL;
                echo time().PHP_EOL;


                echo "knm : 32".PHP_EOL;
                echo time().PHP_EOL;


                echo "knm : 33".PHP_EOL;
                echo time().PHP_EOL;

                echo "knm : 3".PHP_EOL;
                
                
                
                
                
                $tt_increment_id_srg = "select increment_id from sales_order_grid where child_store_id = ? and website_name = 'Snellermedia'";
                $tt_increment_id = fetchOne_s($mysqlitt,$tt_increment_id_srg,$increment_id,"increment_id");
                
                
                $link = "https://fileapi.ttrepro.nl/code/productionprocess/autom/fix_order.php";
                $post_data = "i=1";
                post_data($link,$post_data);
                
                
                $link       = "https://fileapi.ttrepro.nl/code/order/order_mail.php";
                $post_data  = "inc=".$tt_increment_id;
                $pos_result = post_data($link,$post_data);
                
                
                
                exit;

        }
        }
    }
 }
catch(Exception $e)
{
	//hata var ise burada yakalanır
	echo "mesaj -> ".$e->getMessage(); //hata çıktısı üretilir
}



include("media_control.php");
include("file_control.php");
include("set_spandoekframe.php");
include("setfnames.php");


function get_remote_item($mysqli3,$order_id,$knm)
{
    $srg = "select * from sales_order_item where order_id = ".$order_id." order by quote_item_id asc limit ".$knm.",1";
    $result = fetchAll($mysqli3,$srg);
    return $result[0];
}

function set_sequence_value($mysqli)
{
    $last_increment_id_srg = "SELECT increment_id  FROM sales_order where store_id = 19  ORDER BY entity_id DESC LIMIT 1";
    $last_increment_id  = fetchOne($mysqlitt,$last_increment_id_srg);

    $last_increment_id = "|".$last_increment_id;

    $last_increment_id = str_replace("|20","",$last_increment_id);

    $sequcence_increment_id_srg  =  "SELECT sequence_value FROM sequence_order_19 ORDER BY sequence_value DESC LIMIT 1";
    $sequcence_increment_id = fetchOne($mysqlitt,$sequcence_increment_id_srg);

    if ($sequcence_increment_id !== $last_increment_id)
    {
        $insert_srg = "insert into sequence_order_19 (sequence_value) values (".$last_increment_id.")";
        $mysqlitt->query($insert_srg);
    }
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

function get_sheet_links($mysqlitt,$quote_item_id)
{
    $srg = "select product_options2 from sales_order_item where quote_item_id = ".$quote_item_id;
    $product_options2 = fetchOne($mysqlitt,$srg);
    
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
    return $sheet_links;
}



?>