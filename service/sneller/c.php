<?php

require_once '../../app/Mage.php';
umask(0);
Mage::app('');


$transaction = Mage::getSingleton('core/resource_transaction');

    $order = Mage::getModel('sales/order')->setStoreId(15);

    $increment_id = "1000004175";
    $order2       = 

    // Set Customer data          
    $order->setCustomerEmail('asenersneller@gmail.com')
    ->setCustomerFirstname('Ali')
    ->setCustomerLastname('customer_lasttname')
    ->setCustomerIsGuest(1)
    ->setCustomerGroupId(0);    


    // Set Billing Address
    $billingAddress = Mage::getModel('sales/order_address')
        ->setStoreId(15)
        ->setAddressType(Mage_Sales_Model_Quote_Address::TYPE_BILLING)
        ->setCustomerAddressId('customer_address_id')
        ->setPrefix('prefix')
        ->setFirstname('firstname')
        ->setMiddlename('middlename')
        ->setLastname('lastname')
        ->setSuffix('suffix')
        ->setCompany('company')
        ->setStreet('street')
        ->setCity('city')
        ->setCountryId('country_id')
        ->setRegion('region')
        ->setPostcode('postcode')
        ->setTelephone('telephone');

    $order->setBillingAddress($billingAddress);

    // Set Shipping Address
    $shippingAddress = Mage::getModel('sales/order_address')
        ->setStoreId(15)
        ->setAddressType(Mage_Sales_Model_Quote_Address::TYPE_SHIPPING)
        ->setCustomerAddressId('customer_address_id')
        ->setPrefix('prefix')
        ->setFirstname('firstname')
        ->setMiddlename('middlename')
        ->setLastname('lastname')
        ->setSuffix('suffix')
        ->setCompany('company')
        ->setStreet('street')
        ->setCity('city')
        ->setCountry_id('country_id')
        ->setRegion('region')
        ->setPostcode('postcode')
        ->setTelephone('telephone') ;

    if(!'is_virtual'){
    $order->setShippingAddress($shippingAddress)
    ->setShippingMethod('shipping_method')
    ->setShippingDescription('shipping_method');
    }   

    // payement method 
    $orderPayment = Mage::getModel('sales/order_payment')
    ->setStoreId(15)
    ->setCustomerPaymentId(0)
    ->setMethod('checkmo')
    ->setPoNumber(' - ');
    $order->setPayment($orderPayment);

    $orderItem = Mage::getModel('sales/order_item')
            ->setStoreId(15)
            ->setQuoteItemId(0)
            ->setQuoteParentItemId(NULL)
            ->setSku('product_sku') 
            ->setProductType('product_type')
            ->setProductOptions(unserialize('product_option'))
            ->setQtyBackordered(NULL)
            ->setTotalQtyOrdered('qty_ordered')
            ->setQtyOrdered('qty_ordered')
            ->setName('product_name')
            ->setPrice('original_price')
            ->setBasePrice('base_original_price')
            ->setOriginalPrice('original_price')
            ->setBaseOriginalPrice('base_original_price')
            ->setRowWeight('row_weight')
            ->setPriceInclTax('price_incl_tax')
            ->setBasePriceInclTax('base_price_incl_tax')
            ->setTaxAmount('product_tax_amount')
            ->setBaseTaxAmount('product_base_tax_amount')
            ->setTaxPercent('product_tax_percent')
            ->setDiscountAmount('product_discount')
            ->setBaseDiscountAmount('product_base_discount')
            ->setDiscountPercent('product_discount_percent')
            ->setRowTotal('row_total')
            ->setBaseRowTotal('base_row_total');

    $order->addItem($orderItem);


    $order->setShippingAmount('shipping_amount');
    $order->setBaseShippingAmount('base_shipping_amount');

    //Apply Discount
    $order->setBaseDiscountAmount('base_discount_amount');
    $order->setDiscountAmount('discount_amount');

    //Apply Tax
    $order->setBaseTaxAmount('base_tax_amount');
    $order->setTaxAmount('tax_amount');

    $order->setSubtotal('subtotal')      
    ->setBaseSubtotal('base_subtotal')  
    ->setGrandTotal('grand_total')      
    ->setBaseGrandTotal('base_grand_total')
    ->setShippingTaxAmount('shipping_tax_amount')      
    ->setBaseShippingTaxAmount('base_shipping_tax_amount')      
    ->setBaseToGlobalRate('base_to_global_rate')      
    ->setBaseToOrderRate('base_to_order_rate')      
    ->setStoreToBaseRate('store_to_base_rate')      
    ->setStoreToOrderRate('store_to_order_rate')      
    ->setSubtotalInclTax('subtotal_incl_tax')      
    ->setBaseSubtotalInclTax('base_subtotal_incl_tax')      
    ->setCouponCode('coupon_code') 
    ->setDiscountDescription('coupon_code') 
    ->setShippingInclTax('shipping_incl_tax') 
    ->setBaseShippingInclTax('base_shipping_incl_tax') 
    ->setTotalQtyOrdered('total_qty_ordered')
    ->setRemoteIp('remote_ip');

    $transaction->addObject($order);
    $transaction->addCommitCallback(array($order, 'place'));
    $transaction->addCommitCallback(array($order, 'save'));

    $transaction->save();


?>