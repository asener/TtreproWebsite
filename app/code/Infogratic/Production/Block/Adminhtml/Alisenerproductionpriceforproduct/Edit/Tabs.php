<?php
namespace Infogratic\Production\Block\Adminhtml\Alisenerproductionpriceforproduct\Edit;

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
        $this->setId('alisenerproductionpriceforproduct_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Alisenerproductionpriceforproduct Information'));
    }
}