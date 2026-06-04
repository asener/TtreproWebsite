<?php
namespace Alisener\Productionprocess\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\RequestInterface;
	
class Addproductafter implements ObserverInterface
{
	public function execute(\Magento\Framework\Event\Observer $observer)
	  {
	     //$order= $observer->getData('order');
		 //$order->doSomething();
	
	
	     return $this;
	}

}