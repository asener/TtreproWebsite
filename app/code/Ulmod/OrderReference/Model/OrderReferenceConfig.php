<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class OrderReferenceConfig implements ConfigProviderInterface
{
    /**
     *  Config Paths
     */
    const XML_PATH_GENERAL_IS_SHOW_IN_MYACCOUNT = 'ulmod_orderreference/general/is_show_in_myaccount';
    const XML_PATH_GENERAL_MAX_LENGTH = 'ulmod_orderreference/general/max_length';
    const XML_PATH_GENERAL_FIELD_STATE = 'ulmod_orderreference/general/state';
    
    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;
    
    /**
     * @param    ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Check if show order reference to customer account
     *
     * @return bool
     */
    public function isShowReferenceInAccount()
    {
          return $this->scopeConfig->getValue(
              self::XML_PATH_GENERAL_IS_SHOW_IN_MYACCOUNT,
              ScopeInterface::SCOPE_STORE
          );
    }
    
    /**
     * Get order reference max length
     *
     * @return int
     */
    public function getConfig()
    {
        return [
            'max_length' => (int) $this->scopeConfig->getValue(
                self::XML_PATH_GENERAL_MAX_LENGTH,
                ScopeInterface::SCOPE_STORE
            ),
            'um_order_reference_default_state' => (int) $this->scopeConfig->getValue(
                self::XML_PATH_GENERAL_FIELD_STATE,
                ScopeInterface::SCOPE_STORE
            )
        ];
    }
}
