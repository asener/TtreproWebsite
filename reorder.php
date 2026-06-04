<?php

use Magento\Framework\App\Bootstrap;

include ("code/productionprocess/connection.php");
include ("code/productionprocess/fetch.php");

require __DIR__ . '/app/bootstrap.php';
 
$params = $_SERVER;
 
$bootstrap = Bootstrap::create(BP, $params);
$objectManager = $bootstrap->getObjectManager();
 
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');



try 
{
    $_order_id = $_POST["oid"];
    //$_order_id = 13579;
    
   
    $srg = " select product_id,quote_item_id,name,sku,round(qty_ordered,0) as qty,product_options2 as product_option  from sales_order_item 
              where order_id = ?";     
        
        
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
        
        
        echo $token;
        
        //exit;
        echo "<br>";
        
    
      $_customer_id_srg = "select customer_id from sales_order where entity_id = ?";
      $_customer_id = fetchOne_s($mysqli,$_customer_id_srg,$_order_id,"customer_id");
      
      
      echo $_customer_id."<br>";
      
      $quote_id_srg = "SELECT entity_id FROM quote WHERE customer_id = ? AND is_active = 1 ORDER BY updated_at DESC LIMIT 1";
      $quote_id = fetchOne_s($mysqli,$quote_id_srg,$_customer_id,"entity_id");
        echo $quote_id."<br>";  
        if (strlen($quote_id) == 0)
        {
       
             $cart=$objectManager->get('Magento\Checkout\Model\Cart');
             $cartRepositoryInterface = $objectManager->get('Magento\Quote\Api\CartRepositoryInterface');
             $cartManagementInterface = $objectManager->get('Magento\Quote\Api\CartManagementInterface');
             
             $quote_id = $cartManagementInterface->createEmptyCart();
             $cart = $cartRepositoryInterface->get($quote_id);
             
             $storeManager=$objectManager->get('Magento\Store\Model\StoreManagerInterface');
             $store=$storeManager->getStore();
             
             $websiteId =$storeManager->getStore()->getWebsiteId();
             
             $cart->setStore($store);

              // if you have already had the buyer id, you can load customer directly
              $customerRepository=$objectManager->get('Magento\Customer\Api\CustomerRepositoryInterface');
              
              $customer= $customerRepository->getById($_customer_id);
              $cart->setCurrency();
              $cart->assignCustomer($customer); 
              
              
              $update_srg = "update quote set customer_id = ? where entity_id = ?";
              insert_query_ss($mysqli,$update_srg,$_customer_id,$quote_id);


        }
        
                echo $quote_id."<br>";  
          
          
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
           echo $quote_json;
          echo "<br>";
           
             
                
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
          
          echo $response;
          
          
         
          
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