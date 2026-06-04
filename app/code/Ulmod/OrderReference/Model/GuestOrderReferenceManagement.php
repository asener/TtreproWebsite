<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Model;

use Ulmod\OrderReference\Api\GuestOrderReferenceManagementInterface;
use Magento\Quote\Model\QuoteIdMaskFactory;
use Ulmod\OrderReference\Api\OrderReferenceManagementInterface;
use Ulmod\OrderReference\Api\Data\OrderReferenceInterface;

class GuestOrderReferenceManagement implements GuestOrderReferenceManagementInterface
{
    /**
     * @var QuoteIdMaskFactory
     */
    protected $quoteIdMaskFactory;

    /**
     * @var OrderReferenceManagementInterface
     */
    protected $orderReferenceManagement;
    
    /**
     * GuestOrderReferenceManagement constructor.
     * @param QuoteIdMaskFactory $quoteIdMaskFactory
     * @param OrderReferenceManagementInterface $orderReferenceManagement
     */
    public function __construct(
        QuoteIdMaskFactory $quoteIdMaskFactory,
        OrderReferenceManagementInterface $orderReferenceManagement
    ) {
        $this->quoteIdMaskFactory = $quoteIdMaskFactory;
        $this->orderReferenceManagement = $orderReferenceManagement;
    }

    /**
     * {@inheritDoc}
     */
    public function saveOrderReference(
        $cartId,
        OrderReferenceInterface $orderReference
    ) {
        $quoteIdMask = $this->quoteIdMaskFactory->create()
            ->load($cartId, 'masked_id');
                            
        return $this->orderReferenceManagement->saveOrderReference(
            $quoteIdMask->getQuoteId(),
            $orderReference
        );
    }
}
