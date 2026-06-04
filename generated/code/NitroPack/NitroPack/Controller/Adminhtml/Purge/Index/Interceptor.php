<?php
namespace NitroPack\NitroPack\Controller\Adminhtml\Purge\Index;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Adminhtml\Purge\Index
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Adminhtml\Purge\Index implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \NitroPack\NitroPack\Helper\VarnishHelper $varnishHelper, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Magento\Framework\App\RequestInterface $request)
    {
        $this->___init();
        parent::__construct($context, $varnishHelper, $resultPageFactory, $request);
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
