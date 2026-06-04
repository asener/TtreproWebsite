<?php
namespace Alisener\Productionprocess\Block\Adminhtml\Alisenercustomernotification\Edit;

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
        $this->setId('alisenercustomernotification_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Alisenercustomernotification Information'));
    }
}