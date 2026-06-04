<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Model\Data;

use Ulmod\OrderReference\Api\Data\OrderReferenceInterface;
use Magento\Framework\Api\AbstractSimpleObject;

class OrderReference extends AbstractSimpleObject implements OrderReferenceInterface
{
    const REFERENCE_FIELD_NAME = 'um_order_reference';
    
    /**
     * @return string|null
     */
    public function getReference()
    {
        return $this->_get(static::REFERENCE_FIELD_NAME);
    }

    /**
     * @param string $reference
     * @return $this
     */
    public function setReference($reference)
    {
        return $this->setData(static::REFERENCE_FIELD_NAME, $reference);
    }
}
