<?php

namespace Alisener\Toeslag\Model\Total;

use Magento\Store\Model\ScopeInterface;

class Toeslag extends \Magento\Quote\Model\Quote\Address\Total\AbstractTotal
{

    protected $helperData;

    protected $quoteValidator = null;

    public function __construct(\Magento\Quote\Model\QuoteValidator $quoteValidator,
		\Alisener\Toeslag\Helper\Data $helperData)
    {
        $this->quoteValidator = $quoteValidator;
        $this->helperData = $helperData;
    }

    public function collect(
        \Magento\Quote\Model\Quote $quote,
        \Magento\Quote\Api\Data\ShippingAssignmentInterface $shippingAssignment,
        \Magento\Quote\Model\Quote\Address\Total $total
    )
    {
        parent::collect($quote, $shippingAssignment, $total);
        if (!count($shippingAssignment->getItems())) {
            return $this;
        }

        $enabled = $this->helperData->isModuleEnabledToeslag();
        $minimumOrderAmount = $this->helperData->getMinimumOrderAmountToeslag();
        $subtotal = $total->getTotalAmount('subtotal');
        if ($enabled && $minimumOrderAmount <= $subtotal) {
            $toeslag = $quote->getToeslag();
            $total->setTotalAmount('toeslag', $toeslag);
            $total->setBaseTotalAmount('toeslag', $toeslag);
            $total->setToeslag($toeslag);
            $total->setBaseToeslag($toeslag);
            $quote->setToeslag($toeslag);
            $quote->setBaseToeslag($toeslag);
            $total->setGrandTotal($total->getGrandTotal() + $toeslag);
            $total->setBaseGrandTotal($total->getBaseGrandTotal() + $toeslag);
        }
        return $this;
    }

    public function fetch(\Magento\Quote\Model\Quote $quote, \Magento\Quote\Model\Quote\Address\Total $total)
    {

        $enabled = $this->helperData->isModuleEnabledToeslag();
        $minimumOrderAmount = $this->helperData->getMinimumOrderAmountToeslag();
        $subtotal = $quote->getSubtotal();
        $toeslag = $quote->getToeslag();
        if ($enabled && $minimumOrderAmount <= $subtotal && $toeslag) {
            return [
                'code' => 'toeslag',
                'title' => 'Toeslag',
                'value' => $toeslag
            ];
        } else {
            return array();
        }
    }

    public function getLabel()
    {
        return __('Toeslag');
    }

    protected function clearValues(\Magento\Quote\Model\Quote\Address\Total $total)
    {
        $total->setTotalAmount('subtotal', 0);
        $total->setBaseTotalAmount('subtotal', 0);
        $total->setTotalAmount('tax', 0);
        $total->setBaseTotalAmount('tax', 0);
        $total->setTotalAmount('discount_tax_compensation', 0);
        $total->setBaseTotalAmount('discount_tax_compensation', 0);
        $total->setTotalAmount('shipping_discount_tax_compensation', 0);
        $total->setBaseTotalAmount('shipping_discount_tax_compensation', 0);
        $total->setSubtotalInclTax(0);
        $total->setBaseSubtotalInclTax(0);

    }
}