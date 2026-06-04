<?php
namespace NitroPack\NitroPack\Controller\Webhook\CacheClear;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Webhook\CacheClear
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Webhook\CacheClear implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \Magento\Framework\App\RequestInterface $request, \Magento\Framework\App\Config\ScopeConfigInterface $_scopeConfig, \NitroPack\NitroPack\Helper\VarnishHelper $varnishHelper)
    {
        $this->___init();
        parent::__construct($context, $request, $_scopeConfig, $varnishHelper);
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
