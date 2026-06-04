<?php
namespace Alisener\Productionprocess\Observer;

class Cartsaveafter implements \Magento\Framework\Event\ObserverInterface
{
  public function execute(\Magento\Framework\Event\Observer $observer)
  {
     //$order= $observer->getData('order');
	 //$order->doSomething();

	/*$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
	$cart = $objectManager->get('\Magento\Checkout\Model\Cart');

	$quote = $cart->getQuote();
	$quoteId = $quote->getId();

  $params = "m=calculatecart2&site=ttrepro&cart_id=".$quoteId;
	$link   = "https://".$_SERVER['SERVER_NAME']."/code/productionprocess/getdat.php";
	$snc = $this->post_data($link,$params);*/



  //$params2 = "m=stepaymentp&site=ttrepro&cart_id= ".$quoteId;
  //$snc = $this->post_data($link,$params2);

	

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