<?php
require_once '../../app/Mage.php';
umask(0);
Mage::app('');

$store = Mage::app()->getStore();
$website = Mage::app()->getWebsite();

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

$increment_id = "1000004175";

$update_srg = "update settings set val = '".$increment_id."' where attribute = 'cart_id'";
$writeConnection->query($update_srg);

$order_id_srg = "select entity_id from sales_flat_order where increment_id = '".$increment_id."'";
$order_id = $readConnection->fetchOne($order_id_srg);
$order = Mage::getModel('sales/order')->load($order_id);

$subtotal               = $order->getSubtotal();
$base_grand_total       = $order->getBaseGrandTotal();
$base_shipping_amount   = $order->getBaseShippingAmount();
$shipping_description   = $order->getShippingDescription();
$state                  = $order->getState();
$status                 = $order->getStatus();
$base_tax_amount        = $order->getBaseTaxAmount();
$email                  = $order->getEmail();




  //$customerEmail            = $row->email;
  $customerEmail            = "asenersneller@gmail.com";  

  

      //Create sales quote object
      $quote = Mage::getModel('sales/quote')->setStoreId(16);

      //Customer information

  $billing_address  = $order->getBillingAddress()->getData();





  $billing_address_prefix       = set_empty_if_null($billing_address["prefix"]);
  $billing_address_firstname    = set_empty_if_null($billing_address["firstname"]);
  $billing_address_lastname     = set_empty_if_null($billing_address["lastname"]);
  $billing_address_company      = set_empty_if_null($billing_address["company"]);
  $billing_address_city         = set_empty_if_null($billing_address["city"]);
  $billing_address_country_id   = set_empty_if_null($billing_address["country_id"]);
  $billing_address_postcode     = set_empty_if_null($billing_address["postcode"]);
  $billing_address_telephone    = set_empty_if_null($billing_address["telephone"]);
  $billing_address_vat_id       = set_empty_if_null($billing_address["vat_id"]);
  $billing_address_region_id    = set_empty_if_null($billing_address["region_id"]);
  $billing_address_street       = set_empty_if_null(trim($billing_address["street"]));
  $billing_address_id           = set_empty_if_null($billing_address["entity_id"]);  

  
  $shipping_address             = $order->getShippingAddress()->getData();
  $shipping_address_prefix      = set_empty_if_null($shipping_address["prefix"]);
  $shipping_address_firstname   = set_empty_if_null($shipping_address["firstname"]);
  $shipping_address_lastname    = set_empty_if_null($shipping_address["lastname"]);
  $shipping_address_city        = set_empty_if_null($shipping_address["city"]);
  $shipping_address_company     = set_empty_if_null($shipping_address["company"]);
  $shipping_address_country_id  = set_empty_if_null($shipping_address["country_id"]);
  $shipping_address_postcode    = set_empty_if_null($shipping_address["postcode"]);
  $shipping_address_telephone   = set_empty_if_null($shipping_address["telephone"]);
  $shipping_address_vat_id      = set_empty_if_null($shipping_address["vat_id"]);
  $shipping_address_region_id   = set_empty_if_null($shipping_address["region_id"]);
  $shipping_address_street      = set_empty_if_null(trim($shipping_address["street"]));
  $shipping_address_id          = set_empty_if_null($shipping_address["entity_id"]); 
var_dump($shipping_address);



$billingAddress = array(
    'customer_address_id' => $billing_address_id,
    'prefix' => $billing_address_prefix,
    'firstname' => $billing_address_firstname,
    'middlename' => '',
    'lastname' => $billing_address_lastname,
    'suffix' => '',
    'company' => $billing_address_company, 
    'street' => array(
        '0' => $billing_address_street, // required
       // '1' => 'Your Street Address 1' // optional
    ),
    'city' => $billing_address_city,
    'country_id' => $billing_address_country_id, // country code
    'region_id' => $billing_address_region_id,
    'postcode' => $billing_address_postcode,
    'telephone' => $billing_address_telephone,
    'fax' => '',
    'save_in_address_book' => 1
);

$shippingAddress = array(
    'customer_address_id' => $shipping_address_id,
    'prefix' => $shipping_address_prefix,
    'firstname' => $shipping_address_firstname,
    'middlename' => '',
    'lastname' => $shipping_address_lastname,
    'suffix' => '',
    'company' => $shipping_address_company, 
    'street' => array(
        '0' => $shipping_address_street, // required
        //'1' => 'Your Street Address 1' // optional
    ),
    'city' => $shipping_address_city,
    'country_id' => $shipping_address_country_id, // country code
    //'region' => 'Alaska',
    'region_id' => $shipping_address_region_id,
    'postcode' => $shipping_address_postcode,
    'telephone' => $shipping_address_telephone,
    'fax' => '',
    'save_in_address_book' => 1
);
  
  

//Check whether the customer already registered or not
  
$customer = Mage::getModel('customer/customer')->setWebsiteId(2)->loadByEmail($customerEmail);
//Assign the customer to quote
$quote->assignCustomer($customer);

//Set currency for the quote
$quote->setCurrency(Mage::app()->getStore()->getBaseCurrencyCode());
  
 

$product_srg = "SELECT item_id,product_id,product_options,sku,name,qty_ordered,base_price,tax_amount,row_total,discount_amount from sales_flat_order_item 
                  where order_id = (select entity_id from sales_flat_order where increment_id = '".$increment_id."')";

$products = $readConnection->fetchAll($product_srg);  


//Add products to quote
foreach($products as $productt) {
    $productId  = $productt["product_id"];
    $qty        = $productt["qty_ordered"];
  
    if($productId == 2916)
    {
      $productId = 961;
    }
    $product = Mage::getModel('catalog/product')->load($productId);
    $quote->addProduct($product, $qty);
}
  
  $arr = [];
  
  
  
  $x= 0;
      foreach ($products as $productt)
    {
          
          
          $product_item_id          = $productt["item_id"];
          $product_product_id       = $productt["product_id"];
          $product_product_options  = $productt["product_options"];
          $product_sku              = $productt["sku"];
          $product_name             = $productt["name"];
          $product_qty_ordered      = $productt["qty_ordered"];
          $product_base_price       = $productt["base_price"];
          $product_tax_amount       = $productt["tax_amount"];
          $product_row_total        = $productt["row_total"];
          $product_discount_amount  = $productt["discount_amount"];
          
       
          $product = Mage::getModel('catalog/product')->load($product_product_id);
        
        
         $buyinfo = new Varien_Object(array('qty' => (int)$product_qty_ordered));
         $snc = $quote->addProduct($product,$buyinfo);
     
        ///var_dump($snc);
        
        $x++;
           if($product_product_id == 2916)
    {
      $product_product_id = 961;
    }
        $arr1 = [];
        $arr1["item_id"] =  $product_item_id;
        $arr1["name"] =  $product_name;
        $arr1["pid"] =  $product_product_id;
        $arr1["product_id"] = $product_product_id;
        $arr1["inc1"] = $increment_id;
        $arr1["price"] = $product_base_price;
        $arr1["tax_amount"] = $product_tax_amount;
        $arr1["row_total"] = $product_row_total;
        $arr1["discount_amount"] = $product_discount_amount;
        $arr1["product_options"] = $product_product_options;  
        $arr[] = $arr1;
        
        
    }
  var_dump($arr);

  
  echo "a<br>";
  

//Add billing address to quote
$billingAddressData = $quote->getBillingAddress()->addData($billingAddress);

   echo "a1<br>";
  
//Add shipping address to quote
$shippingAddressData = $quote->getShippingAddress()->addData($shippingAddress);
  echo "a2<br>";



//Collect shipping rates on quote
$shippingAddressData->setCollectShippingRates(true)->collectShippingRates();
  echo "a3<br>";

//exit;
  
  
//Set shipping method and payment method on the quote
$shippingAddressData->setShippingMethod('flatrate_flatrate')->setPaymentMethod('banktransfer'); //Shipping is flatrate for this example
//  $shippingAddressData->setShippingMethod("flatrate_flatrate")->setCollectShippingRates (true);
  
 


  echo "a4<br>";

//Set payment method for the quote

$quote->getPayment()->importData(array('method' => 'banktransfer')); //Payment is check and money order for this example
  echo "a5<br>";



try {
              //Collect totals & save quote
              $quote->setTotalsCollectedFlag(false)->collectTotals()->save();
              echo "a6<br>";
                

              //Create order from quote
              $service = Mage::getModel('sales/service_quote', $quote);
              $service->submitAll();
              $increment_id = $service->getOrder()->getRealOrderId();

              echo 'Order Id: ' .$increment_id. ' has been successfully created.';

              $arr2 = [];
  
           
  
  
  
            foreach ($arr as $ar)
            {
                $_item_id = $ar["item_id"];
                $_name = $ar["name"];
                $_product_id = $ar["product_id"];
                $_pid = $ar["pid"];
                $_inc1 = $ar["inc1"];
                $_price = $ar["price"];
                $_tax_amount = $ar["tax_amount"];
                $_row_total = $ar["row_total"];
                $_discount_amount = $ar["discount_amount"];
                $_product_options = $ar["product_options"];

                $insert_srg = "insert into sneller_orders (item_id,name,product_id,pid,inc1,inc2,price,tax_amount,row_total,discount_amount,product_options) 
                              values 
                              ('".$_item_id."','".$_name."','".$_product_id."','".$_pid."','".$_inc1."','".$increment_id."','".$_price."',
                              '".$_tax_amount."','".$_row_total."','".$_discount_amount."','".$_product_options."')";

                $writeConnection->query($insert_srg);


            }
    
  
  var_dump($arr);

      } catch (Exception $e) {
          echo $e->getMessage();
      }


include ("update_items.php");


      $order_id               = $order_id;
      $increment_id           = $increment_id;
      $base_grand_total       = $base_grand_total;
      $base_tax_amount        = $base_tax_amount;
      $base_shipping_amount   = $base_shipping_amount;
      $shipping_description   = $shipping_description;
      $state                  = $state;
      $status                 = $status;
      $subtotal               = $subtotal;



      $up_1 =  "update sales_flat_order set state = '".$state."',status = '".$status."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_1);
      
      $up_2 =  "update sales_flat_order set grand_total = '".$base_grand_total."',base_grand_total = '".$status."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_2);
      
      $up_3 =  "update sales_flat_order set tax_amount = '".$base_tax_amount."',base_tax_amount = '".$base_tax_amount."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_3);
      

      $up_4 =  "update sales_flat_order set shipping_amount = '".$base_shipping_amount."',base_shipping_amount = '".$base_shipping_amount."' where increment_id = '".$increment_id."'"; 
      $writeConnection->query($up_4);
      

      $up_5 =  "update sales_flat_order set shipping_description = '".$shipping_description."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_5);

      $up_6 = "update sales_flat_order_grid set status = '".$status."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_6);
      


      $up_7 = "update sales_flat_order_grid set base_grand_total = '".$base_grand_total."',base_total_paid = '".$base_grand_total."',grand_total = '".$base_grand_total."',
      total_paid = '".$base_grand_total."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_7);
      
      

      $up_70 = "update sales_flat_order set subtotal = '".$subtotal."',base_subtotal = '".$subtotal."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_70);
      


      $billing_address_company = str_replace("'","''",$billing_address_company);




      $shipping_address_company = str_replace("'","''",$shipping_address_company);

       $up_8 = "update sales_flat_order_grid set company = '".$billing_address_company."',ship_company = '".$shipping_address_company."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_8);
      
 


function set_empty_if_null($obj)
{
    if (is_null($obj))
    {
        return "";
    }
    else
    {
      return $obj;
    }
}








?>