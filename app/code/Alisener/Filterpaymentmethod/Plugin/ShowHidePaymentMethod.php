<?php
namespace Alisener\Filterpaymentmethod\Plugin;

use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Api\Data\CartInterface;
use Magento\Checkout\Model\Session;
use Magento\Customer\Model\Session as CustomerSession;

class ShowHidePaymentMethod
{
    protected $checkoutSession;
    protected $customerSession;

    public function __construct(Session $checkoutSession, CustomerSession $customerSession)
    {
        $this->checkoutSession = $checkoutSession;
        $this->customerSession = $customerSession;
    }

    public function afterIsAvailable(\Magento\Payment\Model\Method\AbstractMethod $subject, $result, CartInterface $quote = null)
    {
        
        if ($subject->getCode() == 'mollie') { // replace payment_method_code_to_hide with the code of the payment method you want to hide
            $customer = $this->customerSession->getCustomer();
            $attributeValue = $customer->getCustomAttributesValue('attribute_code'); // replace attribute_code with the code of the customer attribute you want to filter by
            $allowedAttributeValues = array('value_1', 'value_2'); // replace with allowed attribute values
            if (!in_array($attributeValue, $allowedAttributeValues)) {
                return false;
            }
        }
        return $result;
    }
}
