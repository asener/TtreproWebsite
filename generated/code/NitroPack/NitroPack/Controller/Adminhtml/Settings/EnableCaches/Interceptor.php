<?php
namespace NitroPack\NitroPack\Controller\Adminhtml\Settings\EnableCaches;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Adminhtml\Settings\EnableCaches
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Adminhtml\Settings\EnableCaches implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \NitroPack\NitroPack\Api\NitroServiceInterface $nitro, \Magento\Framework\App\Cache\TypeListInterface $cacheTypeList, \NitroPack\NitroPack\Helper\NitroPackConfigHelper $_helper, \Magento\Framework\App\Config\ScopeConfigInterface $_scopeConfig, \Magento\Framework\App\Config\Storage\WriterInterface $configWriter, \Magento\Framework\App\Cache\StateInterface $cacheState, \Magento\Framework\App\Cache\Frontend\Pool $cacheFrontendPool)
    {
        $this->___init();
        parent::__construct($context, $nitro, $cacheTypeList, $_helper, $_scopeConfig, $configWriter, $cacheState, $cacheFrontendPool);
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
