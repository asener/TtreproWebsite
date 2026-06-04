<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Plugin\Block\Adminhtml;

use Ulmod\OrderReference\Model\Data\OrderReference;
use Magento\Sales\Block\Adminhtml\Order\View\Info as ViewInfo;

class SalesOrderViewInfo
{
    /**
     * @param ViewInfo $subjects
     * @param string $result
     * @return string
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function afterToHtml(
        ViewInfo $subject,
        $result
    ) {
        $referenceBlock = $subject->getLayout()
            ->getBlock('ulmod_order_references');
            
        if ($referenceBlock !== false) {
            $referenceBlock->setOrderReference($subject->getOrder()
                ->getData(OrderReference::REFERENCE_FIELD_NAME));
            $result = $result . $referenceBlock->toHtml();
        }
        
        return $result;
    }
}
