<?php
include("/www/wwwroot/ttrepro.nl/code/productionprocess/connection.php");
include("/www/wwwroot/ttrepro.nl/code/productionprocess/fetch.php");
$offerte_id = $_POST["oid"];

$srg = "select * from sales_order where offerte_id = ?";
$count = fetchAll_s($mysqli,$srg);

if (count($count) == 0)
{
    require '/www/wwwroot/ttrepro.nl/app/bootstrap.php';
    use Magento\Framework\App\Bootstrap;

$params = $_SERVER;
$bootstrap = Bootstrap::create(BP, $params);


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


$context = stream_context_create(array('ssl'=>array('verify_peer' => false, "verify_peer_name"=>false)));
libxml_set_streams_context($context);

$resource =  $om->get('Magento\Framework\App\ResourceConnection');
$connection = $resource->getConnection();


//$offerte_id = 2;


$offerte_srg = "select * from vlaggenactie_offerte where id = ?";
$offerte_array = fetchAll_s($mysqli,$offerte_srg,$offerte_id);

if (count($offerte_array) > 0)
{
    $offerte        = $offerte_array[0];

    
    
    $customer_name  = $offerte["customer_name"];
    $customer_email = $offerte["customer_email"];
    $customer_phone = $offerte["customer_phone"];
    
    $shipping_company = "";
    
    $shipping_company_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_company'";
    $shipping_company_array = fetchAll_s($mysqli,$shipping_company_srg,$offerte_id);
    if (count($shipping_company_array) > 0)
    {
        $shipping_company_array = $shipping_company_array[0];
        $shipping_company = $shipping_company_array["option_value"];
    }
    if (strlen($shipping_company) == 0)
    {
        $shipping_company = ".";
    }
    
    
    //shipping_contact_name
    $shipping_contact_name = "";
    $shipping_firstName = "";
    $shipping_lastName = "";
    
    
    $shipping_contact_name_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_contact_name'";
    $shipping_contact_name_array = fetchAll_s($mysqli,$shipping_contact_name_srg,$offerte_id);
    if (count($shipping_contact_name_array) > 0)
    {
        $shipping_contact_name_array = $shipping_contact_name_array[0];
        $shipping_contact_name = $shipping_contact_name_array["option_value"];
        $shipping_contact_name = trim($shipping_contact_name);
        $shipping_contact_arr = explode(" ",$shipping_contact_name);
    
        
        if (count($shipping_contact_arr) == 1)
        {
            $shipping_firstName = $shipping_contact_arr[0];
            $shipping_lastName = ".";
        }
        else
        {
            
             $shipping_firstName = $shipping_contact_arr[0];
             
             for ($i = 1;$i < count($shipping_contact_arr);$i++)
             {
               
                $shipping_lastName .=  $shipping_contact_arr[$i]." ";
             }
        }
        $shipping_lastName = trim($shipping_lastName);
 
    }
    
    //shipping_street
    $shipping_street = "";
    
    $shipping_street_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_street'";
    $shipping_street_array = fetchAll_s($mysqli,$shipping_street_srg,$offerte_id);
    if (count($shipping_street_array) > 0)
    {
        $shipping_street_array = $shipping_street_array[0];
        $shipping_street = $shipping_street_array["option_value"];
    }
    
    
    //shipping_postcode
    $shipping_postcode = "";
    
    $shipping_postcode_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_postcode'";
    $shipping_postcode_array = fetchAll_s($mysqli,$shipping_postcode_srg,$offerte_id);
    if (count($shipping_postcode_array) > 0)
    {
        $shipping_postcode_array = $shipping_postcode_array[0];
        $shipping_postcode = $shipping_postcode_array["option_value"];
    }
    
    
    //shipping_housenumber
    $shipping_housenumber = "";
    
    $shipping_housenumber_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_housenumber'";
    $shipping_housenumber_array = fetchAll_s($mysqli,$shipping_housenumber_srg,$offerte_id);
    if (count($shipping_housenumber_array) > 0)
    {
        $shipping_housenumber_array = $shipping_housenumber_array[0];
        $shipping_housenumber = $shipping_housenumber_array["option_value"];
    }
    
    
    //shipping_toevoeging
    $shipping_toevoeging = "";
    
    $shipping_toevoeging_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_toevoeging'";
    $shipping_toevoeging_array = fetchAll_s($mysqli,$shipping_toevoeging_srg,$offerte_id);
    if (count($shipping_toevoeging_array) > 0)
    {
        $shipping_toevoeging_array  = $shipping_toevoeging_array[0];
        $shipping_toevoeging        = $shipping_toevoeging_array["option_value"];
    }
    
    //shipping_city
    $shipping_city = "";
    
    $shipping_city_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_city'";
    $shipping_city_array = fetchAll_s($mysqli,$shipping_city_srg,$offerte_id);
    if (count($shipping_city_array) > 0)
    {
        $shipping_city_array        = $shipping_city_array[0];
        $shipping_city              = $shipping_city_array["option_value"];
    }
    
    //select_country
    $select_country = "";
    
    $select_country_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'select_country'";
    $select_country_array = fetchAll_s($mysqli,$select_country_srg,$offerte_id);
    if (count($select_country_array) > 0)
    {
        $select_country_array   = $select_country_array[0];
        $select_country          = $select_country_array["option_value"];
    }
    
    $tax_rate = 0;
    $tax_rate_srg  = "select * from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'tax_rate'";
    $tax_rate_array = fetchAll_s($mysqli,$tax_rate_srg,$offerte_id);
    if (count($tax_rate_array) > 0)
    {
        $tax_rate_array   = $tax_rate_array[0];
        $tax_rate          = (int)$tax_rate_array["option_value"];
    }
    
   



    if ($select_country == "NL")
    {
        $tax_rate = 21;
    }
    
    $shipping_method_srg  = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_method'";
    $shipping_method = fetchOne_s($mysqli,$shipping_method_srg,$offerte_id,"option_value");
    
    $shipping_method_str = "";
    $shipping_method_desc = "";
    
    if ($shipping_method == "0")
    {
        $shipping_method_str = "pickup_pickup";
        $shipping_method_desc = "Vlaggenactie Afhaalpunt -De Meern";
    }
    
    if ($shipping_method == "1")
    {
        $shipping_method_str = "customshipping_customshipping";
        $shipping_method_desc = "Transmission - Standaard";
    }
    
    if ($shipping_method == "2")
    {
        $shipping_method_str = "onbezorgd_onbezorgd";
        $shipping_method_txt = "Vlaggenactiebo - Standaard";
    }
    
    
    $shipping_fee_srg = "select option_value from vlaggenactie_offerteitemoptions where offerte_id = ? and option_name = 'shipping_fee'";
    $shipping_fee = fetchOne_s($mysqli,$shipping_fee_srg,$offerte_id,"option_value");
    if (strlen($shipping_fee) == 0)
    {
        $shipping_fee = "0";
    }
    
    $orderItems_srg = "select * from vlaggenactie_offerteitems where offerte_id = ?";
    $orderItems = fetchAll_s($mysqli,$orderItems_srg,$offerte_id);
    
    $products_array = [];
    foreach ($orderItems as $orderItem)
    {
        $product_name   = $orderItem["product_name"];
        $options        = $orderItem["options"];
        $qty            = $orderItem["qty"];
        $price          = (float)$orderItem["price"];
        
        
        
        $new_array = [];
        $new_array["product_id"] = 2371;
        $new_array["qty"] = $qty;
        $new_array["price"] = $price;
                
        $products_array[] = $new_array;
        
        
    }
    
    $customer_id_srg = "select entity_id from customer_entity where email = ?";
    $customer_id = fetchOne_s($mysqli,$customer_id_srg,$customer_email,"entity_id");
    
    $orderData =[
                    'currency_id'  => 'EUR',
                    'email'        => $customer_email, //buyer email id
                    'shipping_address' =>[
                        'firstname'    => $shipping_firstName, //address Details
                        'lastname'     => $shipping_lastName,
                        'company'      => $shipping_company,
                        'street' => trim($shipping_street),
                        'house_number' => $shipping_housenumber,
                        'toevoeging' => $shipping_toevoeging,
                        'city' => $shipping_city,
                        'country_id' => $select_country,
                        //'region' => 'Arizona',
                        'postcode' => $shipping_postcode,
                        'telephone' => $customer_phone,
                        //'fax' => '3245845623',
                        'save_in_address_book' => 1
                    ],
                     'billing_address' =>[
                        'firstname'    => $shipping_firstName, //address Details
                        'lastname'     => $shipping_lastName,
                        'company'     => $shipping_company,
                        'street' => trim($shipping_street),
                        'house_number' => $shipping_housenumber,
                        'toevoeging' => $shipping_toevoeging,
                        'city' => $shipping_city,
                        'country_id' => $select_country,
                        'postcode' => $shipping_postcode,
                        'telephone' => $customer_phone,
                        //'fax' => '3245845623',
                        'save_in_address_book' => 1
                    ],
                    'items'=> $products_array
                ];
                
            
     
                
            $store=$storeManager->getStore();
      
   
        
$websiteId =$storeManager->getStore()->getWebsiteId();
$customer=$customerFactory->create();
$customer->setWebsiteId($websiteId);
$customer->loadByEmail($orderData['email']);// load customet by email address


$cart_id = $cartManagementInterface->createEmptyCart();
$cart = $cartRepositoryInterface->get($cart_id);

$cart->setStore($store);
$customer= $customerRepository->getById($customer_id);

$cart->setCurrency();
$cart->assignCustomer($customer); //Assign quote to customer
//add items in quote
foreach($orderData['items'] as $item){
    $product = $productFactory->create()->load($item['product_id']);
    
    
    $product->setPrice($item['price']);
    $product->setBasePrice($item['price']);
    
    $cart->addProduct(
        $product,
        intval($item['qty'])
    );
}
$cart->getBillingAddress()->addData($orderData['billing_address']);
$cart->getShippingAddress()->addData($orderData['shipping_address']);

$shippingAddress = $cart->getShippingAddress();
$shippingAddress->setCollectShippingRates(true)
    ->collectShippingRates()
    ->setShippingMethod('pickup_pickup'); //shipping method

//exit;

$cart->setPaymentMethod('mollie_methods_banktransfer'); //payment method
$cart->setInventoryProcessed(false);
$cart->getPayment()->importData(['method' => 'mollie_methods_banktransfer']);
$cart->collectTotals();
$cart->save();

$cart_id = $cart->getId();


$cart = $cartRepositoryInterface->get($cart->getId());

$order_id = $cartManagementInterface->placeOrder($cart->getId());


$update_srg =  "update sales_order_payment set method = 'checkmo' where parent_id = ".$order_id;
$mysqli->query($update_srg);


$update_srg2 = "update sales_order_grid set status = 'pending',payment_method = 'checkmo' where entity_id = ".$order_id;
$mysqli->query($update_srg2);


$update_srg3 = "update sales_order set state = 'pending',status = 'pending' where entity_id = ".$order_id;
$mysqli->query($update_srg3);

$update_srg4 = "update sales_order_grid set offerte_id = ? where entity_id = ".$order_id;
insert_query_s($mysqli,$update_srg4,$offerte_id);

$update_srg5 = "update sales_order_address set house_number = '".$shipping_housenumber."',toevoeging = '".$shipping_toevoeging."' where parent_id = ".$order_id;
$mysqli->query($update_srg5);


$update_srg6 = "update sales_order set toeslag = 0,base_toeslag = 0,revised = 1,extrafee = 0,base_extrafee = 0,hardwarepms = 0,base_hardwarepms = 0,softwarepms = 0,base_softwarepms = 0 where entity_id =  ".$order_id;

$mysqli->query($update_srg6);

    
$update_srg_7 = "update sales_order set shipping_method = '".$shipping_method_str."',shipping_description = '".$shipping_method_txt."'  where entity_id = ".$order_id;
$mysqli->query($update_srg_7);

$update_srg_8 = "update sales_order set shipping_amount = '".$shipping_fee."',base_shipping_amount = '".$shipping_fee."'  where entity_id = ".$order_id;
$mysqli->query($update_srg_8);

$subtotal_srg = "SELECT SUM(price * qty_ordered) AS subtotal FROM sales_order_item WHERE order_id = ".$order_id;
$subtotal = fetchOne($mysqli,$subtotal_srg);

$update_srg_9 = "update sales_order set subtotal = '".$subtotal."',base_subtotal = '".$subtotal."'  where entity_id = ".$order_id;
$mysqli->query($update_srg_9);

$grand_total = 0;
$tax_amount = 0;
if ($tax_rate == 0)
{
    $grand_total = $subtotal + $shipping_fee;
}
if ($tax_rate == 21)
{
    $grand_total = ($subtotal + $shipping_fee) * 1.21;
    $tax_amount =  ($subtotal + $shipping_fee) * 0.21;
}

$update_srg_10 = "update sales_order set grand_total = '".$grand_total."',base_grand_total = '".$grand_total."',tax_amount = '".$tax_amount."',base_tax_amount = '".$tax_amount."'  where entity_id = ".$order_id;
$mysqli->query($update_srg_10);

 revise_items($mysqli,$offerte_id,$order_id,$tax_rate);
 
 
    
}
    echo "created";

}
else
{
    echo "already created";
}






    

function get_offerte_item($mysqli,$offerte_id,$sira)
{
    $srg = "select * from vlaggenactie_offerteitems where offerte_id = ? limit ".$sira.",1";
    $offerte_item = fetchAll_s($mysqli,$srg,$offerte_id);
    return $offerte_item[0];
}

    
    
    
    
 
    

 
    

 function revise_items($mysqli,$offerte_id,$magento_order_id,$tax_rate)
{
    $magento_order_items_srg = "select * from sales_order_item where order_id = ".$magento_order_id;
    $magento_order_items = fetchAll($mysqli,$magento_order_items_srg);
    if (count($magento_order_items) > 0)
    {
        $a = 0;
        foreach ($magento_order_items as $magento_order_item)
        {
            $offerte_item = get_offerte_item($mysqli,$offerte_id,$a);
            $mag_item_id = $magento_order_item["item_id"];
            
            $product_name = $offerte_item["product_name"];
            $options = $offerte_item["options"];
            $qty = $offerte_item["qty"];
            $price = $offerte_item["price"];
            
            $array = [];
            $array["qty"] = $qty;
            $array["options"] = json_decode($options,true);
            $array["q_id"] = $mag_item_id;
            $array["pt"] = $product_name;
            
          
            
            $ser = serialize($array);
         
            
            $update_srg_2 = "update sales_order_item set product_options2 = '".$ser."' where item_id = ".$mag_item_id;
        
            $mysqli->query($update_srg_2);
            
            $update_srg_3 = "update sales_order_item set sku = 'Spandoek' where item_id = ".$mag_item_id;
            $mysqli->query($update_srg_3);
            
            $update_srg_4 = "update sales_order_item set name = '".$product_name."' where item_id = ".$mag_item_id;
            $mysqli->query($update_srg_4);
            
            $update_srg_5 = "update sales_order_item set qty_ordered = '".$qty."' where item_id = ".$mag_item_id;
            $mysqli->query($update_srg_5);
            
            $price_incl_tax = $price;
            if ($tax_rate == 21)
            {
                $price_incl_tax = $price * 1.21;
            }
            
            $row_total = $price * $qty;
            $row_total = round($row_total,2);
            $row_total_incl_tax = $price_incl_tax * $qty;
            $row_total_incl_tax = round($row_total_incl_tax,2);
            
            $tax_amount = 0;
            if ($tax_rate == 21)
            {
                $tax_amount = $price * $qty * 0.21;
                $tax_amount = round($tax_amount,2);
            }
            
            $price = round($price,2);
            $update_srg_6 = "update sales_order_item 
            set price = '".$price."',
                base_price = '".$price."',
                original_price = '".$price."',
                base_original_price = '".$price."',
                row_total = '".$row_total."',
                base_row_total = '".$row_total."',
                price_incl_tax = '".$price_incl_tax."',
                base_price_incl_tax = '".$price_incl_tax."',
                row_total_incl_tax = '".$row_total_incl_tax."',
                base_row_total_incl_tax = '".$row_total_incl_tax."',
                tax_amount = '".$tax_amount."',
                base_tax_amount = '".$tax_amount."'
                
            where item_id = ".$mag_item_id;
            $mysqli->query($update_srg_6);
            
            
            //var_dump($offerte_item);
        }
        
        
        
        
    }
    

    
   
        
    }

     









       




?>