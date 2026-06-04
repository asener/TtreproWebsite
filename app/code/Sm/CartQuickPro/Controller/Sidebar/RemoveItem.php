<?php
/**
 *
 * SM CartQuickPro - Version 1.5.0
 * Copyright (c) 2017 YouTech Company. All Rights Reserved.
 * @license - Copyrighted Commercial Software
 * Author: YouTech Company
 * Websites: http://www.magentech.com
 */
 
namespace Sm\CartQuickPro\Controller\Sidebar;


class RemoveItem extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Magento\Checkout\Model\Sidebar
     */
    protected $sidebar;

    /**
     * @var \Psr\Log\LoggerInterface
     */
    protected $logger;

    /**
     * @var \Magento\Framework\Json\Helper\Data
     */
    protected $jsonHelper;

    /**
     * @var \Magento\Framework\View\Result\PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var \Magento\Framework\Data\Form\FormKey\Validator
     */
    private $formKeyValidator;

    /**
     * Object Manager instance
     *
     * @var \Magento\Framework\ObjectManagerInterface
     */
    protected $_objectManager;

    /**
     * @param \Magento\Framework\App\Action\Context $context
     * @param \Magento\Checkout\Model\Sidebar $sidebar
     * @param \Psr\Log\LoggerInterface $logger
     * @param \Magento\Framework\Json\Helper\Data $jsonHelper
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Checkout\Model\Sidebar $sidebar,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Framework\Json\Helper\Data $jsonHelper,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory
    ) {
        $this->sidebar = $sidebar;
        $this->logger = $logger;
        $this->jsonHelper = $jsonHelper;
        $this->resultPageFactory = $resultPageFactory;
        $this->_objectManager = $context->getObjectManager();
        parent::__construct($context);
    }

    /**
     * @return $this
     */
    public function execute()
    {
		$result = [];
        if (!$this->getFormKeyValidator()->validate($this->getRequest())) {
            return $this->resultRedirectFactory->create()->setPath('*/cart/');
        }
        $itemId = (int)$this->getRequest()->getParam('item_id');
        
        //revizyon ali 
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
        $connection = $resource->getConnection();
        
        $cart_id_srg = "select quote_id from quote_item where item_id = ".$itemId;
            $cart_id = $connection->fetchOne($cart_id_srg);
 
        $pt_srg = "select pt from quote_item where item_id = ".$itemId;
            file_put_contents("sil.txt","1.....".$pt_srg.PHP_EOL,FILE_APPEND);
            $pt = $connection->fetchOne($pt_srg);
            file_put_contents("sil.txt","1.....".$pt.PHP_EOL,FILE_APPEND);
        
		$params = $this->getRequest()->getParams();  
        try {
            $this->sidebar->checkQuoteItem($itemId);
            $this->sidebar->removeQuoteItem($itemId);

			$result['success'] = true;
			$result['messages'] =  __('Item was removed successfully.');
			
			$delete_srg = "delete from quote_item where quote_id = ".$cart_id." and item_id = ".$itemId;
			file_put_contents("sil.txt",$delete_srg.PHP_EOL,FILE_APPEND);
			$connection->query($delete_srg);
			
			$snc_srg = "select * from quote_item where quote_id = ".$cart_id;
            $snc = $connection->fetchAll($snc_srg);
            
            file_put_contents("sil.txt","1.....".json_encode($snc).PHP_EOL,FILE_APPEND);
            
           
            
            
            
            $update_srg = "update quote_item    set hes_rate = 0,
                                                    hes_mode = '',
                                                    price_0 = 0,
                                                    price_1 = 0,
                                                    price_2 = 0,
                                                    price_3 = 0,
                                                    price_4 = 0,
                                                    price_5 = 0,
                                                    price_6 = 0,
                                                    price_7 = 0,
                                                    price_8 = 0,
                                                    price_9 = 0,
                                                    price_10 = 0
            
                                            where pt = '".$pt."' and quote_id = ".$cart_id;
            file_put_contents("sil.txt",$update_srg.PHP_EOL,FILE_APPEND);
            
            $connection->query($update_srg);
            //$connection->commit();
            
            $snc_srg = "select * from quote_item where quote_id = ".$cart_id;
            $snc = $connection->fetchAll($snc_srg);
            
            file_put_contents("sil.txt","2.....".json_encode($snc).PHP_EOL,FILE_APPEND);
        
        
            //$connection->commit();
			
			$link = "http://calculate.ttrepro.nl/calculatecartprice";
			$post_data = "site=Ttrepro&cart_id=".$cart_id;
			
			$this->post_data($link,$post_data);
			
			
			$snc_srg = "select * from quote_item where quote_id = ".$cart_id;
        $snc = $connection->fetchAll($snc_srg);
        
        file_put_contents("sil.txt","3.....".json_encode($snc).PHP_EOL,FILE_APPEND);
			
			
			if (isset($params['isCheckoutPage'])){
				$_layout  = $this->_objectManager->get('Magento\Framework\View\LayoutInterface');
				$_layout->getUpdate()->load([ 'cartquickpro_checkout_cart_index', 'checkout_cart_item_renderers','checkout_item_price_renderers']);
				$_layout->generateXml();
				$_output = $_layout->getOutput();
				$result['content'] = $_output;
				$result['isPageCheckoutContent'] =  true;
			}
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
			$result['success'] = false;
			$result['messages'] =  $e->getMessage();
        } catch (\Exception $e) {
            $this->logger->critical($e);
            $result['success'] = false;
			$result['messages'] =  $e->getMessage();
        }
		$cart = $this->_objectManager->get('Magento\Checkout\Model\Cart');
		$result['isAddToCartBtn'] =   (!isset($params['isCheckoutPage']) && $cart->getSummaryQty()) ? true : false ;
		return $this->_jsonResponse($result);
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

    /**
     * Compile JSON response
     *
     * @param string $error
     * @return \Magento\Framework\App\Response\Http
     */
	protected function _jsonResponse($result)
    {
        return $this->getResponse()->representJson(
             $this->jsonHelper->jsonEncode($result)
        );
    } 
	 
    protected function jsonResponse($error = '')
    {
        $response = $this->sidebar->getResponseData($error);

        return $this->getResponse()->representJson(
            $this->jsonHelper->jsonEncode($response)
        );
    }

    /**
     * @return \Magento\Framework\Data\Form\FormKey\Validator
     * @deprecated
     */
    private function getFormKeyValidator()
    {
        if (!$this->formKeyValidator) {
            $this->formKeyValidator = \Magento\Framework\App\ObjectManager::getInstance()
                ->get(\Magento\Framework\Data\Form\FormKey\Validator::class);
        }
        return $this->formKeyValidator;
    }
}
