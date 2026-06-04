<?php
include("connection.php");
include("fetch.php");

file_put_contents("cx.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);


$cart_id = $_POST["c"];
file_put_contents("cx.txt",$cart_id.PHP_EOL,FILE_APPEND);


$output = [];
$days_srg = "select data from settings where type = 'dates'";
$days_result = fetchOne($mysqli,$days_srg);

file_put_contents("cx.txt",$days_result.PHP_EOL,FILE_APPEND);


$days_result = json_decode($days_result,true);

$pr_day = 0;

// fix_prices

$__srg = "update quote_item set price_1 = price_0 where quote_id = ? and price_0 > 0 and price_1 = 0";
insert_query_s($mysqli,$__srg,$cart_id);


$__srg = "update quote_item set price_2 = price_1 where quote_id = ? and price_1 > 0 and price_2 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

$__srg = "update quote_item set price_3 = price_2 where quote_id = ? and price_2 > 0 and price_3 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

$__srg = "update quote_item set price_4 = price_3 where quote_id = ? and price_3 > 0 and price_4 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

$__srg = "update quote_item set price_5 = price_4 where quote_id = ? and price_4 > 0 and price_5 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

$__srg = "update quote_item set price_6 = price_5 where quote_id = ? and price_5 > 0 and price_6 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

$__srg = "update quote_item set price_7 = price_6 where quote_id = ? and price_6 > 0 and price_7 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

$__srg = "update quote_item set price_8 = price_7 where quote_id = ? and price_7 > 0 and price_8 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

$__srg = "update quote_item set price_9 = price_8 where quote_id = ? and price_8 > 0 and price_9 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

$__srg = "update quote_item set price_10 = price_9 where quote_id = ? and price_9 > 0 and price_10 = 0";
insert_query_s($mysqli,$__srg,$cart_id);

// fix_prices bitis

$cnt_srg = "select count(item_id) as cnt from quote_item where quote_id = ?";
$cnt = (int)fetchOne_s($mysqli,$cnt_srg,$cart_id,"cnt");

//usleep(100000);

$price_0_cnt_srg = "select  count(item_id) as cnt from quote_item where price_0 > 0 and  quote_id = ?";
$price_0_cnt = (int)fetchOne_s($mysqli,$price_0_cnt_srg,$cart_id,"cnt");

if ($price_0_cnt == $cnt)
{
    $pr_day = 0;
}

//usleep(100000);

$price_1_cnt_srg = "select count(item_id) as cnt from quote_item where price_1 > 0 and  quote_id = ?";
$price_1_cnt = (int)fetchOne_s($mysqli,$price_1_cnt_srg,$cart_id,"cnt");

if ($price_1_cnt == $cnt)
{
    $pr_day = 1;
}

//usleep(100000);

$price_2_cnt_srg = "select count(item_id) as cnt from quote_item where price_2 > 0 and  quote_id = ?";
$price_2_cnt = (int)fetchOne_s($mysqli,$price_2_cnt_srg,$cart_id,"cnt");

if ($price_2_cnt == $cnt)
{
    $pr_day = 2;
}

//usleep(100000);
$price_3_cnt_srg = "select count(item_id) as cnt from quote_item where price_3 > 0 and  quote_id = ?";
$price_3_cnt = (int)fetchOne_s($mysqli,$price_3_cnt_srg,$cart_id,"cnt");

if ($price_3_cnt == $cnt)
{
    $pr_day = 3;
}

//usleep(100000);
$price_4_cnt_srg = "select count(item_id) as cnt from quote_item where price_4 > 0 and  quote_id = ?";
$price_4_cnt = (int)fetchOne_s($mysqli,$price_4_cnt_srg,$cart_id,"cnt");

if ($price_4_cnt == $cnt)
{
    $pr_day = 4;
}

//usleep(100000);
$price_5_cnt_srg = "select count(item_id) as cnt from quote_item where price_5 > 0 and  quote_id = ?";
$price_5_cnt = (int)fetchOne_s($mysqli,$price_5_cnt_srg,$cart_id,"cnt");

if ($price_5_cnt == $cnt)
{
    $pr_day = 5;
}

//usleep(100000);
$price_6_cnt_srg = "select count(item_id) as cnt from quote_item where price_6 > 0 and  quote_id = ?";
$price_6_cnt = (int)fetchOne_s($mysqli,$price_6_cnt_srg,$cart_id,"cnt");

if ($price_6_cnt == $cnt)
{
    $pr_day = 6;
}
//usleep(100000);
$price_7_cnt_srg = "select count(item_id) as cnt from quote_item where price_7 > 0 and  quote_id = ?";
$price_7_cnt = (int)fetchOne_s($mysqli,$price_7_cnt_srg,$cart_id,"cnt");

if ($price_7_cnt == $cnt)
{
    $pr_day = 7;
}

//usleep(100000);
$price_8_cnt_srg = "select count(item_id) as cnt from quote_item where price_8 > 0 and  quote_id = ?";
$price_8_cnt = (int)fetchOne_s($mysqli,$price_8_cnt_srg,$cart_id,"cnt");

if ($price_9_cnt == $cnt)
{
    $pr_day = 8;
}

//usleep(100000);

$price_9_cnt_srg = "select count(item_id) from quote_item where price_9 > 0 and  quote_id = ?";
$price_9_cnt = (int)fetchOne_s($mysqli,$price_9_cnt_srg,$cart_id,"cnt");

if ($price_9_cnt == $cnt)
{
    $pr_day = 9;
}

//usleep(100000);
$price_10_cnt_srg = "select count(item_id) as cnt from quote_item where price_10 > 0 and  quote_id = ?";
$price_10_cnt = (int)fetchOne_s($mysqli,$price_10_cnt_srg,$cart_id,"cnt");

if ($price_10_cnt == $cnt)
{
    $pr_day = 10;
}




//sleep(1);

$srg = "select item_id,product_id,
round(price_".$pr_day.",2) as total,
round(price_".$pr_day.",2) as price,
round(qty,0) as qty

from quote_item where quote_id = ?";


$result_all = fetchAll_s($mysqli,$srg,$cart_id);
//sleep(1);


$dat_tot = (float)fetchOne_s($mysqli,"select round(price_".$pr_day.",2) as rnx from quote_item where quote_id = ?",$cart_id,"rnx");

$hata_count = 0;
foreach ($result_all as $result_a)
{
    $___price = $result_a["price"];
    if ($___price == 0)
    {
        $hata_count++;;
    } 
}
$hata_txt = "hatayok";
if ($hata_count > 0)
{
    $hata_txt = "hatavar";
}


if ($dat_tot == 0)
{
    $post_data = "cart_id=".$cart_id;
    //$link = "https://fileapi.ttrepro.nl/code/calculatecartprice2/calculate_cart.php";
    //sleep(10);
   // post_data($link,$post_data);
}
else
{





$array = [];
$geen_toeslag = 0;
$geen_toeslag_day = 0;
foreach ($days_result as $days_res)
{
    $which_day = $days_res["which_day"];

    $record_count_srg = "select count(item_id) as cnt from quote_item  where price_".$which_day." > 0 and  quote_id = ?";
    
    $record_count = fetchOne_s($mysqli,$record_count_srg,$cart_id,"cnt");

    
    
    if ($record_count == count($result_all))
    {
        $tot_srg = "select round(sum(price_".$which_day." - price_".$pr_day.") ,2) as rnx from quote_item where price_".$which_day." > 0 and  quote_id = ?";
        

          
          
        $tot = fetchOne_s($mysqli,$tot_srg,$cart_id,"rnx");
        #usleep(50000);
        
        $new_arr = [];
        $new_arr["day"]         = $which_day;
        $new_arr["day_name"]    = $days_res["day_name"];
        $new_arr["day_type"]    = $days_res["day_type"];
        $new_arr["daystr"]      = $days_res["daystr"];
        $new_arr["tot"]         = $tot;
        
        if ($geen_toeslag == 0 )
        {
            $array[] = $new_arr;
            if ($tot == 0)
            {
                if ($which_day == 10)
                {
                    $geen_toeslag = 1;
                    $geen_toeslag_day = $which_day;
                }
                
            }
        }
    }
}


 
$time = get_start_date($days_result,$geen_toeslag_day - 1);
$new_arrray = [];
$new_arrray["diff"] = $array;
$new_arrray["dat"] = $result_all;

$new_arrray["startdate"] = $time;

 $new_arrray["error"]   = $hata_txt;
 
 
$link = "https://ttrepro.nl/apply_rules.php";
$post_data = "qid=".$cart_id;
$a_snc = post_data($link,$post_data);


$discount = 0;
$link = "https://ttrepro.nl/getdiscount.php";
$post_data = "cid=".$cart_id;
$_snc = post_data($link,$post_data);
$bas = strpos($_snc,"{");

$_snc = substr($_snc,$bas);

if (strlen($_snc) > 0)
{
    $snc_array = json_decode($_snc,true);
    $stat = $snc_array["stat"];
    if ($stat == "ok")
    {
        $discount = (float)$snc_array["amount"];
        if ($discount < 0)
        {
            $discount = $discount * -1;
        }
    }
}







$new_arrray["discount"] = round($discount,2);
 
 
 
 
echo json_encode($new_arrray);




    
file_put_contents("pp3.txt",json_encode($new_arrray).PHP_EOL,FILE_APPEND);



$insert_srg = "update infogratic_cart set output = ? ,bit = ? where id = ?";
insert_query_sss($mysqli,$insert_srg,json_encode($new_arrray),time(),$record_id);



}






function get_start_date($days_result,$which)
{
    $snc = "";
    for ($i = count($days_result) -1;$i > 0;$i--)
    {
        $which_day = $days_result[$i]["which_day"];
        $which_date = $days_result[$i]["date"];
        if ($which_day == $which)
        {
            $snc = $which_date;
        }
    }
    date_default_timezone_set('Europe/Amsterdam');

    $time = strtotime($snc);
    $time_length = strlen($time);
    $time_diff = 13 - $time_length;
    
    for ($i = 1;$i <= $time_diff;$i++)
    {
        $time = $time * 10;
    };
    return $time;
}













?>