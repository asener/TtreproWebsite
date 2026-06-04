<?php

namespace Alisener\Neworderattribute\Observer;

use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;

class AddFeeToOrderObserver implements ObserverInterface
{

    public function execute(\Magento\Framework\Event\Observer $observer)
    {

        $quote = $observer->getQuote();
		$order = $observer->getOrder();
        
    
		
        
        
        
        
        $CustomFeeSoftwarepms = $quote->getSoftwarepms();
        $CustomFeeBaseSoftwarepms = $quote->getBaseSoftwarepms();
            
        $CustomFeeSoftwarepms = 15;
        $CustomFeeBaseSoftwarepms = 30;
        
        if ($CustomFeeSoftwarepms&&$CustomFeeBaseSoftwarepms) {

			$order->setData('softwarepms', $CustomFeeSoftwarepms);
			$order->setData('base_softwarepms', $CustomFeeBaseSoftwarepms);

        }

        $CustomFeeHardwarepms = $quote->getHardwarepms();
        $CustomFeeBaseHardwarepms = $quote->getBaseHardwarepms();

        if ($CustomFeeHardwarepms&&$CustomFeeBaseHardwarepms) {

			$order->setData('hardwarepms', $CustomFeeHardwarepms);
			$order->setData('base_hardwarepms', $CustomFeeBaseHardwarepms);

        }

        $CustomFeeExtrafee = $quote->getExtrafee();
        $CustomFeeBaseExtrafee = $quote->getBaseExtrafee();

        if ($CustomFeeExtrafee&&$CustomFeeBaseExtrafee) {

			$order->setData('extrafee', $CustomFeeExtrafee);
			$order->setData('base_extrafee', $CustomFeeBaseExtrafee);

        }


        return $this;

    }
}
