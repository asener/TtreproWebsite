<?php
require_once '../../app/Mage.php';
umask(0);
Mage::app('');

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);



  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

        $srg = "SELECT increment_id FROM (SELECT distinct(t2.increment_id) FROM sales_flat_order_status_history AS t1
                  LEFT JOIN sales_flat_order_grid AS t2
                  ON t2.entity_id = t1.parent_id
                WHERE t1.STATUS LIKE '%ordercanbeshipped' OR t1.STATUS LIKE '%paymentreceived' OR t1.COMMENT LIKE '%Betaling geaccordeerd%' 
                AND t2.store_id = 16) AS t3 WHERE 
					 
					   t3.increment_id NOT IN (SELECT childstore_order_id FROM sales_flat_order_grid 
                  WHERE childstore_order_id IS NOT NULL)";
      
        $result = $readConnection->fetchCol($srg);

if (count($result) > 0)
{
    foreach ($result as $res)
    {
        create_order($res,$readConnection,$writeConnection);
    }
}

//$increment_id = "1000004166";
function create_order($increment_id,$readConnection,$writeConnection)
{
        $store = Mage::app()->getStore();
        $website = Mage::app()->getWebsite();
  
        
        $grid_count_srg = "select count(entity_id) from sales_flat_order_grid where childstore_order_id = '".$increment_id."'"; 
        $grid_count = (int)$readConnection->fetchOne($grid_count_srg);

        if ($grid_count > 0)
        {
          exit;
        }


        $order_id_srg = "select t1.entity_id from sales_flat_order as t1 where t1.increment_id = '".$increment_id."'";


        $order_id = $readConnection->fetchOne($order_id_srg);
        $order = Mage::getModel('sales/order')->load($order_id);

        $subtotal                   = $order->getSubtotal();
        $subtotal_incl_tax          = $order->getSubtotalInclTax();
        $base_subtotal_incl_tax     = $order->getBaseSubtotalInclTax();  
        $discount_description       = $order->getDiscountDescription(); 

        $coupon_code                = $order->getCouponCode();
        $base_subtotal              = $order->getBaseSubtotal();
        $grand_total                = $order->getGrandTotal();
        $base_grand_total           = $order->getBaseGrandTotal();
        $shipping_amount            = $order->getShippingAmount();
        $shipping_tax_amount        = $order->getShippingTaxAmount();
        $base_shipping_tax_amount   = $order->getBaseShippingTaxAmount();
        $base_shipping_amount       = $order->getBaseShippingAmount();
        $shipping_description       = $order->getShippingDescription();
        $state                      = $order->getState();
        $status                     = $order->getStatus();
        $base_tax_amount            = $order->getBaseTaxAmount();
        $tax_amount                 = $order->getTaxAmount();
        $email                      = $order->getEmail();
        $shipping_incl_tax          = $order->getShippingInclTax();
        $base_shipping_incl_tax     = $order->getBaseShippingInclTax();
        $total_qty_ordered          = $order->getTotalQtyOrdered();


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
          $billing_address_region    = set_empty_if_null($billing_address["region"]);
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
          $shipping_address_region      = set_empty_if_null($shipping_address["region"]);
          $shipping_address_region_id   = set_empty_if_null($shipping_address["region_id"]);
          $shipping_address_street      = set_empty_if_null(trim($shipping_address["street"]));
          $shipping_address_id          = set_empty_if_null($shipping_address["entity_id"]); 

        //Create sales quote object
        $quote = Mage::getModel('sales/quote')->setStoreId(15);

        //Customer information
        $customerEmail = "info@snellermedia.nl";

        $billing_address_id = "";
        $billing_address_firstname = "Snellermedia";
        $billing_address_lastname = "B.V.";
        $billing_address_company = "Snellermedia B.V.";
        $billing_address_telephone = "0857731968";
        $billing_address_street = "Ondiep-zuidzijde 6";
        $billing_address_city = "UTRECHT";
        $billing_address_country_id = "NL";
        $billing_address_postcode = "3551 BW";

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
                '1' => '' // optional
            ),
            'city' => $billing_address_city,
            'country_id' => $billing_address_country_id, // country code
            'region' => $billing_address_region,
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
                '1' => '' // optional
            ),
            'city' => $shipping_address_city,
            'country_id' => $shipping_address_country_id, // country code
            'region' => $shipping_address_region,
            'region_id' => $shipping_address_region_id,
            'postcode' => $shipping_address_postcode,
            'telephone' => $shipping_address_telephone,
            'fax' => '',
            'save_in_address_book' => 1
        );

        //Check whether the customer already registered or not
        $customer = Mage::getModel('customer/customer')->setWebsiteId($website->getId())->loadByEmail($customerEmail);



        //Assign the customer to quote
        $quote->assignCustomer($customer);

        //Set currency for the quote
        $quote->setCurrency(Mage::app()->getStore()->getBaseCurrencyCode());




        //Add products to quote

        $product_srg = "SELECT * from sales_flat_order_item 
                          where order_id = (select entity_id from sales_flat_order where increment_id = '".$increment_id."')";

        $products = $readConnection->fetchAll($product_srg);

        foreach ($products as $productt)
        {
            $item_id = $productt["item_id"];

            $product = Mage::getModel('catalog/product')->load(957);
              $params = array(
                'product_id' => 957,
                'qty' => $item_id
            );
              $request = new Varien_Object();
              $request->setData($params);
              $quote->addProduct($product, $request);
        }




        //$quote->save();



        //Add billing address to quote
        $billingAddressData = $quote->getBillingAddress()->addData($billingAddress);

        //Add shipping address to quote
        $shippingAddressData = $quote->getShippingAddress()->addData($shippingAddress);

        //Collect shipping rates on quote
        $shippingAddressData->setCollectShippingRates(true)->collectShippingRates();

        //Set shipping method and payment method on the quote
        $shippingAddressData->setShippingMethod('flatrate_flatrate')->setPaymentMethod('banktransfer'); //Shipping is flatrate for this example

        //Set payment method for the quote
        $quote->getPayment()->importData(array('method' => 'banktransfer')); //Payment is check and money order for this example

        try {
            //Collect totals & save quote
            $quote->collectTotals()->save();

            //Create order from quote
            $service = Mage::getModel('sales/service_quote', $quote);
            $service->submitAll();
            $increment_id2 = $service->getOrder()->getRealOrderId();

            echo 'Order Id: ' .$increment_id2. ' has been successfully created.';

            $order_id2 = $readConnection->fetchOne("select entity_id from sales_flat_order where increment_id = '".$increment_id2."'");

            foreach ($products as $productt)
            {
                $quote_item_id                = $productt["quote_item_id"];
                $item_id                      = $productt["item_id"];
                $sku                          = $productt["sku"];
                $product_type                 = $productt["product_type"];
                $product_options              = $productt["product_options"];
                $qty_backordered              = $productt["qty_backordered"];
                $total_qty_ordered            = $productt["total_qty_ordered"];
                $qty_ordered                  = $productt["qty_ordered"];
                $name                         = $productt["name"];
                $price                        = $productt["price"];
                $base_price                   = $productt["base_price"];
                $original_price               = $productt["original_price"];
                $base_original_price          = $productt["base_original_price"];
                $row_weight                   = $productt["row_weight"];
                $price_incl_tax               = $productt["price_incl_tax"];
                $base_price_incl_tax          = $productt["base_price_incl_tax"];
                $product_tax_amount           = $productt["tax_amount"];
                $product_base_tax_amount      = $productt["base_tax_amount"];
                $product_tax_percent          = $productt["tax_percent"];
                $product_discount_amount      = $productt["discount_amount"];
                $product_base_discount_amount = $productt["base_discount_amount"];
                $product_discount_percent     = $productt["discount_percent"];
                $product_row_total            = $productt["row_total"];
                $product_base_row_total       = $productt["base_row_total"];

                $update_srg = "update sales_flat_order_item 
                      set sku = '".$sku."',
                          product_type                  = '".$product_type."',
                          product_options               = '".$product_options."',
                          qty_backordered               = '".$qty_backordered."',

                          qty_ordered                   = '".$qty_ordered."',
                          name                          = '".$name."', 
                          price                         = '".$price."',
                          base_price                    = '".$base_price."',
                          original_price                = '".$original_price."',
                          base_original_price           = '".$base_original_price."',
                          row_weight                    = '".$row_weight."',
                          price_incl_tax                = '".$price_incl_tax."',
                          base_price_incl_tax           = '".$base_price_incl_tax."',
                          tax_amount                    = '".$product_tax_amount."',
                          base_tax_amount               =  '".$product_base_tax_amount."',
                          tax_percent                   = '".$product_tax_percent."',
                          discount_amount               = '".$product_discount_amount."',
                          base_discount_amount          = '".$product_base_discount_amount."',
                          discount_percent              = '".$product_discount_percent."',
                          row_total                     = '".$product_row_total."',
                          base_row_total                = '".$product_base_row_total."',
                          it_id                         = ".$quote_item_id." 


                where order_id = ".$order_id2." and qty_ordered = ".$item_id;
                $writeConnection->query($update_srg);


            }

            $order3 = Mage::getModel('sales/order')->load($order_id2);

            $order3->setShippingAmount($shipping_amount);
            $order3->setBaseShippingAmount($base_shipping_amount);

            //Apply Discount
            $order3->setBaseDiscountAmount($base_discount_amount);
            $order3->setDiscountAmount($discount_amount);

            //Apply Tax
            $order->setBaseTaxAmount($base_tax_amount);
            $order->setTaxAmount($tax_amount);

            $order3->setSubtotal($subtotal)      
            ->setBaseSubtotal($base_subtotal)  
            ->setGrandTotal($grand_total)      
            ->setBaseGrandTotal($base_grand_total)
            ->setShippingTaxAmount($shipping_tax_amount)      
            ->setBaseShippingTaxAmount($base_shipping_tax_amount)      
            //->setBaseToGlobalRate($base_to_global_rate)      
            //->setBaseToOrderRate($base_to_order_rate)      
            //->setStoreToBaseRate($store_to_base_rate)      
           // ->setStoreToOrderRate($store_to_order_rate)      
            ->setSubtotalInclTax($subtotal_incl_tax)      
            ->setBaseSubtotalInclTax($base_subtotal_incl_tax)      
            ->setCouponCode($coupon_code) 
            ->setDiscountDescription($discount_description) 
            ->setShippingInclTax($shipping_incl_tax) 
            ->setBaseShippingInclTax($base_shipping_incl_tax) 
            ->setTotalQtyOrdered($total_qty_ordered);

          $order3->save();


             $update_srg = "update sales_flat_order_grid set childstore_order_id = '".$increment_id."' where increment_id = '".$increment_id2."'";
             $writeConnection->query($update_srg); 

             $customer_note = $readConnection->fetchOne("SELECT customer_note FROM sales_flat_order WHERE increment_id = '".$increment_id."'"); 
             $update_customer_note_srg = "update sales_flat_order set customer_note = '".$customer_note."',gomage_checkout_customer_comment = '".$customer_note."' where increment_id = '".$increment_id2."'"; 
             $writeConnection->query($update_customer_note_srg);


            $ref_no = $readConnection->fetchOne("SELECT ref_no FROM sales_flat_order_grid where increment_id = '".$increment_id."'");
            $refno_update_srg = "update sales_flat_order_grid set ref_no = '".$ref_no."' where  increment_id = '".$increment_id2."'";

            $writeConnection->query($refno_update_srg);


            $delete_srg = "delete from infogratic_uploadfilelist where order_id2 = '".$increment_id2."'";
            $writeConnection->query($delete_srg);


            $files_srg = "select * from infogratic_uploadfilelist where order_id2 = '".$increment_id."'";
            $files = $readConnection->fetchAll($files_srg);

            $insert_srg = "INSERT INTO infogratic_uploadfilelist (`order_id`,
        `quote_id`,
        `file_link`,
        `space_file_link`,
        `thumbnail_file_link`,
        `big_file_link`,
        `status`,
        `order_id2`,
        `download_file_link`,
        `download_thumbnail_link`,
        `print_time`,
        `nocreditlimit`,
        `pendingpayment`,
        `customerdidntupload`,
        `wewilldesign`,
        `waitingforfile`,
        `fileisnotgood`,
        `checkforfile`,
        `printed`,
        `confection`,
        `packaging`,
        `delivery`,
        `deliveredtologistic`,
        `completed`,
        `cancel`,
        `return`,
        `file_name`,
        `mail_send_time`,
        `error_message`,
        `serialized`,
        `serialized2`,
        `note`,
        `local_link`,
        `download_local_link`,
        `uzanti1`,
        `uzanti2`,
        `file_qty`,
        `type_qty`,
        `fname`,
        `file_size`,
        `pms_textarea`,
        `pms_case`)
        SELECT `order_id`,
        `quote_id`,
        `file_link`,
        `space_file_link`,
        `thumbnail_file_link`,
        `big_file_link`,
        `status`,
        '".$increment_id2."' AS order_id2,
        `download_file_link`,
        `download_thumbnail_link`,
        `print_time`,
        `nocreditlimit`,
        `pendingpayment`,
        `customerdidntupload`,
        `wewilldesign`,
        `waitingforfile`,
        `fileisnotgood`,
        `checkforfile`,
        `printed`,
        `confection`,
        `packaging`,
        `delivery`,
        `deliveredtologistic`,
        `completed`,
        `cancel`,
        `return`,
        `file_name`,
        `mail_send_time`,
        `error_message`,
        `serialized`,
        `serialized2`,
        `note`,
        `local_link`,
        `download_local_link`,
        `uzanti1`,
        `uzanti2`,
        `file_qty`,
        `type_qty`,
        `fname`,
        `file_size`,
        `pms_textarea`,
        `pms_case`
         FROM infogratic_uploadfilelist WHERE order_id2 = '".$increment_id."'";

            $writeConnection->query($insert_srg);


            $quote_items = $readConnection->fetchAll("SELECT quote_item_id,it_id FROM sales_flat_order_item WHERE order_id = (SELECT entity_id FROM sales_flat_order WHERE increment_id = '".$increment_id2."')");

            foreach ($quote_items as $quote_item)
            {
                $quote_item_id  = $quote_item["quote_item_id"];
                $it_id          = $quote_item["it_id"];

                $update_srg = "update infogratic_uploadfilelist set quote_id = ".$quote_item_id." where quote_id = ".$it_id." and order_id2 = '".$increment_id2."'";

                $writeConnection->query($update_srg);
            }

            $files = $readConnection->fetchAll("select * from infogratic_uploadfilelist where order_id2 = '".$increment_id2."'");
            foreach ($files as $fil)
            {
                $fname                = $fil["fname"];
                $id                   = $fil["id"];
                $thumbnail_file_link  = $fil["thumbnail_file_link"]; 

                $thumbnail_file_link = str_replace("https://ttrepro.nl/media/customer_thumbnail/","https://upandconverts.com/media/customer_thumbnail/snellermedia/",$thumbnail_file_link);

                $file_link = $fil["file_link"];

                $file_link = str_replace("/pdfdownload/","/pdfdownload/snellermedia/",$file_link);

                $fname = str_replace("|".$increment_id."_","|".$increment_id2."_","|".$fname);
                $fname = str_replace("|","",$fname);

                $update_srg = "update infogratic_uploadfilelist set fname = '".$fname."',thumbnail_file_link = '".$thumbnail_file_link."',file_link = '".$file_link."' where id = ".$id." and order_id2 = '".$increment_id2."'";
                $writeConnection->query($update_srg); 

            }





        } catch (Exception $e) {
            echo $e->getMessage();
            Mage::logException($e);
        }
}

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