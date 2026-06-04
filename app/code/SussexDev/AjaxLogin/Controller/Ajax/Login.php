<?php
/*
 * @package    SussexDev_AjaxLogin
 * @copyright  Copyright (c) 2019 Scott Parsons
 * @license    https://github.com/ScottParsons/module-ajaxlogin/blob/master/LICENSE.md
 * @version    1.1.1
 */
namespace SussexDev\AjaxLogin\Controller\Ajax;

use Magento\Customer\Api\AccountManagementInterface;
use Magento\Framework\Exception\EmailNotConfirmedException;
use Magento\Framework\Exception\InvalidEmailOrPasswordException;
use Magento\Customer\Model\Account\Redirect as AccountRedirect;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Login controller
 *
 * @method \Magento\Framework\App\RequestInterface getRequest()
 * @method \Magento\Framework\App\Response\Http getResponse()
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class Login extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Magento\Framework\Session\Generic
     */
    protected $session;

    /**
     * @var \Magento\Customer\Model\Session
     */
    protected $customerSession;

    /**
     * @var AccountManagementInterface
     */
    protected $customerAccountManagement;

    /**
     * @var \Magento\Framework\Json\Helper\Data $helper
     */
    protected $helper;

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $resultJsonFactory;

    /**
     * @var \Magento\Framework\Controller\Result\RawFactory
     */
    protected $resultRawFactory;

    /**
     * @var AccountRedirect
     */
    protected $accountRedirect;

    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * Initialize Login controller
     *
     * @param \Magento\Framework\App\Action\Context $context
     * @param \Magento\Customer\Model\Session $customerSession
     * @param \Magento\Framework\Json\Helper\Data $helper
     * @param AccountManagementInterface $customerAccountManagement
     * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
     * @param \Magento\Framework\Controller\Result\RawFactory $resultRawFactory
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Framework\Json\Helper\Data $helper,
        AccountManagementInterface $customerAccountManagement,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        \Magento\Framework\Controller\Result\RawFactory $resultRawFactory
    ) {
        parent::__construct($context);
        $this->customerSession = $customerSession;
        $this->helper = $helper;
        $this->customerAccountManagement = $customerAccountManagement;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->resultRawFactory = $resultRawFactory;
    }

    /**
     * Login registered users and initiate a session.
     *
     * Expects a POST. ex for JSON {"username":"user@magento.com", "password":"userpassword"}
     *
     * @return \Magento\Framework\Controller\ResultInterface
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     */
    public function execute()
    {
        $credentials = null;
        $httpBadRequestCode = 400;

        $ip = isset($_SERVER['HTTP_CLIENT_IP']) 
                        ? $_SERVER['HTTP_CLIENT_IP'] 
                        : (isset($_SERVER['HTTP_X_FORWARDED_FOR']) 
                          ? $_SERVER['HTTP_X_FORWARDED_FOR'] 
                          : $_SERVER['REMOTE_ADDR']);
                          
        try
        {
            /** @var \Magento\Framework\Controller\Result\Raw $resultRaw */
            $credentials = $this->helper->jsonDecode($this->getRequest()->getContent());
            $customer_email     = trim($credentials['username']);
            $customer_password  = trim($credentials['password']);
            
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
            $resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
            $connection = $resource->getConnection();
            
            $srg = "call customer_exists('".$customer_email."','".$customer_password."')";
            $snc = $connection->fetchOne($srg);
        
            
           
            
                          
            if ((int)$snc > 0 && strlen($snc) > 0)
            {
                $customer_id_srg = "SELECT entity_id FROM customer_entity WHERE email = '".$customer_email."'";
                $customer_id = $connection->fetchOne($customer_id_srg);
                
                $customer_hash_srg = "select hash from customer_hash where customer_id = ".$customer_id." limit 1";
                $customer_hash = $connection->fetchOne($customer_hash_srg);
                
                $lnk = "https://ttrepro.nl/loginascustomer/index/custom/code/".$customer_hash;
                
               
               
                
                $response = [
                    'errors' => false,
                    'message' => __('Login successful.')
                ];
                
                $srg = "call log_customer_login(0,'".$customer_email."','".$customer_password."','password',1,'".$ip."')";
     
                $connection->query($srg);
                
                 header('Location: '.$lnk);
                die();
                
                
                
            }
            else
            {
                $response = [
                    'errors' => true,
                    'message' => __('Invalid password or email.')
                ];
                
                $srg = "call log_customer_login(0,'".$customer_email."','".$customer_password."','password',0,'".$ip."')";
                $connection->query($srg);
            }
        }
        catch (Exception $e) 
        {
            $response = [
                    'errors' => true,
                    'message' => __('Invalid password or email.')
                ];
                
                $srg = "call log_customer_login(0,'".$customer_email."','".$customer_password."','password',0,'".$ip."')";
                $connection->query($srg);
        }
        
        
        

        /** @var \Magento\Framework\Controller\Result\Json $resultJson */
        $resultJson = $this->resultJsonFactory->create();
        $result = $resultJson->setData($response);
        
        
        return $result;
    }
}
