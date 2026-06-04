<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Block\Order;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Ulmod\OrderReference\Model\Data\OrderReference;
use Magento\Framework\Registry;
use Magento\Sales\Model\Order;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Ulmod\OrderReference\Model\OrderReferenceConfig;

class Reference extends Template
{
    /**
     * @var OrderReferenceConfig
     */
    protected $orderReferenceConfig;
    
    /**
     * @var Registry
     */
    protected $coreRegistry = null;

    /**
     * @param    Context $context
     * @param    Registry $registry
     * @param    OrderReferenceConfig $orderReferenceConfig
     * @param   array $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        OrderReferenceConfig $orderReferenceConfig,
        array $data = []
    ) {
        $this->coreRegistry = $registry;
        $this->orderReferenceConfig = $orderReferenceConfig;
        $this->_isScopePrivate = true;
        $this->_template = 'order/view/reference.phtml';
        parent::__construct($context, $data);
    }
    
    /**
     * Check if show order reference to customer account
     *
     * @return bool
     */
    public function isShowReferenceInAccount()
    {
        return $this->orderReferenceConfig->isShowReferenceInAccount();
    }
    
    /**
     * Get Order
     *
     * @return array|null
     */
    public function getOrder()
    {
        return $this->coreRegistry->registry('current_order');
    }

    /**
     * Get Order Reference
     *
     * @return string
     */
    public function getOrderReference()
    {
        return trim($this->getOrder()->getData(OrderReference::REFERENCE_FIELD_NAME));
    }

    /**
     * Retrieve html reference
     *
     * @return string
     */
    public function getOrderReferenceHtml()
    {
        return nl2br($this->escapeHtml($this->getOrderReference()));
    }

    /**
     * Check if has order reference
     *
     * @return bool
     */
    public function hasOrderReference()
    {
        return strlen($this->getOrderReference()) > 0;
    }
}
