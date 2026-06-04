<?php

namespace Alisener\Neworderattribute\Model\Total;

use Magento\Store\Model\ScopeInterface;

class Extrafee extends \Magento\Quote\Model\Quote\Address\Total\AbstractTotal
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

        $enabled = $this->helperData->isModuleEnabledExtrafee();
        $minimumOrderAmount = $this->helperData->getMinimumOrderAmountExtrafee();
        $subtotal = $total->getTotalAmount('subtotal');
        if ($enabled && $minimumOrderAmount <= $subtotal) {
            $extrafee = $quote->getExtrafee();
            $total->setTotalAmount('extrafee', $extrafee);
            $total->setBaseTotalAmount('extrafee', $extrafee);
            $total->setExtrafee($extrafee);
            $total->setBaseExtrafee($extrafee);
            $quote->setExtrafee($extrafee);
            $quote->setBaseExtrafee($extrafee);
            $total->setGrandTotal($total->getGrandTotal() + $extrafee);
            $total->setBaseGrandTotal($total->getBaseGrandTotal() + $extrafee);
        }
        return $this;
    }

    public function fetch(\Magento\Quote\Model\Quote $quote, \Magento\Quote\Model\Quote\Address\Total $total)
    {

        $enabled = $this->helperData->isModuleEnabledExtrafee();
        $minimumOrderAmount = $this->helperData->getMinimumOrderAmountExtrafee();
        $subtotal = $quote->getSubtotal();
        $extrafee = $quote->getExtrafee();
        if ($enabled && $minimumOrderAmount <= $subtotal && $extrafee) {
            return [
                'code' => 'extrafee',
                'title' => 'Verpakkingkosten',
                'value' => $extrafee
            ];
        } else {
            return array();
        }
    }

    public function getLabel()
    {
        return __('Verpakkingkosten');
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