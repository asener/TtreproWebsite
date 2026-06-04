<?php
namespace Infogratic\Production\Block\Adminhtml\Alisenerproductionexactlog\Edit;

/**
 * Admin page left menu
 */
class Tabs extends \Magento\Backend\Block\Widget\Tabs
{
    /**
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('alisenerproductionexactlog_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Alisenerproductionexactlog Information'));
    }
}