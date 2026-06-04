<?php
namespace NitroPack\NitroPack\Controller\Remote\Index;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Remote\Index
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Remote\Index implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \NitroPack\NitroPack\Api\NitroServiceInterface $nitro, \NitroPack\NitroPack\Helper\VarnishHelper $varnishHelper, \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig, \Magento\Store\Model\StoreManagerInterface $storeManager, \Magento\Store\Api\StoreRepositoryInterface $storeRepository, \Magento\Framework\App\RequestInterface $request)
    {
        $this->___init();
        parent::__construct($context, $nitro, $varnishHelper, $scopeConfig, $storeManager, $storeRepository, $request);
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
