<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Api\Data;

/**
 * Interface OrderReferenceInterface
 * @api
 */
interface OrderReferenceInterface
{
    /**
     * @return string|null
     */
    public function getReference();

    /**
     * @param string $reference
     * @return null
     */
    public function setReference($reference);
}
