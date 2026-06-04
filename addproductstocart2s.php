<?php
include ("code/productionprocess/connection.php");
include ("code/productionprocess/fetch.php");
use Magento\Framework\App\Bootstrap;

require __DIR__ . '/app/bootstrap.php';
 
$params = $_SERVER;
 
$bootstrap = Bootstrap::create(BP, $params);
$obj = $bootstrap->getObjectManager();
 
$state = $obj->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

try 
{
    $cart = $obj->get(\Magento\Checkout\Model\Cart::class);
    $productRepository = $obj->get(\Magento\Catalog\Api\ProductRepositoryInterface::class);
    $customerRepository = $obj->get(\Magento\Customer\Api\CustomerRepositoryInterface::class);
    $customerSession = $obj->get(\Magento\Customer\Model\Session::class);
    $customerFactory = $obj->get(\Magento\Customer\Model\CustomerFactory::class);
    $storeManager = $obj->get(\Magento\Store\Model\StoreManagerInterface::class);
    $quoteFactory = $obj->get(\Magento\Quote\Model\QuoteFactory::class);
    $quoteManagement = $obj->get(\Magento\Quote\Model\QuoteManagement::class);
    $checkoutSession = $obj->get(\Magento\Checkout\Model\Session::class);
    
    
    $resource = $obj->get(\Magento\Framework\App\ResourceConnection::class);
    $connection = $resource->getConnection();
    
    
    
    
 
    
    //$_id = $_POST["id"];
    $_id = 84;
    $customerId = fetchOne($mysqli,"SELECT customer_id FROM productionprocess_mywinkelwagens WHERE id = ".$_id );
    $customer = $customerRepository->getById($customerId);
    $storeId = $storeManager->getStore()->getId();
    $quote = $quoteFactory->create()->loadByCustomer($customerId);

    if (!$quote->getId()) {
        $quote->setStoreId($storeId);
        $quote->assignCustomer($customer);
    }
    


    $cartRepositoryInterface = $obj->get('Magento\Quote\Api\CartRepositoryInterface');
    $cartManagementInterface = $obj->get('Magento\Quote\Api\CartManagementInterface');
    $quote_id = $cartManagementInterface->createEmptyCart();
    $cart = $cartRepositoryInterface->get($quote_id);
   
    $storeManager=$obj->get('Magento\Store\Model\StoreManagerInterface');
  

    $store=$storeManager->getStore();
                 
    $cart->setStore($store);
    
                  // if you have already had the buyer id, you can load customer directly
    $customerRepository=$obj->get('Magento\Customer\Api\CustomerRepositoryInterface');
    $cart->setCurrency();
    $cart->assignCustomer($customer); 
    
    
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
        
        if (strlen($qty) == 0)
        {
            $qty = 1;
        }
        
        $product = $productRepository->getById($product_id);
    
        try {
            $result = $quote->addProduct($product, intval($qty));
            
            if ($result instanceof \Magento\Quote\Model\Quote\Item) {
                echo "Ürün başarıyla eklendi. Item ID: " . $result->getId();
            } elseif (is_string($result)) {
                echo "Hata: " . $result; // Hata mesajı dönebilir
            } else {
                echo "Bilinmeyen bir hata oluştu";
            }
            
            // Sepeti kaydet
            $quote->setTotalsCollectedFlag(false);
            $quote->collectTotals();
            $quote->save();
            
        } catch (\Exception $e) {
            echo "Hata: " . $e->getMessage();
        }
        
        exit;

        
        
        // Ürünü sepete ekle
        $quote->addProduct($product, intval($qty));
    
        // Sepeti kaydet
        $quote->setTotalsCollectedFlag(false); // Toplamları yeniden hesaplatmak için
        $quote->collectTotals();
        $snc = $quote->save();
        var_dump($snc);
        exit;
        
        //$checkoutSession->setQuoteId($quote_id); // Yeni sepete bağla
        //$cart->setQuote($quote);
        //$snc = $cart->save();

            
        $item_id_srg = "select item_id from quote_item where quote_id = ".$quote_id." order by created_at desc limit 1";

        
        $item_id = $connection->fetchOne($item_id_srg);
        echo $item_id;
        exit;
    
       
       
        $options_srg = "select atr,atr_def,atr_val from productionprocess_mywinkelwagens_quote 
                              where quote_id = ".$_id." and quote_item_id = ".$quote_item;
                              
        $options = fetchAll($mysqli,$options_srg);
              
        $option_array = [];
        $option_array["q_id"]    = $item_id;
        $option_array["options"] = $options;
        $option_array["processed"] = "processed2";
        $option_array["customer"]  = $customerId;
        
        
        
        
        $item_option_count_srg = "select count(option_id) as cnt from quote_item_option where item_id = ? and code = 'custom_option'";
        $item_option_count = (int)fetchOne_s($mysqli,$item_option_count_srg,$item_id,"cnt");
              
        $option_serial = serialize($option_array);
        
        echo $option_serial.PHP_EOL;
        echo $item_id;
        exit;
        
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
        echo $delete_srg.PHP_EOL;
        exit;
        $mysqli->query($delete_srg);
              
        $insert_srg = "INSERT INTO infogratic_uploadfilelist (quote_id,file_link,thumbnail_file_link,uzanti1,file_qty,type_qty,fname,file_size,pms_textarea,pms_case)
              SELECT '".$item_id."' AS quote_id,file_link,thumbnail_file_link,uzanti1,file_qty,type_qty,fname,file_size,pms_textarea,pms_case  FROM productionprocess_mywinkelwagens_filelist 
              WHERE quote_id = ".$quote_item;
         $mysqli->query($insert_srg);
    

      
         
     
        
    
    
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