<?php

namespace Alisener\Onlyproboproducts\Controller\Adminhtml\aliseneronlyproboproducts;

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
        $resultPage->setActiveMenu('Alisener_Onlyproboproducts::aliseneronlyproboproducts');
        $resultPage->addBreadcrumb(__('TTrepro'), __('TTrepro'));
        $resultPage->addBreadcrumb(__('Manage item'), __('Manage Only Probo Products'));
        $resultPage->getConfig()->getTitle()->prepend(__('Manage Only Probo Products'));

        return $resultPage;
    }
}
?>