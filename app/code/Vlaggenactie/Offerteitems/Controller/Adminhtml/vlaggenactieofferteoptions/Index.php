<?php

namespace Vlaggenactie\Offerteitems\Controller\Adminhtml\vlaggenactieofferteoptions;

use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends \Magento\Backend\App\Action
{
    /**
     * @var PageFactory
     */
    protected $resultPagee;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * Index action
     *
     * @return void
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Vlaggenactie_Offerteitems::vlaggenactieofferteoptions');
        $resultPage->addBreadcrumb(__('Vlaggenactie'), __('Vlaggenactie'));
        $resultPage->addBreadcrumb(__('Manage item'), __('Manage Vlaggenactieofferteoptions'));
        $resultPage->getConfig()->getTitle()->prepend(__('Manage Vlaggenactieofferteoptions'));

        return $resultPage;
    }
}
?>