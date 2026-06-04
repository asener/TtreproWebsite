<?php

namespace Alisener\Toeslag\Observer;

use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;

class AddFeeToOrderObserver implements ObserverInterface
{

    public function execute(\Magento\Framework\Event\Observer $observer)
    {

        $quote = $observer->getQuote();
		$order = $observer->getOrder();

		
        $CustomFeeToeslag       = $quote->getToeslag();
        $CustomFeeBaseToeslag   = $quote->getBaseToeslag();

        if ($CustomFeeToeslag&&$CustomFeeBaseToeslag) {

			$order->setData('toeslag', $CustomFeeToeslag);
			$order->setData('base_toeslag', $CustomFeeBaseToeslag);

        }


        return $this;

    }
}
