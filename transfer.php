<?php
session_start();

include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");

//$update_srg = "alter table sequence_order_19  AUTO_INCREMENT = (select increment_id from sales_order order by increment_id desc limit 1)";

//$mysqli->query($update_srg);

//set_sequence_value($mysqli);


//$update_srg = "update quote_item SET store_id = 19 WHERE store_id = 1";
//$mysqli->query($update_srg);



$mysqli2 = new mysqli("195.201.203.24","tcechcaawa","w62hPDz5sz","tcechcaawa");
use Magento\Framework\App\Bootstrap; /** * If your external file is in root folder */ require __DIR__ . '/app/bootstrap.php'; /** * If your external file is NOT in root folder * Let's suppose, your file is inside a folder named 'xyz' * * And, let's suppose, your root directory path is * /var/www/html/magento2 */ // $rootDirectoryPath = '/var/www/html/magento2'; // require $rootDirectoryPath . '/app/bootstrap.php'; $params = $_SERVER; $bootstrap = Bootstrap::create(BP, $params); $obj = $bootstrap->getObjectManager();

$params = $_SERVER;

$bootstrap = Bootstrap::create(BP, $params);

//$obj = $bootstrap->getObjectManager();


$om = \Magento\Framework\App\ObjectManager::getInstance();


$state = $om->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');


$storeManager = $om->get('Psr\Log\LoggerInterface');
$storeManager->info('Magecomp Log');



$storeManager=$om->get('Magento\Store\Model\StoreManagerInterface');
$storeManager->setCurrentStore(19);


$product=$om->get('Magento\Catalog\Model\Product');
$quote=$om->get('Magento\Quote\Model\QuoteFactory');
$quoteManagement=$om->get('Magento\Quote\Model\QuoteManagement');
$customerFactory=$om->get('Magento\Customer\Model\CustomerFactory');
$customerRepository=$om->get('Magento\Customer\Api\CustomerRepositoryInterface');
$orderService=$om->get('Magento\Sales\Model\Service\OrderService');
$cart=$om->get('Magento\Checkout\Model\Cart');
$productFactory=$om->get('Magento\Catalog\Model\ProductFactory');
$cartRepositoryInterface = $om->get('Magento\Quote\Api\CartRepositoryInterface');
$cartManagementInterface = $om->get('Magento\Quote\Api\CartManagementInterface');

    
    //$base_url = $_SERVER["SERVER_NAME"];
    
    $context = stream_context_create(array('ssl'=>array(
    'verify_peer' => false, 
    "verify_peer_name"=>false
    )));

libxml_set_streams_context($context);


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
            
            echo $increment_id.PHP_EOL;
            
            $c_store_id_srg = "select child_store_id from sales_order_grid where entity_id = ".$entity_id;
             echo $c_store_id_srg;
            
            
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
                
                if ($increment_id == "2024007754")
                {
                    $post_res = "paid";
                }
               
                
                $quote_id = $res1["quote_id"];
    
                $card_day_srg = "select length(card_day) as cnt from quote_settings where quote_id = ?";
                $card_day_length = (int)fetchOne_s($mysqli2,$card_day_srg,$quote_id,"cnt"); 
            }
            


            $production_day_srg = "select length(production_day) as cnt from sales_order_grid where entity_id = ?";
            $production_day  = (int)fetchOne_s($mysqli2,$production_day_srg,$entity_id,"cnt");
            echo "production day : ".$production_day.PHP_EOL;
       
            
         
            if (strlen($production_day) == 0 || is_null($production_day))
            {
                $hata_email = "asener1980@gmail.com";
                $subject = "snellermedia order id :".$entity_id." eksikler var. Acil düzeltir misin. Siparişi aktaramıyorum";
                $mailbody = $subject;
                send_hata_email($hata_email,$subject,$mailbody);
                send_hata_email("erhandemir2018@gmail.com",$subject,$mailbody);
                
                exit;
            }
         
         
            
        echo "knm : 0".PHP_EOL;
       
            $sn_sira_srg = "select * from sn_sira where increment_id = '".$increment_id."'";
           
            $sn_sira = fetchAll($mysqli,$sn_sira_srg);
            echo count($sn_sira);
            
            
            
            file_put_contents("sn_sira.txt",$increment_id."---".count($sn_sira).PHP_EOL,FILE_APPEND);
            
            if ($post_res == "paid" && $production_day >= 0 && count($sn_sira) == 0)
            {
                $insert_srg = "insert into sn_sira (increment_id) values ('".$increment_id."');";
                
                
                file_put_contents("sn_sira.txt",$insert_srg.PHP_EOL,FILE_APPEND);
                $mysqli->query($insert_srg);
                
                echo $insert_srg;
                //exit;
                    
            
            $incrementId = "";
            
            
            $shipping_address_id    = $res1["shipping_address_id"];
            
            $shipping_address_srg  = "select * from sales_order_address where entity_id = ".$shipping_address_id;
            $shipping_address = fetchAll($mysqli2,$shipping_address_srg);
            
            $shipping_address_firstname = "";
            $shipping_address_lastname = "";
            $shipping_address_company = "";
            $shipping_address_street = "";
            $shipping_address_postcode = "";
            $shipping_address_city = "";
            $shipping_address_country_id = "";
            $shipping_address_telephone = "";
            $shipping_address_house_number = "";
            $shipping_address_toevoeging = "";
            
            if (count($shipping_address) > 0)
            {
                $shipping_address = $shipping_address[0];
                
                $shipping_address_firstname     = $shipping_address["firstname"];
                $shipping_address_lastname      = $shipping_address["lastname"];
                $shipping_address_company       = $shipping_address["company"];
                $shipping_address_street        = $shipping_address["street"];
                $shipping_address_postcode      = $shipping_address["postcode"];
                $shipping_address_city          = $shipping_address["city"];
                $shipping_address_country_id    = $shipping_address["country_id"];
                $shipping_address_telephone     = $shipping_address["telephone"];
                $shipping_address_house_number  = $shipping_address["house_number"];
                $shipping_address_toevoeging    = $shipping_address["toevoeging"];
                
            }
            
            if (strlen($shipping_address_company) == 0)
            {
                $shipping_address_company = ".";
            }
            
            if (strlen($shipping_address_telephone) == 0)
            {
                $shipping_address_telephone = ".";
            }
            
            if (strlen($shipping_address_lastname) == 0)
            {
                $shipping_address_lastname = ".";
            }
            
            
            echo "knm : 1".PHP_EOL;
        
            
            $products_array = [];
            
            $items_srg = "select * from sales_order_item where order_id = ".$entity_id;
            $items = fetchAll($mysqli2,$items_srg);
            
            if (count($items) == 0)
            {
                    $new_array = [];
                    $new_array["product_id"] = 2371;
                    $new_array["qty"] = 1;
                    
                    $products_array[] = $new_array;
            }
            else
            {
                foreach ($items as $item)
                {
                    $qty = (int)$item["qty_ordered"];
                    $new_array = [];
                    $new_array["product_id"] = 2371;
                    $new_array["qty"] = $qty;
                    
                    $products_array[] = $new_array;
                }
            }
            
            
            
            
            $orderData =[
                    'currency_id'  => 'EUR',
                    'email'        => 'info@snellermedia.nl', //buyer email id
                    'shipping_address' =>[
                        'firstname'    => $shipping_address_firstname, //address Details
                        'lastname'     => $shipping_address_lastname,
                        'company'      => $shipping_address_company   ,
                        'street' => trim($shipping_address_street),
                        'house_number' => $shipping_address_house_number,
                        'toevoeging' => $shipping_address_toevoeging,
                        'city' => $shipping_address_city,
                        'country_id' => $shipping_address_country_id,
                        //'region' => 'Arizona',
                        'postcode' => $shipping_address_postcode,
                        'telephone' => $shipping_address_telephone,
                        //'fax' => '3245845623',
                        'save_in_address_book' => 0
                    ],
                     'billing_address' =>[
                        'firstname'    => 'Snellermedia', //address Details
                        'lastname'     => 'B.V.',
                        'company'     => 'Snellermedia B.V.',
                        'street' => 'Ondiep-zuidzijde',
                        'house_number' => '6',
                        'city' => 'Utrecht',
                        'country_id' => 'NL',
                        //'region' => 'Arizona',
                        'postcode' => '3551BW',
                        'telephone' => '857731968',
                        //'fax' => '3245845623',
                        'save_in_address_book' => 0
                    ],
                    'items'=> $products_array
                ];
                
        $store=$storeManager->getStore();
      
  var_dump($orderData);      
        
$websiteId =$storeManager->getStore()->getWebsiteId();
//ali revision
//$websiteId = 19;
//ali revision

$customer=$customerFactory->create();
$customer->setWebsiteId($websiteId);
$customer->loadByEmail($orderData['email']);// load customet by email address

echo $customer->getEntityId();


if(!$customer->getEntityId()){
    //If not avilable then create this customer
    $customer->setWebsiteId($websiteId)
        ->setStore($store)
        ->setFirstname($orderData['shipping_address']['firstname'])
        ->setLastname($orderData['shipping_address']['lastname'])
        ->setEmail($orderData['email'])
        ->setPassword($orderData['email']);
   // $customer->save();
}
$cart_id = $cartManagementInterface->createEmptyCart();
$cart = $cartRepositoryInterface->get($cart_id);

$cart->setStore($store);

// if you have already had the buyer id, you can load customer directly
#= $customerRepository->getById($customer->getEntityId());
$customer= $customerRepository->getById(6326);

$cart->setCurrency();
$cart->assignCustomer($customer); //Assign quote to customer

//add items in quote
foreach($orderData['items'] as $item){
    $product = $productFactory->create()->load($item['product_id']);
    $cart->addProduct(
        $product,
        intval($item['qty'])
    );
}


echo "knm : 2".PHP_EOL;
       
            
            
//Set Address to quote
//$quote->getBillingAddress()->addData($orderData['shipping_address']);
$cart->getBillingAddress()->addData($orderData['shipping_address']);
//$quote->getShippingAddress()->addData($orderData['shipping_address']);
$cart->getShippingAddress()->addData($orderData['shipping_address']);

/*$this->shippingRate
    ->setCode('freeshipping_freeshipping')
    ->getPrice(1);
*/
$shippingAddress = $cart->getShippingAddress();

$shippingAddress->setCollectShippingRates(true)
    ->collectShippingRates()
    ->setShippingMethod('pickup_pickup'); //shipping method

$cart->setPaymentMethod('banktransfer'); //payment method

$cart->setInventoryProcessed(false);

// Set sales order payment
$cart->getPayment()->importData(['method' => 'banktransfer']);

// Collect total and save
$cart->collectTotals();

// Submit the quote and create the order
echo "knm : 30".PHP_EOL;
echo time().PHP_EOL;

     

$cart->save();
echo "knm : 31".PHP_EOL;
echo time().PHP_EOL;

$cart_id = $cart->getId();

$cart = $cartRepositoryInterface->get($cart->getId());
echo "knm : 32".PHP_EOL;
echo time().PHP_EOL;

$order_id = $cartManagementInterface->placeOrder($cart->getId());
echo "knm : 33".PHP_EOL;
echo time().PHP_EOL;

echo $order_id." olusturuldu".PHP_EOL;


echo "knm : 3".PHP_EOL;
        
            
            
//$new_increment_id_srg = "select trim(increment_id + 1) as newinc from sales_order order by increment_id desc limit 1";
//$new_increment_id = fetchOne($mysqli,$new_increment_id_srg,"newinc");

//alter table sequence_order_19 AUTO_INCREMENT = 22008450

$up1 = "update sales_order set increment_id = '".$new_increment_id."' where entity_id = ".$order_id;
//$mysqli->query($up1);

$up2 = "update sales_order_grid set increment_id = '".$new_increment_id."',child_store_id  = '".$increment_id."' where entity_id = ".$order_id;

$up2 = "update sales_order_grid set child_store_id  = '".$increment_id."' where entity_id = ".$order_id;


$mysqli->query($up2);

echo "increment_id revize edildi".PHP_EOL;

//set_sequence_value($mysqli);

//$update_srg = "alter table sequence_order_19  AUTO_INCREMENT = (select increment_id from sales_order order by increment_id desc limit 1)";

//$mysqli->query($update_srg);
    
    /*$link = "https://ttrepro.nl/transferet.php";
    $post_data = "entity=".$new_increment_id."&inc=".$entity_id;
    post_data($link,$post_data);*/
         $new_increment_id_srg = "select increment_id from sales_order where entity_id = ".$order_id;
         $new_increment_id = fetchOne($mysqli,$new_increment_id_srg);
         
            
        $incrementId =    $new_increment_id;
            
        include("transferet.php");  
          
            
           
        }  
        }
    }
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