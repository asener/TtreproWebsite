<?php
namespace Vlaggenactie\Offerte\Model\ResourceModel;

class Vlaggenactieofferte extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('vlaggenactie_offerte', 'id');
    }
}
?>