<?php
namespace Mollie\Payment\Controller\ApplePay\ShippingMethods;

/**
 * Interceptor class for @see \Mollie\Payment\Controller\ApplePay\ShippingMethods
 */
class Interceptor extends \Mollie\Payment\Controller\ApplePay\ShippingMethods implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \Magento\Quote\Api\CartRepositoryInterface $cartRepository, \Magento\Quote\Api\GuestCartRepositoryInterface $guestCartRepository, \Magento\Quote\Api\GuestShippingMethodManagementInterface $guestShippingMethodManagement, \Magento\Quote\Api\Data\AddressInterfaceFactory $addressFactory, \Magento\Quote\Api\PaymentMethodManagementInterface $paymentMethodManagement, \Magento\Quote\Api\Data\PaymentInterfaceFactory $paymentInterfaceFactory, \Magento\Quote\Model\Quote\TotalsCollector $totalsCollector)
    {
        $this->___init();
        parent::__construct($context, $cartRepository, $guestCartRepository, $guestShippingMethodManagement, $addressFactory, $paymentMethodManagement, $paymentInterfaceFactory, $totalsCollector);
    }

    /**
     * {@inheritdoc}
     */
    public function execute()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'execute');
        return $pluginInfo ? $this->___callPlugins('execute', func_get_args(), $pluginInfo) : parent::execute();
    }

    /**
     * {@inheritdoc}
     */
    public function dispatch(\Magento\Framework\App\RequestInterface $request)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'dispatch');
        return $pluginInfo ? $this->___callPlugins('dispatch', func_get_args(), $pluginInfo) : parent::dispatch($request);
    }
}
