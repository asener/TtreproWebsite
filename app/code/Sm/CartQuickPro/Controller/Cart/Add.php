<?php
/**
 *
 * SM CartQuickPro - Version 1.5.0
 * Copyright (c) 2017 YouTech Company. All Rights Reserved.
 * @license - Copyrighted Commercial Software
 * Author: YouTech Company
 * Websites: http://www.magentech.com
 */
 
namespace Sm\CartQuickPro\Controller\Cart;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Checkout\Model\Cart as CustomerCart;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;

/**
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class Add extends \Magento\Checkout\Controller\Cart implements HttpPostActionInterface
{
    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

	/**
     * Object Manager instance
     *
     * @var \Magento\Framework\ObjectManagerInterface
     */
    protected $_objectManager;
	
    /**
     * @param \Magento\Framework\App\Action\Context $context
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     * @param \Magento\Checkout\Model\Session $checkoutSession
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param \Magento\Framework\Data\Form\FormKey\Validator $formKeyValidator
     * @param CustomerCart $cart
     * @param ProductRepositoryInterface $productRepository
     * @codeCoverageIgnore
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Data\Form\FormKey\Validator $formKeyValidator,
        CustomerCart $cart,
        ProductRepositoryInterface $productRepository
    ) {
        parent::__construct(
            $context,
            $scopeConfig,
            $checkoutSession,
            $storeManager,
            $formKeyValidator,
            $cart
        );
        $this->_objectManager = $context->getObjectManager();
        $this->productRepository = $productRepository;
    }

    /**
     * Initialize product instance from request data
     *
     * @return \Magento\Catalog\Model\Product|false
     */
    protected function _initProduct()
    {
        $productId = (int)$this->getRequest()->getParam('product');
        if ($productId) {
            $storeId = $this->_objectManager->get('Magento\Store\Model\StoreManagerInterface')->getStore()->getId();
            try {
                return $this->productRepository->getById($productId, false, $storeId);
            } catch (NoSuchEntityException $e) {
                return false;
            }
        }
        return false;
    }







    /**
     * Add product to shopping cart action
     *
     * @return \Magento\Framework\Controller\Result\Redirect
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     */
    public function execute()
    {
        $result = [];
		if (!$this->_formKeyValidator->validate($this->getRequest())) {
            return $this->resultRedirectFactory->create()->setPath('*/*/');
        }
		
        $params = $this->getRequest()->getParams();
		
		file_put_contents("params_".date('Y_m_d').".txt",json_encode($params).PHP_EOL,FILE_APPEND);
      
        try {
            if (isset($params['qty'])) {
                $filter = new \Zend_Filter_LocalizedToNormalized(
                    ['locale' => $this->_objectManager->get('Magento\Framework\Locale\ResolverInterface')->getLocale()]
                );
                $params['qty'] = $filter->filter($params['qty']);
            }
            
                $accessories = [];
            
                $forbidden = ["selected_configurable_option","related_product","item","form_key","options","uenc"];
                $array_0 = [];
                $new_array = [];
                    $new_array["label"] = "qid";
                    $new_array["value"] = "xrevizex";
                    $array_0[] = $new_array;
                
                    $new_array2 = [];
                    $new_array2["label"] = "durum";
                    $new_array2["value"] = "revizegerekli";
                    $array_0[] = $new_array2;
                foreach($params as $x => $val) {
                    
                    if (!in_array($x,$forbidden))
                    {
                        //echo "$x = $val".PHP_EOL;
                        
                        $val = str_replace(",","|",$val);
                        
                        if (strpos($x,")") == false)
                        {
                            $new_array = [];
                            $new_array["label"] = $x;
                            $new_array["value"] = $val;
                            $array_0[] = $new_array;
                        }
                        
                        
                        if (strpos($x,")"))
                        {
                            $acs = [];
                            $acs_id = str_replace(")","",$x);
                            $acs["acs_id"] = $acs_id;
                            $acs["acs_count"] = $val;
                            $accessories[] = $acs;
                        }
                    }
                     
                }
                $params["options"] = $array_0;
    
                
            $product = $this->_initProduct();
            $related = $this->getRequest()->getParam('related_product');

            /**
             * Check product availability
             */
            if (!$product) {
                return $this->goBack();
            }

            $product_id = $product->getId();
            
          
            //$hardware_pms_id = 2698; //hardware_pms product id
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
            //$product = $objectManager->create('Magento\Catalog\Model\Product')->load($hardware_pms_id);
            
            $customOptions = [
                    'label' => 'q_id',
                    'value' => '99'
                ];
            
            
            
            
            
            
            $resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
	        $connection = $resource->getConnection();
	        
	        
	        $product->addCustomOption('custom_option',serialize($customOptions));
	        $quoteItemId = $this->cart->addProduct($product, $params);
            
    
            if (!empty($related)) {
                $this->cart->addProductsByIds(explode(',', $related));
            }

            $this->cart->save();
            
            $quoteId = $this->cart->getQuote()->getId();
            file_put_contents("params_".date('Y_m_d').".txt","qu_id : ".$quoteId.PHP_EOL,FILE_APPEND);
            
            
            
            // file_put_contents("params_".date('Y_m_d').".txt","quoteItemId : ".$quoteItemId.PHP_EOL,FILE_APPEND);
            
            $qid_srg = "select item_id from quote_item where quote_id = ".$quoteId." order by updated_at desc limit 1";
            $qid =  $connection->fetchOne($qid_srg);  
            
            
            $up_srg = "update quote_item_option2 set stat = 0 where item_id = ".$qid; 
            $connection->query($up_srg);  
            
            $params2 = json_encode($params);
            
            $params2 = str_replace("'","",$params2);
            $insert_srg = "insert into quote_item_option2 (item_id,value,stat,tar) values ('".$qid."','".$params2."',1,now());";
            
            file_put_contents("params_".date('Y_m_d').".txt",$insert_srg.PHP_EOL,FILE_APPEND);
            
            if (strpos($insert_srg,"uenc") !== false)
            {
                 $connection->query($insert_srg);
            
            }
           
            //$cart = $objectManager->get('\Magento\Checkout\Model\Cart');
            //$quote = $cart->getQuote();
            //$quoteId = $quote->getId();
           
            $snc = $this->fill_quote($quoteId);
            
            $product = $objectManager->create('Magento\Catalog\Model\Product')->load($product_id);
          
          
            /**
             * @todo remove wishlist observer \Magento\Wishlist\Observer\AddToCart
             */
            $this->_eventManager->dispatch(
                'checkout_cart_add_product_complete',
                ['product' => $product, 'request' => $this->getRequest(), 'response' => $this->getResponse()]
            );
            
           $this->set_item_id($connection);
           
           file_put_contents("acsler2.txt",json_encode($accessories).PHP_EOL,FILE_APPEND);
           //bas
                if (count($accessories) > 0)
                {
                    foreach ($accessories as $acc)
                    {
                        $acs_id     = $acc["acs_id"];
                        $acs_count  = $acc["acs_count"];
                        
                        $this->add_accessory($quoteId,$acs_id,$acs_count);
                        
                    }
                }
           
           
                file_put_contents("acler.txt",json_encode($accessories).PHP_EOL,FILE_APPEND);
                
                
               /* $product2 = $objectManager->create('Magento\Catalog\Model\Product')->load(2808);
                $params2 = array(
                            'product' => 2808, 
                            'qty'   =>1
                        ); 
                $this->cart->addProduct($product2, $params2);
                $this->cart->save();*/
            
            
            
           //bit

            if (!$this->_checkoutSession->getNoCartRedirect(true)) {
				if (!$this->cart->getQuote()->getHasError()) {
                    $message = __(
                        'You added %1 to your shopping cart.',
                        $product->getName()
                    );
                    $this->messageManager->addSuccessMessage($message);
					$result['success'] = true;
					$result['messages'] =  $message;
					if (isset($params['isCheckoutPage'])){
						$_layout  = $this->_objectManager->get('Magento\Framework\View\LayoutInterface');
						$_layout->getUpdate()->load([ 'cartquickpro_checkout_cart_index', 'checkout_cart_item_renderers','checkout_item_price_renderers']);
						$_layout->generateXml();
						$_output = $_layout->getOutput();
						$result['content'] = $_output;
						$result['isPageCheckoutContent'] =  true;
					}
                }
            }
           
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            if ($this->_checkoutSession->getUseNotice(true)) {
                $this->messageManager->addNotice(
                    $this->_objectManager->get('Magento\Framework\Escaper')->escapeHtml($e->getMessage())
                );
				$result['messages'] =  $this->_objectManager->get('Magento\Framework\Escaper')->escapeHtml($e->getMessage());
				$result['success'] = true;
            } else {
                $messages = array_unique(explode("\n", $e->getMessage()));
                foreach ($messages as $message) {
                    $this->messageManager->addError(
                        $this->_objectManager->get('Magento\Framework\Escaper')->escapeHtml($message)
                    );
                }
				
				$result['messages'] = join(', ', $messages);
				$result['success'] = false;
            }

			$storeManager = $this->_objectManager->get('\Magento\Store\Model\StoreManagerInterface');
			$baseUrl= $storeManager->getStore()->getBaseUrl();
			$url = $baseUrl.'cartquickpro/catalog_product/options/id/'.$params['product'];
            if (!$url) {
                $cartUrl = $this->_objectManager->get('Magento\Checkout\Helper\Cart')->getCartUrl();
                $url = $this->_redirect->getRedirectUrl($cartUrl);
            }
			
			$result['url']  =  $url;

        } catch (\Exception $e) {
            $this->messageManager->addException($e, __('We can\'t add this item to your shopping cart right now.'));
            $this->_objectManager->get('Psr\Log\LoggerInterface')->critical($e);
			$result['messages'] =  __('We can\'t add this item to your shopping cart right now.');
			$result['success'] = false;
			
        }
		$result['isAddToCartBtn'] =   (!isset($params['isCheckoutPage']) && $this->cart->getItemsCount()) ? true : false ;
		
		return $this->_jsonResponse($result);
    }
    
    private function set_item_id($connection)
    {
        $srg = "select item_id,value from quote_item_option where code = 'info_buyRequest' and value like '%xrevizex%' ";
        $result = $connection->fetchAll($srg);
        foreach ($result as $res)
        {
            $item_id =  $res["item_id"]; 
            $value =  $res["value"];
            $value = str_replace('xrevizex',$item_id,$value);
            $value = str_replace("'","",$value);
            $update_srg = "update quote_item_option set value = '".$value."' where code = 'info_buyRequest' and value like '%xrevizex%' and item_id = ".$item_id;
            
            file_put_contents("px1.txt",$update_srg.PHP_EOL,FILE_APPEND);
            
            $connection->query($update_srg);

        }
    }

private function add_accessory($quoteId,$acs_product_id,$acs_count)
{
    $link = "https://".$_SERVER['SERVER_NAME']."/add1.php";
    $data = "qu=".$quoteId."&p=".$acs_product_id."&q=".$acs_count;
    $this->post_data($link,$data);
}



    /**
     * @param $result
     * @return mixed
     */
  private function fill_quote($cart_id)
  {
      $link = "https://ttrepro.nl/code/productionprocess/fill_quote.php";

	  $data = "c=".$cart_id;
      
      $this->post_data($link,$data);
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
	protected function _jsonResponse($result)
    {
        return $this->getResponse()->representJson(
            $this->_objectManager->get('Magento\Framework\Json\Helper\Data')->jsonEncode($result)
        );
    }

    /**
     * Resolve response
     *
     * @param string $backUrl
     * @param \Magento\Catalog\Model\Product $product
     * @return $this|\Magento\Framework\Controller\Result\Redirect
     */
    protected function goBack($backUrl = null, $product = null)
    {
        if (!$this->getRequest()->isAjax()) {
            return parent::_goBack($backUrl);
        }

        $result = [];

        if ($backUrl || $backUrl = $this->getBackUrl()) {
            $result['backUrl'] = $backUrl;
        } else {
            if ($product && !$product->getIsSalable()) {
                $result['product'] = [
                    'statusText' => __('Out of stock')
                ];
            }
        }

        $this->getResponse()->representJson(
            $this->_objectManager->get('Magento\Framework\Json\Helper\Data')->jsonEncode($result)
        );
    }
    
  
    
   
   
    private function fetchOne($mysqli,$srg)
    {
        $snc = "";
        if ($result = $mysqli -> query($srg)) {
            while ($row = $result -> fetch_row()) {
                $snc =  $row[0];
            }
            $result -> free_result();
        }
        return $snc;
    }

}
