<?php
namespace NitroPack\NitroPack\Controller\Adminhtml\Report\DiagnosticsReport;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Adminhtml\Report\DiagnosticsReport
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Adminhtml\Report\DiagnosticsReport implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\App\Config\ScopeConfigInterface $_scopeConfig, \NitroPack\NitroPack\Api\NitroServiceInterface $nitro, \NitroPack\NitroPack\Helper\DiagnosticsReport $diagnosticsReportHelper, \Magento\Framework\App\Response\Http\FileFactory $fileFactory, \Magento\Framework\Controller\Result\RawFactory $resultRawFactory, \Magento\Framework\Filesystem $filesystem, \Magento\Framework\Message\ManagerInterface $messageManager, \Magento\Framework\Serialize\SerializerInterface $serializer, \Magento\Framework\Filesystem\Io\File $file)
    {
        $this->___init();
        parent::__construct($context, $_scopeConfig, $nitro, $diagnosticsReportHelper, $fileFactory, $resultRawFactory, $filesystem, $messageManager, $serializer, $file);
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
