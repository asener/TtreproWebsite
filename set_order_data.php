<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/connection_local.php");
include("code/productionprocess/fetch.php");


$oid = $_POST["oid"];
$increment_id = fetchOne($mysqli,"SELECT increment_id FROM sales_order WHERE entity_id = ".$oid);

//$increment_id = "2023005703";
echo $increment_id.PHP_EOL;echo $increment_id.PHP_EOL;
if (strlen($increment_id) == 0)
{
    exit;
}
$update_srg = "update sales_order set revised  = 1 where increment_id = '".$increment_id."'";
$mysqli->query($update_srg);

$order_id_srg = "select entity_id from sales_order where increment_id = '".$increment_id."'"; 
$order_id = fetchOne($mysqli,$order_id_srg);
echo "order id :".$order_id.PHP_EOL;

$quote_id_srg = "select quote_id from sales_order where increment_id = ".$increment_id;
$quote_id = fetchOne($mysqli,$quote_id_srg);
echo "quote_id :".$quote_id.PHP_EOL;


// revision
revise($mysqli,$quote_id);

$address_id_srg = "select add_id from quote where entity_id = ".$quote_id;
$address_id = fetchOne($mysqli,$address_id_srg);
echo "address_id : ".$address_id.PHP_EOL;




$shipping_address_srg = "select city,company,country_id,firstname,lastname,postcode,street,telephone,house_number,toevoeging from customer_address_entity where entity_id = ".$address_id;
echo $shipping_address_srg;
$shipping_address = fetchAll($mysqli,$shipping_address_srg);


echo json_encode($shipping_address);
echo PHP_EOL;

$billing_country_id_srg = "select country_id from sales_order_address where address_type = 'billing' and  parent_id = ".$order_id;
$billing_country_id = fetchOne($mysqli,$billing_country_id_srg);

echo $billing_country_id;
echo PHP_EOL;





if (count($shipping_address) > 0)
{
    $shipping_address = $shipping_address[0];
    
    
    $shipping_city          = temizle($shipping_address["city"]);
    $shipping_company       = temizle($shipping_address["company"]);
    $shipping_country_id    = temizle($shipping_address["country_id"]);
    $shipping_firstname     = temizle($shipping_address["firstname"]);
    $shipping_lastname      = temizle($shipping_address["lastname"]);
    $shipping_postcode      = temizle($shipping_address["postcode"]);
    $shipping_street        = temizle($shipping_address["street"]);
    $shipping_telephone     = temizle($shipping_address["telephone"]);
    $shipping_house_number  = temizle($shipping_address["house_number"]);
    $shipping_toevoeging    = temizle($shipping_address["toevoeging"]);
    
    
    $update_srg = "update sales_order_address 
                        set city = '".$shipping_city."',
                            company = '".$shipping_company."',
                            country_id = '".$shipping_country_id."',
                            firstname = '".$shipping_firstname."',
                            lastname = '".$shipping_lastname."',
                            postcode = '".$shipping_postcode."',
                            street = '".$shipping_street."',
                            telephone = '".$shipping_telephone."',
                            house_number = '".$shipping_house_number."',
                            toevoeging = '".$shipping_toevoeging."'
                            
                    where parent_id = ".$order_id." and address_type = 'shipping'";
    $mysqli->query($update_srg);                
}





    $qq_srg = "select item_id,value from quote_item_option where item_id in (select item_id from quote_item where quote_id = ?) and code = 'custom_option'";
  
    $qq_s = fetchAll_s($mysqli,$qq_srg,$quote_id);
  
 
 
  
  foreach ($qq_s as $qq_)
  {
      $qq_item_id = $qq_["item_id"];
      $qq_value   = $qq_["value"];
      
      
    
      
      $product_options_srg = "select product_options2 from sales_order_item where quote_item_id = ?";
      $product_options = fetchOne_s($mysqli,$product_options_srg,$qq_item_id,"product_options2");
      
      
      if (strlen($product_options) == 0)
      {
          
              $update_srg = "update sales_order_item set product_options2 = ? where quote_item_id = ?";
              insert_query_ss($mysqli,$update_srg,$qq_value,$qq_item_id);
         
      }
      
  }
  
  
  
  
  $day_srg = "select shipping_day from quote where entity_id = ".$quote_id;
  
  echo $day_srg;
  $day = fetchOne($mysqli,$day_srg);
  
  echo "day : ".$day.PHP_EOL;


  $items_srg = "select * from quote_item where quote_id = ".$quote_id;
  $items = fetchAll($mysqli,$items_srg);
  foreach ($items as $item)
  {
      $item_id  = $item["item_id"];
      
      $qty          = $item["qty"];
      $row_total    = $item["price_".$day];
      
      $hardware_fee = (float)fetchOne($mysqli,"select count(id) * 30 from infogratic_uploadfilelist where quote_id = ".$item_id." and pms_case = 2 and length(pms_textarea) > 0");
	  $software_fee = (float)fetchOne($mysqli,"select count(id) * 15 from infogratic_uploadfilelist where quote_id = ".$item_id." and pms_case = 1 and length(pms_textarea) > 0");
        if (strlen($hardware_fee) == 0)
        {
            $hardware_fee = 0;
        }
        
        if (strlen($software_fee) == 0)
        {
            $software_fee = 0;
        }
      
      
      
      
      
      $price        = $row_total / (int)$qty;
      
     
      $row_total = round($row_total,2);
      
      $row_total = (float)$item["price_".$day] +  ($hardware_fee + $software_fee);
      
      
      
      
      
      $price = round($price,2);
      $tax = 0;
      if ($billing_country_id == "NL")
      {
          $tax = $row_total * 0.21;
          $tax = round($tax,2);
      }
      
      $update_srg = "update sales_order_item 
                            set price               = '".$price."',
                                base_price          = '".$price."',
                                original_price      = '".$price."',
                                base_original_price = '".$price."',
                                row_total           = '".$row_total."',
                                base_row_total      = '".$row_total."', 
                                tax_amount          = '".$tax."',
                                base_tax_amount     = '".$tax."'
                                
      
      
      where quote_item_id = ".$item_id;
      
      $mysqli->query($update_srg);
  }
  
  
  
  $shipping_amount_srg = "SELECT case when shipping_method = 'customshipping' then shipping_price_tt
				when shipping_method = 'onbezorg' then shipping_price_on
				when shipping_method = 'pickup' then '0' END AS shipping_price


FROM quote WHERE entity_id = ".$quote_id.";";
$shipping_amount = fetchOne($mysqli,$shipping_amount_srg);



    $shipping_method_srg = "select shipping_method FROM quote WHERE entity_id = ".$quote_id;
    $shipping_method = fetchOne($mysqli,$shipping_method_srg);

    
    if ($shipping_method == "pickup")
    {
        $pickup_price = fetchOne($mysqli,"SELECT (shipping_pr_packaging_pickup  + 19) FROM quote WHERE entity_id = ".$quote_id." AND contains_probo_product > 0");
        
        
        $pickup_price = fetchOne($mysqli,"SELECT (shipping_pr_packaging_pickup * 0.8) FROM quote WHERE entity_id = ".$quote_id." AND contains_probo_product > 0");
        
        $shipping_data_srg = "select output from infogratic_cartdata where quote_id = ".$quote_id." order by id desc limit 1";
        $shipping_data = fetchOne($mysqli,$shipping_data_srg);;
        $shipping_data_array = json_decode($shipping_data,true);
        $pickup_price = $shipping_data_array["pickup-packaging"];
       
       
       
       
        
        
        if (strlen($pickup_price) > 0)
        {
            $shipping_amount = (float)$pickup_price;
        }
        
        
        //pickup_pickup
        //Ttrepro Afhaalpunt -De Meern
        if ($pickup_price == 0)
        {
            $update_srg = "update sales_order set shipping_method = 'pickup_pickup',shipping_description = 'Ttrepro Afhaalpunt -De Meern' where entity_id = ".$order_id;
        }
        else
        {
             $update_srg = "update sales_order set shipping_method = 'pickup_pickup',shipping_description = 'TT Repro De Meern Afhaalpunt' where entity_id = ".$order_id;
        }
        
        
        
        
        
        
        $mysqli->query($update_srg);
    }
    
    if ($shipping_method == "customshipping")
    {
        //customshipping_customshipping
        //Transmission - Standaard - Transmission - Standaard
        
        $update_srg = "update sales_order set shipping_method = 'customshipping_customshipping',shipping_description = 'Transmission - Standaard' where entity_id = ".$order_id;
        $mysqli->query($update_srg);
        
    }
    
    if ($shipping_method == "onbezorg")
    {
        //onbezorg_onbezorg
        //TTr Bezorgd  - Standaard
        
        $update_srg = "update sales_order set shipping_method = 'onbezorg_onbezorg',shipping_description = 'TTr Bezorg - Standaard' where entity_id = ".$order_id;
        $mysqli->query($update_srg);
    }
    

    $subtotal_srg = "select sum(row_total) from sales_order_item where order_id = ".$order_id;
    $subtotal = fetchOne($mysqli,$subtotal_srg);
    
    $update_srg = "update sales_order set  subtotal = '".$subtotal."',base_subtotal = '".$subtotal."' where entity_id = ".$order_id;
    $mysqli->query($update_srg);
    
    $update_srg = "update sales_order set  shipping_amount  = '".$shipping_amount."',base_shipping_amount = '".$shipping_amount."',softwarepms = '0',base_softwarepms = '0' where entity_id = ".$order_id;
    $mysqli->query($update_srg);
  
  
    $order_tax = 0;
    $grand_total = $subtotal + $shipping_amount;
    if ($billing_country_id == "NL")
    {
        $tax = 0.21 * ($subtotal + $shipping_amount);
        $grand_total = 1.21 * ($subtotal + $shipping_amount);
    }
    $grand_total = round($grand_total,2);
    $tax = round($tax,2);
    
    $update_srg = "update sales_order set  grand_total = '".$grand_total."',base_grand_total = '".$grand_total."',tax_amount = '".$tax."',base_tax_amount = '".$tax."' where entity_id = ".$order_id;
    $mysqli->query($update_srg);
  
  
    $update_srg = "update sales_order_grid set production_day = '".$day."',shipping_and_handling = '".$shipping_amount."',subtotal = '".$subtotal."',base_grand_total = '".$grand_total."',grand_total = '".$grand_total."' where entity_id = ".$order_id; 
    
    $mysqli->query($update_srg);
    
    
    $sh_day = fetchOne($mysqli,"select sh_day from quote where entity_id = ".$quote_id);
    $sh_month = fetchOne($mysqli,"select sh_month from quote where entity_id = ".$quote_id);
    $sh_year = fetchOne($mysqli,"select sh_year from quote where entity_id = ".$quote_id);
    
    $sh_date = $sh_year."-".$sh_month."-".$sh_day;
    
    
    
    $update_srg = "UPDATE sales_order_grid  SET delivery_time = '".$sh_date."' WHERE entity_id = ".$order_id;
    $mysqli->query($update_srg);
    
  $payment_prices_srg = "select * from payment_prices where cart_id = ".$quote_id;
  echo $payment_prices_srg.PHP_EOL;
  $payment_prices = fetchAll($mysqli,$payment_prices_srg);
  
  if ($payment_prices > 0)
  {
      $payment_prices  = $payment_prices[0];
      $shipping_amount = $payment_prices["shipping_price"];
      $__grand_total     = $payment_prices["grand_total"]; 
      $subtotal        = $payment_prices["total_prices_excl_tax"];
  }
   
   $__grand_total = round($__grand_total,2);
   echo "grand_total : ".$grand_total.PHP_EOL;
   echo "__grand_total : ".$__grand_total.PHP_EOL;
   if ($grand_total == $__grand_total)
   {
       echo "basarili";
   }
   else
   {
       echo "hata olabilir";
   }
  

$increment_id2 = $increment_id;
$quote_id_srg = "select quote_id from sales_order where increment_id = ".$increment_id2;
$quote_id = fetchOne($mysqli,$quote_id_srg);

 $quote_item_ids = fetchCol_s($mysqli,"select item_id from quote_item where quote_id = ?",$quote_id,"item_id");

foreach ($quote_item_ids as $quote_item_id)
{
    $file_srg = "SELECT * FROM infogratic_uploadfilelist WHERE quote_id = ?";
    $res = fetchAll_s($mysqli,$file_srg,$quote_item_id);
    

    
    echo count($res).PHP_EOL;
    if (count($res) > 0)
    {
        foreach ($res as $res1)
        {
            $id         = $res1["id"];
            $file_link  = $res1["file_link"];
            
            echo "id : ".$id.PHP_EOL;
            
            if (strlen($file_link) > 4)
            {
                $update_srg = "update infogratic_uploadfilelist set order_id2 = ?, status = 1,waitingforfile = 1 where id = ?";
                echo $update_srg.PHP_EOL;
                insert_query_ss($mysqli,$update_srg,$increment_id2,$id);
                
            }
            else
            {
                $update_srg = "update infogratic_uploadfilelist set order_id2 = ?, status = 1,checkforfile = 1 where id = ?";
                echo $update_srg.PHP_EOL;
                insert_query_ss($mysqli,$update_srg,$increment_id2,$id);
            }
            
        }
        
        
        
        
    }
    else
    {
        $qty_srg = "SELECT qty_ordered FROM sales_order_item WHERE quote_item_id = ".$quote_item_id;
        $qty = (int)fetchOne($mysqli,$qty_srg);
        
        $insert_srg = "insert into infogratic_uploadfilelist (quote_id,order_id2,status,checkforfile,file_qty) values ('".$quote_item_id."','".$increment_id2."',1,1,".$qty.")";
        echo $insert_srg.PHP_EOL;
        $mysqli->query($insert_srg);
    }
    
}



//set file_name 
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
            echo $new_file_name.PHP_EOL;
            
            $update_srg = "update infogratic_uploadfilelist set fname = '".$new_file_name."' where id = ".$_id;
            echo $update_srg.PHP_EOL;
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
                echo $update_srg.PHP_EOL;
                $mysqli->query($update_srg);
            }
            
        }
        
    }
}
$srg1 = "update sales_order_grid set um_order_reference = ref_no where ref_no is not null and um_order_reference is  null;";
$mysqli->query($srg1);

$srg2 = "update sales_order_grid set ref_no = um_order_reference where ref_no is  null and um_order_reference is not  null;";
$mysqli->query($srg2);
 
//billing address teki house_number ve toevoeging leri set ediyoruz  
$billing_address_id = fetchOne($mysqli,"SELECT entity_id FROM sales_order_address WHERE parent_id = ".$order_id." AND address_type = 'billing'");
$billing_customer_id = fetchOne($mysqli,"SELECT customer_address_id FROM sales_order_address WHERE parent_id = ".$order_id." AND address_type = 'billing'");

$billing_house_number = fetchOne($mysqli,"SELECT house_number FROM customer_address_entity WHERE entity_id = ".$billing_customer_id);
$billing_toevoeging = fetchOne($mysqli,"SELECT toevoeging FROM customer_address_entity WHERE entity_id = ".$billing_customer_id);

$update_srg = "update sales_order_address set house_number = '".$billing_house_number."',toevoeging = '".$billing_toevoeging."' where entity_id = ".$billing_address_id;
$mysqli->query($update_srg);







function temizle($str)
{
    if (is_null($str))
    {
        $str = "";
    }
    return $str;
}


function revise($mysqli,$cart_id)
{
    $__srg = "update quote_item set price_1 = price_0 where quote_id = ".$cart_id." and price_0 > 0 and price_1 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_2 = price_1 where quote_id = ".$cart_id." and price_1 > 0 and price_2 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_3 = price_2 where quote_id = ".$cart_id." and price_2 > 0 and price_3 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_4 = price_3 where quote_id = ".$cart_id." and price_3 > 0 and price_4 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_5 = price_4 where quote_id = ".$cart_id." and price_4 > 0 and price_5 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_6 = price_5 where quote_id = ".$cart_id." and price_5 > 0 and price_6 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_7 = price_6 where quote_id = ".$cart_id." and price_6 > 0 and price_7 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_8 = price_7 where quote_id = ".$cart_id." and price_7 > 0 and price_8 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_9 = price_8 where quote_id = ".$cart_id." and price_8 > 0 and price_9 = 0";
    $mysqli->query($__srg);
    
    $__srg = "update quote_item set price_10 = price_9 where quote_id = ".$cart_id." and price_9 > 0 and price_10 = 0";
    $mysqli->query($__srg);
}
?>