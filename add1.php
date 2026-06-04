<?php

file_put_contents("pt.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);

use Magento\Framework\App\Bootstrap;
require __DIR__ . '/app/bootstrap.php';
$bootstrap = Bootstrap::create(BP, $_SERVER);
$obj = $bootstrap->getObjectManager();

$state = $obj->get(\Magento\Framework\App\State::class);
$state->setAreaCode('frontend');

try {
    // Gerekli bağımlılıkları al
    $cart = $obj->get(\Magento\Checkout\Model\Cart::class);
    $productRepository = $obj->get(\Magento\Catalog\Api\ProductRepositoryInterface::class);
    $customerRepository = $obj->get(\Magento\Customer\Api\CustomerRepositoryInterface::class);
    $customerSession = $obj->get(\Magento\Customer\Model\Session::class);
    $customerFactory = $obj->get(\Magento\Customer\Model\CustomerFactory::class);
    $storeManager = $obj->get(\Magento\Store\Model\StoreManagerInterface::class);
    $quoteFactory = $obj->get(\Magento\Quote\Model\QuoteFactory::class);
    $quoteManagement = $obj->get(\Magento\Quote\Model\QuoteManagement::class);
    $checkoutSession = $obj->get(\Magento\Checkout\Model\Session::class);


    $qu = $_POST["qu"];
    //$qu = 63628; 
    
    $resource = $obj->get(\Magento\Framework\App\ResourceConnection::class);
    $connection = $resource->getConnection();
    $tableName = $resource->getTableName('quote'); // Magento'nun tablo ön ekine duyarlı
    
    $sql = "SELECT customer_id FROM $tableName WHERE entity_id = :quote_id";
    $binds = ['quote_id' => $qu];
    $customerId = $connection->fetchOne($sql, $binds);
    
    
    // Müşteri bilgisini yükle
    $customer = $customerRepository->getById($customerId);
    
    // Mağaza ID'sini al
    $storeId = $storeManager->getStore()->getId();

    // Müşteriye ait sepeti al veya oluştur
    $quote = $quoteFactory->create()->loadByCustomer($customerId);

    if (!$quote->getId()) {
        $quote->setStoreId($storeId);
        $quote->assignCustomer($customer);
    }
    
    $link = "https://ttrepro.nl/code/productionprocess/getdat.php";
    $p = $_POST["p"];
    
   // $p = 1;
    
    $post_data = "m=getacsname&id=".$p;;
    
    file_put_contents("aa.txt",$post_data.PHP_EOL,FILE_APPEND);
    
    
    $res = post_data($link,$post_data);
    
     file_put_contents("aa.txt",$res.PHP_EOL,FILE_APPEND);
     
     
    $res_array = json_decode($res,true);
    $sku = $res_array["sku"];
 
    
    $acs_count_in_cart_srg = "select count(item_id) as count from quote_item where quote_id = :quoteId and sku = :sku";
    $binds = ['quoteId' => $qu,"sku" => $sku];
    
    $acs_count_in_cart = (int)$connection->fetchOne($acs_count_in_cart_srg,$binds);
    
    file_put_contents("aa.txt","cart adet :".$acs_count_in_cart.PHP_EOL,FILE_APPEND);
    
    if ($acs_count_in_cart == 0)
    {
        
         
         // Sepete eklenecek ürünün SKU'su veya ID'si
        $acs_product_id_srg = "select entity_id from catalog_product_entity where sku = :sku";
        $binds = ['sku' => $sku];
        $productId = $connection->fetchOne($acs_product_id_srg,$binds);
        
     
        
       $qty = $_POST["q"]; // Adet
        //$qty = 1;
    
        file_put_contents("aa.txt","pid:".$productId."__qty:".$qty."___sku:".$sku.PHP_EOL,FILE_APPEND);
        // Ürünü yükle
        $product = $productRepository->getById($productId);
    
        // Ürünü sepete ekle
        $quote->addProduct($product, intval($qty));
    
        // Sepeti kaydet
        $quote->setTotalsCollectedFlag(false); // Toplamları yeniden hesaplatmak için
        $quote->collectTotals();
        $quote->save();
        
        $checkoutSession->setQuoteId($quote->getId()); // Yeni sepete bağla
        $cart->setQuote($quote);
        $cart->save();
    }
    else
    {
        $item_id_srg = "select item_id from quote_item where quote_id = :quote_id and sku = :sku";
        $binds = ["quote_id" => $qu,"sku" => $sku];
        $item_id = $connection->fetchOne($item_id_srg,$binds);
        
        file_put_contents("aa.txt","item_id :".$item_id.PHP_EOL,FILE_APPEND);
        
        
        $cur_qty_srg = "select qty from quote_item where item_id = :item_id";
        $binds = ["item_id" => $item_id];
        $cur_qty = $connection->fetchOne($cur_qty_srg,$binds);
        
        $new_qty = $cur_qty + (int)$_POST["q"];
       
        
 
        
        $update_srg = "update quote_item set qty = '".$new_qty."', price_10 = 0, price_9 = 0, price_8 = 0,price_7 = 0, price_6 = 0, price_5 = 0, price_4 = 0, price_3 = 0, price_2 = 0, price_1 = 0, price_0 = 0 where item_id = ".$item_id;
         file_put_contents("aa.txt",$update_srg.PHP_EOL,FILE_APPEND);
        $connection->query($update_srg);
    
        
    }
                      
                        
 
    
    
   


    
    
} catch (\Exception $e) {
    echo "Hata: " . $e->getMessage();
}

function post_data($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);

    return $server_output;
}

?>