<?php
namespace Alisener\Productionprocess\Block\Adminhtml\Alisenernewaccount\Edit;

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
        $this->setId('alisenernewaccount_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Alisenernewaccount Information'));
    }
}