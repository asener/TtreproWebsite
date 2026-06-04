<?php

namespace Vlaggenactie\Offerte\Controller\Adminhtml\vlaggenactieofferte;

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
        $resultPage->setActiveMenu('Vlaggenactie_Offerte::vlaggenactieofferte');
        $resultPage->addBreadcrumb(__('Vlaggenactie'), __('Vlaggenactie'));
        $resultPage->addBreadcrumb(__('Manage item'), __('Manage Vlaggenactieofferte'));
        $resultPage->getConfig()->getTitle()->prepend(__('Manage Vlaggenactieofferte'));

        return $resultPage;
    }
}
?>