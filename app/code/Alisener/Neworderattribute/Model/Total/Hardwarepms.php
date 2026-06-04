<?php

namespace Alisener\Neworderattribute\Model\Total;

use Magento\Store\Model\ScopeInterface;

class Hardwarepms extends \Magento\Quote\Model\Quote\Address\Total\AbstractTotal
{

    protected $helperData;

    protected $quoteValidator = null;

    public function __construct(\Magento\Quote\Model\QuoteValidator $quoteValidator,
		\Alisener\Neworderattribute\Helper\Data $helperData)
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

        $enabled = $this->helperData->isModuleEnabledHardwarepms();
        $minimumOrderAmount = $this->helperData->getMinimumOrderAmountHardwarepms();
        $subtotal = $total->getTotalAmount('subtotal');
        if ($enabled && $minimumOrderAmount <= $subtotal) {
            /*$hardwarepms = $quote->getHardwarepms();
            $total->setTotalAmount('hardwarepms', $hardwarepms);
            $total->setBaseTotalAmount('hardwarepms', $hardwarepms);
            $total->setHardwarepms($hardwarepms);
            $total->setBaseHardwarepms($hardwarepms);
            $quote->setHardwarepms($hardwarepms);
            $quote->setBaseHardwarepms($hardwarepms);
            $total->setGrandTotal($total->getGrandTotal() + $hardwarepms);
            $total->setBaseGrandTotal($total->getBaseGrandTotal() + $hardwarepms);*/
        }
        return $this;
    }

    public function fetch(\Magento\Quote\Model\Quote $quote, \Magento\Quote\Model\Quote\Address\Total $total)
    {

        $enabled = $this->helperData->isModuleEnabledHardwarepms();
        $minimumOrderAmount = $this->helperData->getMinimumOrderAmountHardwarepms();
        $subtotal = $quote->getSubtotal();
        $hardwarepms = $quote->getHardwarepms();
        if ($enabled && $minimumOrderAmount <= $subtotal && $hardwarepms) {
            return [
                'code' => 'hardwarepms',
                'title' => 'Geprint PMS controle',
                'value' => $hardwarepms
            ];
        } else {
            return array();
        }
    }

    public function getLabel()
    {
        return __('Geprint PMS controle');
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