<?php
namespace NitroPack\NitroPack\Controller\Adminhtml\Settings\Index;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Adminhtml\Settings\Index
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Adminhtml\Settings\Index implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magento\Framework\App\Config\ScopeConfigInterface $_scopeConfig, \NitroPack\NitroPack\Api\NitroServiceInterface $nitro)
    {
        $this->___init();
        parent::__construct($context, $resultPageFactory, $_scopeConfig, $nitro);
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
