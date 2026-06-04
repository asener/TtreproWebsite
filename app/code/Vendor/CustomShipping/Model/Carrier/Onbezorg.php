<?php

namespace Vendor\Customshipping\Model\Carrier;

use Magento\Quote\Model\Quote\Address\RateRequest;
use Magento\Shipping\Model\Carrier\AbstractCarrier;
use Magento\Shipping\Model\Carrier\CarrierInterface;

/**
 * Custom shipping model
 */
class Onbezorg extends AbstractCarrier implements CarrierInterface
{
    /**
     * @var string
     */
    protected $_code = 'onbezorg';

    /**
     * @var bool
     */
    protected $_isFixed = true;

    /**
     * @var \Magento\Shipping\Model\Rate\ResultFactory
     */
    private $rateResultFactory;

    /**
     * @var \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory
     */
    private $rateMethodFactory;

    /**
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     * @param \Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory $rateErrorFactory
     * @param \Psr\Log\LoggerInterface $logger
     * @param \Magento\Shipping\Model\Rate\ResultFactory $rateResultFactory
     * @param \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory $rateMethodFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\ObjectManagerInterface $objectmanager,
        \Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory $rateErrorFactory,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Shipping\Model\Rate\ResultFactory $rateResultFactory,
        \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory $rateMethodFactory,
        array $data = []
    ) {
        parent::__construct($scopeConfig, $rateErrorFactory, $logger, $data);
        $this->_objectManager = $objectmanager;
        $this->rateResultFactory = $rateResultFactory;
        $this->rateMethodFactory = $rateMethodFactory;
    }

    /**
     * Custom Shipping Rates Collector
     *
     * @param RateRequest $request
     * @return \Magento\Shipping\Model\Rate\Result|bool
     */
    public function collectRates(RateRequest $request)
    {
        if (!$this->getConfigFlag('active')) {
            return false;
        }

        /** @var \Magento\Shipping\Model\Rate\Result $result */
        $result = $this->rateResultFactory->create();

        /** @var \Magento\Quote\Model\Quote\Address\RateResult\Method $method */
        $method = $this->rateMethodFactory->create();

        $method->setCarrier($this->_code);
        $method->setCarrierTitle($this->getConfigData('title'));

        $method->setMethod($this->_code);
        $method->setMethodTitle($this->getConfigData('name'));

        $shippingCost = (float)$this->getConfigData('shipping_cost');

        /*$cart = $this->_objectManager->get('\Magento\Checkout\Model\Cart'); 
        $cart_id=$cart->getQuote()->getId();
        
     
        
        $link = "https://".$_SERVER['SERVER_NAME']."/code/productionprocess/getdat.php"; 
        $post_data = "m=getcalculatecartshippinfee&cid=".$cart_id;
        $resultt = $this->post_data($link,$post_data);
        file_put_contents("result100.txt",$resultt.PHP_EOL.PHP_EOL,FILE_APPEND);
    
        $j = 0;
        
        if ($resultt)
        {
            $result_arrayy = json_decode($resultt,true);
            $result_arrayy = $result_arrayy["data"];
            
            if ($result_arrayy){
            file_put_contents("result100.txt",json_encode($result_arrayy).PHP_EOL.PHP_EOL,FILE_APPEND);
            
            
            $count_array = count($result_arrayy);
            file_put_contents("result10.txt",$count_array.PHP_EOL.PHP_EOL,FILE_APPEND);
            
            $shipping_price = 0;
            
            if (count($result_arrayy) > 0)
            {
               foreach($result_arrayy as $result_array)
               {
                   file_put_contents("result10.txt",json_encode($result_array).PHP_EOL.PHP_EOL,FILE_APPEND);
                   if (array_key_exists("data",$result_array))
                   {
                       $data =  $result_array["data"];
                       
                       
                       file_put_contents("result10.txt",json_encode($data).PHP_EOL.PHP_EOL,FILE_APPEND);
                      
                       
                       if (array_key_exists("status",$data))
                       {
                           
                           $status = $data["status"];
                           
                           file_put_contents("result10.txt",$status.PHP_EOL.PHP_EOL,FILE_APPEND);
                           if ($status == "ok")
                           {
                               if (array_key_exists("prices",$data))
                               {
                                   $prices = $data["prices"];
                                   
                                   file_put_contents("result10.txt",json_encode($prices).PHP_EOL.PHP_EOL,FILE_APPEND);
                                   foreach ($prices as $price)
                                   {
                                       
                                       if (array_key_exists("deliveries",$price))
                                       {
                                           $deliveries = $price["deliveries"];
                                            foreach ($deliveries as $delivery)
                                            {
                                                $shipping_method_api_code = $delivery["shipping_method_api_code"];
                                                
                                                if ($shipping_method_api_code == "onbezorgd-standard")
                                                {
                                                    $shipping_price = (float)$delivery["prices"]["purchase_price"];
                                                    $j = $j + 1;
                                                }
                                            }
                                       }
                                       
                                   }
                               }
                           }
                           
                           
                           
                           
                       }
                       
                   }
                   
                   
                   
                   
               } 
               
            }
        }
            if ($j > 0 )
            {
                $method->setPrice($shipping_price);
                $method->setCost($shipping_price);
                $result->append($method);
            }
            
            
        }
        if ($j == 0 )
        {
            $method->setPrice(199);
            $method->setCost(199);
            $result->append($method);
        }*/
        $method->setPrice(99);
        $method->setCost(99);
        $result->append($method);

        return $result;
    }

    /**
     * @return array
     */
    public function getAllowedMethods()
    {
        return [$this->_code => $this->getConfigData('name')];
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