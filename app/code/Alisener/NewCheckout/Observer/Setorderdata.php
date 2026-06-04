<?php

namespace Alisener\NewCheckout\Observer;

class Setorderdata implements \Magento\Framework\Event\ObserverInterface
{
    private $orderRepository;

    public function __construct(
   \Magento\Sales\Model\OrderRepository $orderRepository
   ) {

       $this->orderRepository = $orderRepository;
    }
    
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        //$orderIds = $observer->getEvent()->getOrderIds();
        //$lastorderId = $orderIds[0];
        
        
      
        
        //file_put_contents("sx.txt","oorder id :".$lastorderId);
        //exit;
      /*  
        $link = "https://ttrepro.nl/set_order_data.php";
        $post_data = "a=1";
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL,$link);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $server_output = curl_exec($ch);
    
        curl_close ($ch);
    
        return $server_output;*/
    }
    
    
    
    
}