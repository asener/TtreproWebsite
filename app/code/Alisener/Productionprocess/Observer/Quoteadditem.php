<?php
namespace Alisener\Productionprocess\Observer;

class Quoteadditem implements \Magento\Framework\Event\ObserverInterface
{
  public function execute(\Magento\Framework\Event\Observer $observer)
  {
     //$order= $observer->getData('order');
	 //$order->doSomething();
	
	/*$writer = new \Zend\Log\Writer\Stream(BP . '/var/log/quote_add_item.log');
	$logger = new \Zend\Log\Logger();
	$logger->addWriter($writer);

	$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
	$cart = $objectManager->get('\Magento\Checkout\Model\Cart');

	$quote = $cart->getQuote();
// This will return the current quote
	$quoteId = $quote->getId();
	$logger->info($quoteId);

	$params = "m=getcartprice&site=ttrepro&cart_id=".$quoteId;
	$link   = "https://api.ttrepro.nl/code/getcartpricem2/calculate_cart.php";


$logger->info($params);
$logger->info($link);
	
	$snc = $this->post_data($link,$params);*/
	//$logger->info($snc);
	 
     return $this;
  }
  private function post_data($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);

    return $server_output;
}
}