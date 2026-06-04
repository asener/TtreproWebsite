<?php
namespace NitroPack\NitroPack\Controller\Adminhtml\Settings\EnableSafeMode;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Adminhtml\Settings\EnableSafeMode
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Adminhtml\Settings\EnableSafeMode implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \NitroPack\NitroPack\Api\NitroServiceInterface $nitro, \NitroPack\NitroPack\Helper\NitroPackConfigHelper $_helper, \Magento\Framework\App\Config\ScopeConfigInterface $_scopeConfig, \Magento\Framework\Data\Form\FormKey\Validator $formKeyValidator, \NitroPack\NitroPack\Helper\VarnishHelper $varnishHelper)
    {
        $this->___init();
        parent::__construct($context, $nitro, $_helper, $_scopeConfig, $formKeyValidator, $varnishHelper);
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
