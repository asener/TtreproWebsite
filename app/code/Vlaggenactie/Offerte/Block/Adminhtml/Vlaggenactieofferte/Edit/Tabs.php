<?php
namespace Vlaggenactie\Offerte\Block\Adminhtml\Vlaggenactieofferte\Edit;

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
        $this->setId('vlaggenactieofferte_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Vlaggenactieofferte Information'));
    }
}