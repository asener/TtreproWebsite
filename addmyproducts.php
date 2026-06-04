<?php
include ("code/productionprocess/connection.php");
include ("code/productionprocess/fetch.php");
use Magento\Framework\App\Bootstrap;

require __DIR__ . '/app/bootstrap.php';
 
$params = $_SERVER;
 
$bootstrap = Bootstrap::create(BP, $params);
$objectManager = $bootstrap->getObjectManager();
 
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');
try 
{
  $id         = $_POST["id"];
  $newqty     = $_POST["newqty"];
  $newwidth   = $_POST["newwidth"];
  $newheight  = $_POST["newheight"];
  
  /*$id = 2;
  $newqty = 15;
  $newwidth = "200";
  $newheight = "700";*/
  
  $newwidth = (float)$newwidth;
  $newheight = (float)$newheight;
  
  $myproducts_srg = "select * from alisener_myproductsspec where parent_id = ? and length(`atr_def`) > 0";
  $myproducts = fetchAll_s($mysqli,$myproducts_srg,$id);
  
  $myproducts_revised = [];
  if (count($myproducts) > 0)
  {
   
     foreach ($myproducts as $myproduct)
     {
       $__atr     = $myproduct["atr"];
       $__atr_def = $myproduct["atr_def"];
       $__atr_val = $myproduct["atr_val"];
       
       if ($newwidth > 0 && $__atr_def == "Breedte")
       {
         $__atr_val = $newwidth;
       }
        if ($newheight > 0 && $__atr_def == "Hoogte")
       {
         $__atr_val = $newheight;
       }    
       $new_arr = [];
       $new_arr["atr"]     = $__atr;
       $new_arr["atr_def"] = $__atr_def;
       $new_arr["atr_val"] = $__atr_val;
       $new_arr["type"] = "";
       
       $myproducts_revised[] = $new_arr;
       
     } 
    
    
      $product_id_srg = "select product_id from productionprocess_myproducts where id = ?";
      $product_id = fetchOne_s($mysqli,$product_id_srg,$id,"product_id");
      echo $product_id."<br>";
      
      $sku_srg = "select sku from catalog_product_entity where entity_id = ?";
      $sku = fetchOne_s($mysqli,$sku_srg,$product_id,"sku");
      echo $sku."<br>";
      
      $customer_id_srg = "select customer_id from productionprocess_myproducts where id = ?";
      $customer_id = fetchOne_s($mysqli,$customer_id_srg,$id,"customer_id");
      
      echo $customer_id."<br>";
    
      $quote_id_count_srg = "select entity_id from quote where customer_id = $customer_id and is_active = 1";
      $quote_id_count = (int)fetchAll($mysqli,$quote_id_count_srg);
      if ($quote_id_count > 1)
      {
        $quote_id_srg = "select entity_id from quote where customer_id = ? and is_active = 1 order by updated_at desc limit 1";
        $quote_id = fetchOne_s($mysqli,$quote_id_srg,$customer_id,"entity_id");
        
        $update_srg = "update quote set is_active = 0 where customer_id = ? and entity_id <> ?";
        insert_query_ss($mysqli,$update_srg,$customer_id,$quote_id);
      }
      
    
      
      $quote_id_srg = "select entity_id from quote where customer_id = ? and is_active = 1 order by updated_at desc limit 1";
      $quote_id = fetchOne_s($mysqli,$quote_id_srg,$customer_id,"entity_id");
      
    
      
       echo $quote_id."<br>";
      
      if (strlen($quote_id) == 0)
      {
        $quote_id_srg = "update quote set is_active = 0 where customer_id = ".$customer_id;
        $mysqli->query($quote_id_srg);
        
        $cart=$objectManager->get('Magento\Checkout\Model\Cart');
        $cartRepositoryInterface = $objectManager->get('Magento\Quote\Api\CartRepositoryInterface');
        $cartManagementInterface = $objectManager->get('Magento\Quote\Api\CartManagementInterface');
                 
        $quote_id = $cartManagementInterface->createEmptyCart();
        $cart = $cartRepositoryInterface->get($quote_id);
                 
        $storeManager=$objectManager->get('Magento\Store\Model\StoreManagerInterface');
        $store=$storeManager->getStore();
                 
        $websiteId =$storeManager->getStore()->getWebsiteId();
                 
        $cart->setStore($store);
        
        $customerRepository=$objectManager->get('Magento\Customer\Api\CustomerRepositoryInterface');
              
        $customer= $customerRepository->getById($customer_id);
        $cart->setCurrency();
        $cart->assignCustomer($customer); 
              
              
        $update_srg = "update quote set customer_id = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$customer_id,$quote_id);
      }
      
      $quote_json = '{"cartItem":{"sku":"'.$sku.'","qty":'.$newqty.',"quote_id":'.$quote_id.'}}';
      echo $quote_json."<br>";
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
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false
    
    
      ));
  
      $token = curl_exec($curl);
      $token = str_ireplace('"', '', $token);
      
      echo $token;
  
      curl_close($curl);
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
          CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false
        ));

        $response = curl_exec($curl);
        curl_close($curl);
      
        echo $response;
        if ($response)
        {
            $response_array = json_decode($response,true);
            if (array_key_exists("item_id",$response_array))
            { 
              $item_id = $response_array["item_id"];
              
              $option_array = [];
              $option_array["q_id"]    = $item_id;
              $option_array["options"] = $myproducts_revised;
              $option_array["processed"] = "processed2";
              $option_array["customer"]  = $customer_id;
              
              $item_option_count_srg = "select count(option_id) as cnt from quote_item_option where item_id = ? and code = 'custom_option'";
              $item_option_count = (int)fetchOne_s($mysqli,$item_option_count_srg,$item_id,"cnt");
              
              $option_serial = serialize($option_array);
              if ($item_option_count == 0)
                {
                  $insert_srg = "insert into quote_item_option (item_id,product_id,code,value) values (?,?,?,?)";
                  insert_query_ssss($mysqli,$insert_srg,$item_id,$product_id,'custom_option',$option_serial);
                }
                else
                {
                  
                  
                  
                  $update_srg = "update quote_item_option set value = ? where item_id = ? and code = 'custom_option'";
                  insert_query_ss($mysqli,$update_srg,$option_serial,$item_id);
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