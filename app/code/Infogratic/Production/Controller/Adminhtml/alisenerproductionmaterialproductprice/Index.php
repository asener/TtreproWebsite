<?php

namespace Infogratic\Production\Controller\Adminhtml\alisenerproductionmaterialproductprice;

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
        $resultPage->setActiveMenu('Infogratic_Production::alisenerproductionmaterialproductprice');
        $resultPage->addBreadcrumb(__('Infogratic'), __('Infogratic'));
        $resultPage->addBreadcrumb(__('Manage item'), __('Manage Material Product Price'));
        $resultPage->getConfig()->getTitle()->prepend(__('Manage Material Product Price'));

        return $resultPage;
    }
}
?>
