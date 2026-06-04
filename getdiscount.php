<?php

sleep(3);
/**
 * External PHP script to get cart discount amount from Magento 2
 * Usage: php get_cart_discount.php --cart-id=123
 */

require __DIR__ . '/app/bootstrap.php'; // Path to Magento's bootstrap.php

use Magento\Framework\App\Bootstrap;
use Magento\Quote\Model\QuoteFactory;
use Magento\Quote\Model\QuoteRepository;

try {
    // Initialize Magento
    $bootstrap = Bootstrap::create(BP, $_SERVER);
    $objectManager = $bootstrap->getObjectManager();
    $state = $objectManager->get('Magento\Framework\App\State');
    $state->setAreaCode('frontend');

 
    $cartId = (int)$_POST["cid"];
    
    // Get the cart
    $quoteRepository = $objectManager->get(QuoteRepository::class);
    $quote = $quoteRepository->get($cartId);
    
    // Get totals including discount
    $quote->collectTotals();
    $totals = $quote->getTotals();
    
    $shippingAddress = $quote->getShippingAddress();
    $shippingAddress->setCollectShippingRates(true)
                   ->collectShippingRates()
                   ->save();
    
    // İndirim tutarını mutlak değer olarak al
    $discountAmount = abs($shippingAddress->getDiscountAmount());
    
    
    // Özel indirim kontrolü
    //$discountAmount = $quote->getShippingAddress()->getDiscountAmount();
    
    $out = [];
    $out["stat"] = "ok";
    $out["amount"] = $discountAmount;
    echo json_encode($out);
    

    
} 
catch (Exception $e) 
{
    $out = [];
    $out["stat"] = "fail";
    $out["msg"] = $e->getMessage();
    echo json_encode($out);
    
}