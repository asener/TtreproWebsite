<?php
namespace Alisener\Onlyproboproducts\Block\Adminhtml\Aliseneronlyproboproducts\Edit;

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
        $this->setId('aliseneronlyproboproducts_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Aliseneronlyproboproducts Information'));
    }
}