<?php
$op =  new mysqli("195.201.203.24","op","2jdxh85k67DNafmF","op");

include("connection.php");
include("fetch.php");

//87239




add_acs_to_cart($mysqli,63628);
function add_acs_to_cart($mysqli,$cart_id)
{
    $items_srg = "select item_id from quote_item where quote_id = ".$cart_id;
    $items = fetchCol($mysqli,$items_srg,"item_id");
    
 
    
    $forbidden_array = ["product","pname","amount","qty","day","leverdatum","item"];

    if (count($items) > 0)
    {
        foreach ($items as $item)
        {
            
            $product_id_srg = "select product_id from quote_item where item_id = ?";
            $product_id = fetchOne_s($mysqli,$product_id_srg,$item,"product_id");
            
            $producttype = get_producttype($mysqli,$product_id);
            
            $option_str = fetchOne($mysqli,"select value from quote_item_option where item_id = ".$item." and code = 'info_buyRequest' and value like '%revizegerekli%'");
            
            
         
            
            if (strlen($option_str) > 0)
            {
                $option_array = json_decode($option_str,true);
                
                foreach ($option_array as $key => $value)
                {
                
                    if (!in_array($key, $forbidden_array))
                    {
                        if (strpos($key,")") == true)
                        {
                            $key = str_replace(")","",$key);
                            
                            
                            
                            
                            $acs_id     = $key;
                            $acs_count  = $value;
                            
                            $sku = "";
                            
                            
                           
                            
                            if ($producttype == "Roll up banners")
                            {
                                $sku = "spotlight-roll-up";
                            }
                            else
                            {
                                $link = "https://ttrepro.nl/code/productionprocess/getdat.php";
                                $post_data = "m=getacsname&id=".$acs_id;
                                $res = post_data($link,$post_data);
                                
                                $res_array = json_decode($res,true);
                                $sku = $res_array["sku"];
                                
                                
                            }
                            
                            $acs_count_in_cart_srg = "select count(item_id) as count from quote_item where quote_id = '".$cart_id."' and sku = '".$sku."'";
                        
                     
                        
                            $acs_count_in_cart = (int)fetchOne($mysqli,$acs_count_in_cart_srg);
                            
                            if ($acs_count_in_cart == 0)
                            {
                                if ($acs_count > 0)
                                {
                                    echo "to be added".PHP_EOL;
                                    echo $sku."____".$acs_count.PHP_EOL;
                                    add_accessory_to_cart($mysqli,$cart_id,$sku,$acs_count);
                                    echo "added";
                                }
                                
                            }
                            else
                            {
                                $update_srg = "update quote_item set qty = qty + ".$acs_count." 
                                where quote_id = ".$cart_id." and sku = '".$sku."'";
                                $mysqli->query($update_srg);
                            }
                        
                        }
                    }
                }
            }
            
        }
    }    
        
}  


function add_accessory_to_cart($mysqli,$cart_id,$sku,$acs_count)
{
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://ttrepro.nl/rest/V1/integration/admin/token',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      	  CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_SSL_VERIFYPEER =>  false,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => array('username' => 'alisener','password' => '2BooprVUq1tE1ol21K'),
      CURLOPT_HTTPHEADER => array(''),
    ));
    
    $token = curl_exec($curl);
    $token = str_ireplace('"', '', $token);
    curl_close($curl);
    
    echo $token;
    
    
    $quote_json = '{
                    "cartItem":{"sku":"'.$sku.'","qty":'.$acs_count.',"quote_id":'.$cart_id.'}
                    
                   }';
                
        


    $link =  'https://ttrepro.nl/rest/V1/carts/mine/items';
    
    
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
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    if ($response)
    {
        $response_array = json_decode($response,true);
        if (array_key_exists("item_id",$response_array))
        {
            $item_id = $response_array["item_id"];
            $product_id = fetchOne($mysqli,"select product_id  from quote_item where item_id = ".$item_id);
            $__qty = fetchOne($mysqli,"select qty  from quote_item where item_id = ".$item_id);
            
            $pr_type = get_producttype($mysqli,$product_id);
            
            
            
            $__maxday_srg = "select max(day) as maxday from material_price where usable = 1 and 
            parent_id = (select id from material_calculate where product = '".$pr_type."')";
            
  
            
            $__maxday =  fetchOne($mysqli,$__maxday_srg);
            
            $update_srg = "update quote_item set pt = ?,day = ? where item_id = ?";
            insert_query_sss($mysqli,$update_srg,$pr_type,$__maxday,$item_id);
  
           
            
            
            
        }
    }
 }  

function get_producttype($mysqli,$productId)
{
   
   
   $producttype =  fetchOne($mysqli,"SELECT (SELECT value FROM eav_attribute_option_value WHERE option_id = t1.value ) FROM catalog_product_entity_int AS t1 
    WHERE t1.entity_id = ".$productId." AND t1.attribute_id = (SELECT attribute_id FROM eav_attribute WHERE attribute_code = 'producttype')");
    
    return $producttype;
}


?>