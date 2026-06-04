<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Api;

use Ulmod\OrderReference\Api\Data\OrderReferenceInterface;

/**
 * Interface for saving the checkout order reference
 * to the quote for guest users
 * @api
 */
interface GuestOrderReferenceManagementInterface
{
    /**
     * @param string $cartId
     * @param OrderReferenceInterface $orderReference
     * @return \Magento\Checkout\Api\Data\PaymentDetailsInterface
     */
    public function saveOrderReference(
        $cartId,
        OrderReferenceInterface $orderReference
    );
}
