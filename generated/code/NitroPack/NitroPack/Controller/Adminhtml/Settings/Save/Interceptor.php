<?php
namespace NitroPack\NitroPack\Controller\Adminhtml\Settings\Save;

/**
 * Interceptor class for @see \NitroPack\NitroPack\Controller\Adminhtml\Settings\Save
 */
class Interceptor extends \NitroPack\NitroPack\Controller\Adminhtml\Settings\Save implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\App\RequestInterface $request, \NitroPack\NitroPack\Api\NitroServiceInterface $nitro, \NitroPack\NitroPack\Helper\AdminFrontendUrl $urlHelper, \NitroPack\NitroPack\Helper\SitemapHelper $sitemapHelper, \NitroPack\NitroPack\Helper\NitroPackConfigHelper $nitroPackConfigHelper)
    {
        $this->___init();
        parent::__construct($context, $request, $nitro, $urlHelper, $sitemapHelper, $nitroPackConfigHelper);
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
