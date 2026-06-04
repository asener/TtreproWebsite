<?php
namespace Vlaggenactie\Offerteitems\Block\Adminhtml\Vlaggenactieofferteitems\Edit;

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
        $this->setId('vlaggenactieofferteitems_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Vlaggenactieofferteitems Information'));
    }
}