<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Api;

use Ulmod\OrderReference\Api\Data\OrderReferenceInterface;

/**
 * Interface for saving the checkout order reference
 * to the quote for logged in users
 * @api
 */
interface OrderReferenceManagementInterface
{
    /**
     * @param int $cartId
     * @param OrderReferenceInterface $orderReference
     * @return string
     */
    public function saveOrderReference(
        $cartId,
        OrderReferenceInterface $orderReference
    );
}
