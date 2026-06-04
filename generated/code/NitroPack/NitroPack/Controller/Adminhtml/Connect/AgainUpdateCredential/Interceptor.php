<?php
namespace NitroPack\NitroPack\Controller\Adminhtml\Connect\AgainUpdateCredential;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Adminhtml\Connect\AgainUpdateCredential
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Adminhtml\Connect\AgainUpdateCredential implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \NitroPack\NitroPack\Api\NitroServiceInterface $nitro, \NitroPack\NitroPack\Helper\AdminFrontendUrl $urlHelper, \NitroPack\NitroPack\Helper\NitroPackConfigHelper $_helper, \Magento\Store\Model\StoreManagerInterface $storeManager)
    {
        $this->___init();
        parent::__construct($context, $nitro, $urlHelper, $_helper, $storeManager);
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
