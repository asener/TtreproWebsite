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

$inc = $readConnection->fetchOne("SELECT increment_id FROM sales_flat_order WHERE store_id = 16 ORDER BY increment_id DESC LIMIT 1");
$xml_link = "http://snellermedia.nl/service/order_list.php?inc=".$inc;

$xml = simplexml_load_file($xml_link);
//var_dump($xml);




$product_Ids = ["957","959","961","962","991","994","995","1003","1004","1005","1007","1012"];


if (count($xml->order) == 1){
  $inc2 = "";
  $inc20 = "";
  
foreach ($xml->order as $row)
{

  $order_id         = $row->order_id;
  $increment_id     = $row->increment_id;
  
  echo $increment_id."<br>";
  
  $inc2 = $increment_id;
  //$customerEmail            = $row->email;
  $customerEmail            = "asenersneller@gmail.com";  
  $state            = $row->state;
  $status           = $row->status;
  

//Create sales quote object
$quote = Mage::getModel('sales/quote')->setStoreId(16);

//Customer information
  
    $billing_address  = $row->billing_address;

  
  
  
  $billing_address_prefix = (string)$billing_address->prefix;
  $billing_address_firstname = (string)$billing_address->firstname;
  $billing_address_lastname = (string)$billing_address->lastname;
  $billing_address_company = (string)$billing_address->company;
  $billing_address_city = (string)$billing_address->city;
  $billing_address_country_id = (string)$billing_address->country_id;
  $billing_address_postcode = (string)$billing_address->postcode;
  $billing_address_telephone = (string)$billing_address->telephone;
  $billing_address_vat_id = (string)$billing_address->vat_id;
  $billing_address_region_id = (string)$billing_address->region_id;
  $billing_address_street = (string)$billing_address->street;
  
  $shipping_address  = $row->shipping_address;
  

  
  $shipping_address_prefix = (string)$shipping_address->prefix;
  $shipping_address_firstname = (string)$shipping_address->firstname;
  $shipping_address_lastname = (string)$shipping_address->lastname;
  $shipping_address_company = (string)$shipping_address->company;
  $shipping_address_city = (string)$shipping_address->city;
  $shipping_address_country_id = (string)$shipping_address->country_id;
  $shipping_address_postcode = (string)$shipping_address->postcode;
  $shipping_address_telephone = (string)$shipping_address->telephone;
  $shipping_address_vat_id = (string)$shipping_address->vat_id;
  $shipping_address_region_id = (string)$shipping_address->region_id;
  $shipping_address_street = (string)$shipping_address->street;
  

  


$billingAddress = array(
    'customer_address_id' => '',
    'prefix' => '',
    'firstname' => $billing_address_firstname,
    'middlename' => '',
    'lastname' => $billing_address_lastname,
    'suffix' => '',
    'company' => '', 
    'street' => array(
        '0' => $billing_address_street, // required
       // '1' => 'Your Street Address 1' // optional
    ),
    'city' => $billing_address_city,
    'country_id' => $billing_address_country_id, // country code
    //'region' => 'Alaska',
    'region_id' => $billing_address_region_id,
    'postcode' => $billing_address_postcode,
    'telephone' => $billing_address_telephone,
    'fax' => '',
    'save_in_address_book' => 1
);

$shippingAddress = array(
    'customer_address_id' => '',
    'prefix' => '',
    'firstname' => $shipping_address_firstname,
    'middlename' => '',
    'lastname' => $shipping_address_lastname,
    'suffix' => '',
    'company' => '', 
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
  
  echo $customerEmail."<br>";
 
$customer = Mage::getModel('customer/customer')->setWebsiteId(2)->loadByEmail($customerEmail);

/*if (!$customer->getId()) {

    //Create the new customer account if not registered
    $customer = Mage::getModel('customer/customer'); 
    $customer->setWebsiteId(2)
             ->setStore($store)
             ->setFirstname($billing_address_firstname)
             ->setLastname($billing_address_lastname)
             ->setEmail($customerEmail);

    try {
        $password = $customer->generatePassword(); 
        $customer->setPassword($password);

        //Set the customer as confirmed
        $customer->setForceConfirmed(true);
        $customer->save();

        $customer->setConfirmation(null);
        $customer->save();

        //Set customer address
        $customerId = $customer->getId(); 
        $customAddress = Mage::getModel('customer/address'); 
        $customAddress->setData($billingAddress)
                      ->setCustomerId($customerId)
                      ->setIsDefaultBilling('1')
                      ->setIsDefaultShipping('1')
                      ->setSaveInAddressBook('1');

        //Save customer address
        $customAddress->save();



    } catch (Exception $e) {
        Mage::logException($e);
    } 
}*/

//Assign the customer to quote
$quote->assignCustomer($customer);

//Set currency for the quote
$quote->setCurrency(Mage::app()->getStore()->getBaseCurrencyCode());
  
  
  


//Add products to quote
foreach($productIds as $productId => $qty) {
    $product = Mage::getModel('catalog/product')->load($productId);
    $quote->addProduct($product, $qty);
}
  
  $arr = [];
  
  
  
  $x= 0;
      foreach ($row->products->product as $pr)
    {
          
          
          $product_item_id          = (string)$pr->item_id;
          $product_product_id       = (string)$pr->product_id;
          $product_product_options  = (string)$pr->product_options;
          $product_sku              = (string)$pr->sku;
          $product_name             = (string)$pr->name;
          $product_qty_ordered      = (string)$pr->qty_ordered;
          $product_base_price       = (string)$pr->base_price;
          $product_tax_amount       = (string)$pr->tax_amount;
          $product_row_total        = (string)$pr->row_total;
          $product_discount_amount  = (string)$pr->discount_amount;
          
          $pid = $product_Ids[$x];
          $product = Mage::getModel('catalog/product')->load($pid);
        
        
         $buyinfo = new Varien_Object(array('qty' => (int)$product_qty_ordered));
         $snc = $quote->addProduct($product,$buyinfo);
     
        ///var_dump($snc);
        
        $x++;
          
        $arr1 = [];
        $arr1["item_id"] =  $product_item_id;
        $arr1["name"] =  $product_name;
        $arr1["pid"] =  $pid;
        $arr1["product_id"] = $product_product_id;
        $arr1["inc1"] = $increment_id;
        $arr1["price"] = $product_base_price;
        $arr1["tax_amount"] = $product_tax_amount;
        $arr1["row_total"] = $product_row_total;
        $arr1["discount_amount"] = $product_discount_amount;
        $arr1["product_options"] = $product_product_options;  
        $arr[] = $arr1;
        
        
    }
  
  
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
  
              $inc20 = $increment_id;
  
  
  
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

  
}


 if (strlen($inc20) > 0)
 {
      $update_1 = "update sales_flat_order set increment_id = '".$inc2."' where increment_id = '".$inc20."';";
  
      $update_2 = "update sales_flat_order_grid set increment_id = '".$inc2."' where increment_id = '".$inc20."';";
  
       $writeConnection->query($update_1);
       $writeConnection->query($update_2);
 } 
  
 



include ("update_items.php");


    foreach ($xml->order as $row)
    {

      $order_id               = $row->order_id;
      $increment_id           = $row->increment_id;
      $base_grand_total       = $row->base_grand_total;
      $base_tax_amount        = $row->base_tax_amount;
      $base_shipping_amount   = $row->base_shipping_amount;
      $shipping_description   = $row->shipping_description;
      $state                  = $row->state;
      $status                 = $row->status;
      $subtotal               = $row->subtotal;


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
      

      $billing_address  = $row->billing_address;


      $billing_address_company = (string)$billing_address->company;
      $billing_address_company = str_replace("'","''",$billing_address_company);



      $shipping_address  = $row->shipping_address;
      $shipping_address_company = (string)$shipping_address->company;
      $shipping_address_company = str_replace("'","''",$shipping_address_company);

       $up_8 = "update sales_flat_order_grid set company = '".$billing_address_company."',ship_company = '".$shipping_address_company."' where increment_id = '".$increment_id."'";
      $writeConnection->query($up_8);
      
      
      
    }  

}









?>