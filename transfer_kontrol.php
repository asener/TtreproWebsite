<?php
session_start();

include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");

$mysqli2 = new mysqli("195.201.203.24","tcechcaawa","w62hPDz5sz","tcechcaawa");

$izinli_emails = ["info@vlagzo.nl"];

$izinli_emails = [3540,3740,3741,3883,4294,3632,3862,5057,5113];

try
{
   
    $_firstName = 'Snellermedia';
    $_lastName = 'B.V.';
    $_email = 'info@snellermedia.nl';
     
  $srg = "SELECT child_store_id FROM sales_order_grid 
WHERE  length(child_store_id) > 0";
   $result =  fetchCol($mysqli,$srg,"child_store_id");
   $result = "'".implode("','",$result)."'";
    
    
  
   $srg1    = "SELECT entity_id,increment_id,shipping_address_id,quote_id,customer_email,customer_id FROM sales_order where increment_id not in (".$result.") 
    and entity_id > 13592 AND status <> 'canceled' and mollie_transaction_id is not NULL and customer_email <> 'asener1980@gmail.com' order by entity_id asc limit 20";
    
    
    $srg1 = "SELECT entity_id,increment_id,shipping_address_id,quote_id,customer_email,customer_id FROM sales_order where increment_id not in (".$result.") 
    and entity_id > 13592 AND status <> 'canceled' and mollie_transaction_id is not NULL and customer_email <> 'asener1980@gmail.com' or increment_id in (select `increment_id` from sales_order_grid where child_store_id like '%bol.com%') order by entity_id asc limit 500";
  
  
  

   $result1 = fetchAll($mysqli2,$srg1);
  // var_dump($result1);


    
    if (count($result1) > 0)
    {
        foreach ($result1 as $res1)
        {
                $increment_id           = $res1["increment_id"];
                $entity_id              = $res1["entity_id"];
                $customer_email         = (int)$res1["customer_id"];
                
               
                
                $c_store_id_srg = "select child_store_id from sales_order_grid where entity_id = ".$entity_id;
                $c_store_id = fetchOne($mysqli2,$c_store_id_srg);
                
         
            
                $post_res = "";
                
                if (strpos($c_store_id,"bol.com") !== false)
                {
                    $post_res = "paid";
                }
                else
                {
                    $link       = "https://snellermedia.nl/code/payment/paymentcontrol2.php";
                    $post_data  = "inc=".$entity_id;
                    $pos_result = post_data($link,$post_data);
                   
                   
                    $post_result_array = json_decode($pos_result,true);
                    $post_res = $post_result_array["status"];
                    echo $post_res.PHP_EOL;
                   
                    if (in_array($customer_email,$izinli_emails))
                    {
                        $post_res = "paid";
                    }
                    echo $post_res.PHP_EOL;
                    
                    if ($increment_id == "2023006833")
                    {
                        $post_res = "paid";
                    }
                   
                    
                    $quote_id = $res1["quote_id"];
        
                    $card_day_srg = "select length(card_day) as cnt from quote_settings where quote_id = ?";
                    $card_day_length = (int)fetchOne_s($mysqli2,$card_day_srg,$quote_id,"cnt"); 
                }
            

    
                $production_day_srg = "select length(production_day) as cnt from sales_order_grid where entity_id = ?";
                $production_day  = (int)fetchOne_s($mysqli2,$production_day_srg,$entity_id,"cnt");
           
       
            
         
                if (strlen($production_day) == 0 || is_null($production_day))
                {
                    $hata_email = "asener1980@gmail.com";
                    $subject = "snellermedia order id :".$entity_id." eksikler var. Acil düzeltir misin. Siparişi aktaramıyorum";
                    $mailbody = $subject;
                    send_hata_email($hata_email,$subject,$mailbody);
                    send_hata_email("erhandemir2018@gmail.com",$subject,$mailbody);
                    
                    exit;
                }
             
         
            
          
         
                
                
              
                
                if ($post_res == "paid")
                {
                    $varmi_srg = "select entity_id from sales_order_grid where child_store_id = '".$increment_id."'";
                   
                    $varmi = fetchOne($mysqli,$varmi_srg);
                  
                    if (strlen($varmi) > 0)
                    {
                        echo $increment_id." yüklenmis".PHP_EOL;
                    }
                    else
                    {
                        echo $increment_id." yüklenecek".PHP_EOL;
                    }
                    
                    
                 sleep(1);   
            }    
        }  
      
    }
    
    $mysqli->close();
    $mysqli2->close();
    
 }
catch(Exception $e)
{
	//hata var ise burada yakalanır
	echo "mesaj -> ".$e->getMessage(); //hata çıktısı üretilir
}

function get_remote_item($mysqli2,$order_id,$knm)
{
    $srg = "select * from sales_order_item where order_id = ".$order_id." order by quote_item_id asc limit ".$knm.",1";
    $result = fetchAll($mysqli2,$srg);
    return $result[0];
}

function set_sequence_value($mysqli)
{
    $last_increment_id_srg = "SELECT increment_id  FROM sales_order where store_id = 19  ORDER BY entity_id DESC LIMIT 1";
    $last_increment_id  = fetchOne($mysqli,$last_increment_id_srg);
    
    $last_increment_id = "|".$last_increment_id;
    
    $last_increment_id = str_replace("|20","",$last_increment_id);
    
    $sequcence_increment_id_srg  =  "SELECT sequence_value FROM sequence_order_19 ORDER BY sequence_value DESC LIMIT 1";
    $sequcence_increment_id = fetchOne($mysqli,$sequcence_increment_id_srg);
    
    if ($sequcence_increment_id !== $last_increment_id)
    {
        $insert_srg = "insert into sequence_order_19 (sequence_value) values (".$last_increment_id.")";
        $mysqli->query($insert_srg);
    }
}






?>