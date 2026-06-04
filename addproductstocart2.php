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
    $domain = "ttrepro.nl";
    //$domain = $_SERVER["SERVER_NAME"];
    
    //$_id = $_POST["id"];
    $_id = 84;
    $customer_id = fetchOne($mysqli,"SELECT customer_id FROM productionprocess_mywinkelwagens WHERE id = ".$_id );
    
    echo $customer_id.PHP_EOL;
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://'.$domain.'/rest/V1/integration/admin/token',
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

    curl_close($curl);

    echo $token.PHP_EOL;



    $quote_id_srg = "select entity_id from  quote where  is_active = 1  and customer_id = ".$customer_id;
    $quote_id = fetchOne($mysqli,$quote_id_srg);
    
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
                  
        $customer= $customerRepository->getById($customer_id);
        $cart->setCurrency();
        $cart->assignCustomer($customer); 
                  
                  
        $update_srg = "update quote set customer_id = ? where entity_id = ?";
        insert_query_ss($mysqli,$update_srg,$customer_id,$quote_id);
    }
    
    
    
    
     echo $quote_id.PHP_EOL;
     exit;
     
     
    $quote_items = fetchCol($mysqli,"SELECT DISTINCT(quote_item_id) as dist FROM productionprocess_mywinkelwagens_quote 
    WHERE quote_id = ".$_id,"dist");
    
    
 
 
    
    
    foreach ($quote_items as $quote_item)
    {
        $product_id = fetchOne($mysqli,"SELECT atr_val  FROM productionprocess_mywinkelwagens_quote 
                                            WHERE quote_id = ".$_id." AND quote_item_id = ".$quote_item." AND atr_def = 'product_id'");
        
        echo "SELECT atr_val  FROM productionprocess_mywinkelwagens_quote 
                                            WHERE quote_id = ".$_id." AND quote_item_id = ".$quote_item." AND atr_def = 'product_id'";
        echo $product_id.PHP_EOL;
        
       
        
        $product_name = fetchOne($mysqli,"SELECT value FROM catalog_product_entity_varchar 
                                                WHERE entity_id = ".$product_id." AND attribute_id = 70 LIMIT 1");
        
        echo $product_name.PHP_EOL;
        $qty        = fetchOne($mysqli,"SELECT atr_val  FROM productionprocess_mywinkelwagens_quote 
                                        WHERE quote_id = ".$_id." AND quote_item_id = ".$quote_item." AND atr_def = 'Qty'");
    
        echo $qty.PHP_EOL;
        $sku = fetchOne($mysqli,"SELECT sku FROM catalog_product_entity
                                                WHERE entity_id = ".$product_id);
        
        $quote_json = '{"cartItem":{"sku":"'.$sku.'","qty":'.$qty.',"quote_id":'.$quote_id.'}}';
        
        echo $quote_json;
      
        
        $link =  'https://'.$domain.'/rest/V1/carts/mine/items';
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
        
        exit;
        if ($response)
        {
            $response_array = json_decode($response,true);
            if (array_key_exists("item_id",$response_array))
            { 
              $item_id = $response_array["item_id"];
      
              $update_srg = "update quote_item set product_id = ".$product_id.",sku = '".$product_name."',name = '".$product_name."'  where item_id = ".$item_id;
              $mysqli->query($update_srg);
              
              
              $options_srg = "select atr,atr_def,atr_val from productionprocess_mywinkelwagens_quote 
                              where quote_id = ".$_id." and quote_item_id = ".$quote_item;
                              
              $options = fetchAll($mysqli,$options_srg);
              
              $option_array = [];
              $option_array["q_id"]    = $item_id;
              $option_array["options"] = $options;
              $option_array["processed"] = "processed2";
              $option_array["customer"]  = $customer_id;
             
              $item_option_count_srg = "select count(option_id) as cnt from quote_item_option where item_id = ? and code = 'custom_option'";
              $item_option_count = (int)fetchOne_s($mysqli,$item_option_count_srg,$response_array["item_id"],"cnt");
              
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
                
              $delete_srg = "delete from infogratic_uploadfilelist where quote_id = ".$item_id;
              $mysqli->query($delete_srg);
              
              $insert_srg = "INSERT INTO infogratic_uploadfilelist (quote_id,file_link,thumbnail_file_link,uzanti1,file_qty,type_qty,fname,file_size,pms_textarea,pms_case)
              SELECT '".$item_id."' AS quote_id,file_link,thumbnail_file_link,uzanti1,file_qty,type_qty,fname,file_size,pms_textarea,pms_case  FROM productionprocess_mywinkelwagens_filelist 
              WHERE quote_id = ".$quote_item;
              
             
              
              $mysqli->query($insert_srg);
            }
        }
        
    
    
    }
    

$link = "https://".$domain."/code/productionprocess/getdat.php";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,$link);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS,"m=calculatecart2&cart_id=".$quote_id."&site=ttrepro");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$server_output = curl_exec($ch);
curl_close ($ch);

    
    
    
    
    
    $arr = [];
    $arr["status"] = "ok";
    echo json_encode($arr);
}
catch(Exception $e)
{
    $arr = [];
    $arr["status"] = "fail";
    $arr["msg"] = $e->getMessage();
    echo json_encode($arr);

}

?>