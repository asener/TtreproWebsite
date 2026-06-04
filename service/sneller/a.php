<?php
require_once '../../app/Mage.php';
umask(0);
Mage::app('');
 
  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

  $inc = "1000004175";
  $orderId = $readConnection->fetchOne("select entity_id from sales_flat_order where increment_id = '".$inc."'");
    
  $store_id = 15;
  $order2 = Mage::getModel('sales/order')->load($orderId); 


    $shipping_method          = $order2->getShippingMethod();
    $shpping_description      = $order2->getShippingDescription();
    $subtotal                 = $order2->getSubtotal();  
    $base_subtotal            = $order2->getBaseSubtotal();  
    $grand_total              = $order2->getGrandTotal();      
    $base_grand_total         = $order2->getBaseGrandTotal();
    $shipping_tax_amount      = $order2->getShippingTaxAmount();      
    $base_shipping_tax_amount = $order2->getBaseShippingTaxAmount();      
    $base_to_global_rate      = $order2->getBaseToGlobalRate();      
    $base_to_order_rate       = $order2->getBaseToOrderRate();      
    $store_to_base_rate       = $order2->getStoreToBaseRate();      
    $store_to_order_rate      = $order2->getStoreToOrderRate();      
    $subtotal_incl_tax        = $order2->getSubtotalInclTax();      
    $base_subtotal_incl_tax   = $order2->getBaseSubtotalInclTax();      
    $coupon_code              = $order2->getCouponCode(); 
    $discount_description     = $order2->getDiscountDescription(); 
    $shipping_incl_tax        = $order2->getShippingInclTax(); 
    $base_shipping_incl_tax   = $order2->getBaseShippingInclTax(); 
    $total_qty_ordered        = $order2->getTotalQtyOrdered();
    $remote_ip                = $order2->getRemoteIp();

    $shipping_amount          = $order2->getShippingAmount();
    $base_shipping_amount     = $order2->getBaseShippingAmount();

    //Apply Discount
    $base_discount_amount     = $order2->getBaseDiscountAmount();
    $discount_amount          = $order2->getDiscountAmount();

    //Apply Tax
    $base_tax_amount          = $order2->getBaseTaxAmount();
    $tax_amount               = $order2->getTaxAmount();


    $order_status             = $order2->getStatus();
    $hold_before_state        = $order2->getHoldBeforeState();
    $hold_before_status       = $order2->getHoldBeforeStatus();
    $is_virtual               = $order2->getIsVirtual();
    $base_currency_code       = $order2->getBaseCurrencyCode();
    $store_currency_code      = $order2->getStoreCurrencyCode();
    $global_currency_code     = $order2->getGlobalCurrencyCode();
    $order_currency_code      = $order2->getOrderCurrencyCode();

    // Set Customer data          
    $customer_email           = $order2->getCustomerEmail();
    $customer_firstname       = $order2->getCustomerFirstname();
    $customer_lastname        = $order2->getCustomerLastname();
    $customer_is_guest        = $order2->getCustomerIsGuest();
    $customer_group_id        = $order2->getCustomerGroupId(); 



    $transaction = Mage::getSingleton('core/resource_transaction');

    $order = Mage::getModel('sales/order')
                //->setIncrementId('increment_id')
                ->setStoreId($store_id)
                ->setStatus($order_status)
                ->setHoldBeforeState($hold_before_state)
                ->setHoldBeforeStatus($hold_before_status)
                ->setIsVirtual($is_virtual)
                ->setBaseCurrencyCode('EUR')
                ->setStoreCurrencyCode('EUR')
                ->setGlobalCurrencyCode('EUR')
                ->setOrderCurrencyCode('EUR');

    // Set Customer data          
    $order->setCustomerEmail($customer_email)
            ->setCustomerFirstname($customer_firstname)
            ->setCustomerLastname($customer_lastname)
            ->setCustomerId("5278")
            ->setCustomerIsGuest($customer_is_guest)
            ->setCustomerGroupId($customer_group_id);    


  $billing_address  = $order2->getBillingAddress()->getData();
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


  $shipping_address             = $order2->getShippingAddress()->getData();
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




    // Set Billing Address
    $billingAddress = Mage::getModel('sales/order_address')
        ->setStoreId($store_id)
        ->setAddressType(Mage_Sales_Model_Quote_Address::TYPE_BILLING)
        //->setCustomerAddressId('customer_address_id')
        ->setPrefix($billing_address_prefix)
        ->setFirstname($billing_address_firstname)
        //->setMiddlename('middlename')
        ->setLastname($billing_address_lastname)
        //->setSuffix('suffix')
        ->setCompany($billing_address_company)
        ->setStreet($billing_address_street)
        ->setCity($billing_address_city)
        ->setCountryId($billing_address_country_id)
        ->setRegion($billing_address_region)
        ->setPostcode($billing_address_postcode)
        ->setTelephone($billing_address_telephone);
        //->setFax('fax');

    $order->setBillingAddress($billingAddress);

    // Set Shipping Address
    $shippingAddress = Mage::getModel('sales/order_address')
        ->setStoreId($store_id)
        ->setAddressType(Mage_Sales_Model_Quote_Address::TYPE_SHIPPING)
        //->setCustomerAddressId('customer_address_id')
        ->setPrefix($shipping_address_prefix)
        ->setFirstname($shipping_address_firstname)
        //->setMiddlename('middlename')
        ->setLastname($shipping_address_lastname)
        //->setSuffix('suffix')
        ->setCompany($shipping_address_company)
        ->setStreet($shipping_address_street)
        ->setCity($shipping_address_city)
        ->setCountry_id($shipping_address_country_id)
        ->setRegion($shipping_address_region)
        ->setPostcode($shipping_address_postcode)
        ->setTelephone($shipping_address_telephone);
        //->setFax('fax') ;

    if(!'is_virtual'){
    $order->setShippingAddress($shippingAddress)
    ->setShippingMethod($shipping_method)
    ->setShippingDescription($shipping_description);
    }   

    // payment method 
    $orderPayment = Mage::getModel('sales/order_payment')
    ->setStoreId($store_id)
    //->setCustomerPaymentId(0)
    ->setMethod('banktransfer')
    ->setPoNumber(' - ');
    $order->setPayment($orderPayment);

    $order_items_srg = "SELECT * FROM sales_flat_order_item WHERE order_id = ".$orderId;
    $order_items = $readConnection->fetchAll($order_items_srg);


    foreach ($order_items as $order_item)
    {   
        $sku                          = $order_item["sku"];
        $product_type                 = $order_item["product_type"];
        $product_options              = $order_item["product_options"];
        $qty_backordered              = $order_item["qty_backordered"];
        $total_qty_ordered            = $order_item["total_qty_ordered"];
        $qty_ordered                  = $order_item["qty_ordered"];
        $name                         = $order_item["name"];
        $price                        = $order_item["price"];
        $base_price                   = $order_item["base_price"];
        $original_price               = $order_item["original_price"];
        $base_original_price          = $order_item["base_original_price"];
        $row_weight                   = $order_item["row_weight"];
        $price_incl_tax               = $order_item["price_incl_tax"];
        $base_price_incl_tax          = $order_item["base_price_incl_tax"];
        $product_tax_amount           = $order_item["tax_amount"];
        $product_base_tax_amount      = $order_item["base_tax_amount"];
        $product_tax_percent          = $order_item["tax_percent"];
        $product_discount_amount      = $order_item["discount_amount"];
        $product_base_discount_amount = $order_item["base_discount_amount"];
        $product_discount_percent     = $order_item["discount_percent"];
        $product_row_total            = $order_item["row_total"];
        $product_base_row_total       = $order_item["base_row_total"];
      
        $orderItem = Mage::getModel('sales/order_item')
            ->setStoreId($store_id)
            ->setQuoteItemId(0)
            ->setQuoteParentItemId(NULL)
            ->setSku($sku) 
            ->setProductType($product_type)
            //->setProductOptions($product_options)
            ->setQtyBackordered($qty_backordered)
            ->setTotalQtyOrdered($total_qty_ordered)
            ->setQtyOrdered($qty_ordered)
            ->setName($name)
            ->setPrice($price)
            ->setBasePrice($base_price)
            ->setOriginalPrice($original_price)
            ->setBaseOriginalPrice($base_original_price)
            ->setRowWeight($row_weight)
            ->setPriceInclTax($price_incl_tax)
            ->setBasePriceInclTax($base_price_incl_tax)
            ->setTaxAmount($product_tax_amount)
            ->setBaseTaxAmount($product_base_tax_amount)
            ->setTaxPercent($product_tax_percent)
            ->setDiscountAmount($product_discount_amount)
            ->setBaseDiscountAmount($product_base_discount_amount)
            ->setDiscountPercent($product_discount_percent)
            ->setRowTotal($product_row_total)
            ->setBaseRowTotal($product_base_row_total);

    $order->addItem($orderItem);
    }

    


    $order->setShippingAmount($shipping_amount);
    $order->setBaseShippingAmount($base_shipping_amount);

    //Apply Discount
    $order->setBaseDiscountAmount($base_discount_amount);
    $order->setDiscountAmount($discount_amount);

    //Apply Tax
    $order->setBaseTaxAmount($base_tax_amount);
    $order->setTaxAmount($tax_amount);

    $order->setSubtotal($subtotal)      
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
    //->setCouponCode($coupon_code) 
    ->setDiscountDescription($discount_description) 
    ->setShippingInclTax($shipping_incl_tax) 
    ->setBaseShippingInclTax($base_shipping_incl_tax) 
    ->setTotalQtyOrdered($total_qty_ordered);
    //->setRemoteIp($remote_ip);

    $transaction->addObject($order);
    $transaction->addCommitCallback(array($order, 'place'));
    $transaction->addCommitCallback(array($order, 'save'));

    $transaction->save();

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