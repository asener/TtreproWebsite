<?php


include ("connection.php");
include ("fetch.php");






try 
{
    $_order_id = $_POST["oid"];
    //$_order_id = 660;
    
    
    $srg = "select product_id,quote_item_id,name,sku,round(qty_ordered,0) as qty,
    (select value from quote_item_option where item_id = t1.quote_item_id and code = 'custom_option') as product_option from sales_order_item as t1 
        where t1.order_id = ?";
        
    $result =   fetchAll_s($mysqli,$srg,$_order_id);
    if (count($result) > 0)
    {
       $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://'.$_SERVER['SERVER_NAME'].'/rest/V1/integration/admin/token',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array('username' => 'alisener2','password' => 'qgHXiOH43xky0Yh6rGMhnYQy1'),
          CURLOPT_HTTPHEADER => array(''),
        ));
        
        $token = curl_exec($curl);
        $token = str_ireplace('"', '', $token);
        curl_close($curl);
        
    
    
      $_customer_id_srg = "select customer_id from sales_order where entity_id = ?";
      $_customer_id = fetchOne_s($mysqli,$_customer_id_srg,$_order_id,"customer_id");
      
     
      
      echo $_customer_id;
      
      $quote_id_srg = "SELECT entity_id FROM quote WHERE customer_id = ? AND is_active = 1 ORDER BY updated_at DESC LIMIT 1";
      $quote_id = fetchOne_s($mysqli,$quote_id_srg,$_customer_id,"entity_id");
          
      if (strlen($quote_id) == 0)
      {
        $big_quote_id_srg = "SELECT entity_id FROM quote WHERE customer_id = ?  ORDER BY updated_at DESC LIMIT 1";
        $big_quote_id = fetchOne_s($mysqli,$big_quote_id_srg,$_customer_id,"entity_id");
        
        
        
        $update_srg = "update quote set is_active =  1 where entity_id = ?";
        insert_query_s($mysqli,$update_srg,$big_quote_id);
        
        $delete_srg = "delete from quote_item where quote_id = ?";
        insert_query_s($mysqli,$delete_srg,$big_quote_id);
        
        
        $quote_id = $big_quote_id;
      }    
          
         
          
          
      foreach ($result as $res)
      {
          $_product_id     = $res["product_id"];
          $_quote_item_id  = $res["quote_item_id"];
          $_qty            = $res["qty"];
          $_sku            = $res["sku"];
          $_product_option = $res["product_option"];
          $option_array      = [];
          
          if (strlen($_product_option) > 0)
          {
            $array = unserialize($_product_option);
            if (array_key_exists("options", $array))
            {
              $option_array["options"] = $array["options"];
            }
          }
          
          

          $quote_json = '{"cartItem":{"sku":"'.$_sku.'","qty":'.$_qty.',"quote_id":'.$quote_id.'}}';
              
             
                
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
                $option_array["q_id"]      = $response_array["item_id"];
                $option_array["processed"] = "processed1";
                $option_array["customer"]  = $_customer_id;
                
                $option_serial = serialize($option_array);
                
                $item_option_count_srg = "select count(option_id) as cnt from quote_item_option where item_id = ? and code = 'custom_option'";
                $item_option_count = (int)fetchOne_s($mysqli,$item_option_count_srg,$response_array["item_id"],"cnt");
                
                if ($item_option_count == 0)
                {
                  $insert_srg = "insert into quote_item_option (item_id,product_id,code,value) values (?,?,?,?)";
                  insert_query_ssss($mysqli,$insert_srg,$response_array["item_id"],$_product_id,'custom_option',$option_serial);
                }
                else
                {
                  $update_srg = "update quote_item_option set value = ? where item_id = ? and code = 'custom_option'";
                  insert_query_ss($mysqli,$update_srg,$option_serial,$response_array["item_id"]);
                }
                
                
            }
          }
          
      }    
    }
    
    
}
catch(Exception $e)
{
    $arr = [];
    $arr["status"] = "fail";
    $arr["msg"] = $e->getMessage();
    echo json_encode($arr);

}

?>