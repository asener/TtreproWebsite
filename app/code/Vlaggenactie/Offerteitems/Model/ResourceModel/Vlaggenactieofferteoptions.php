<?php
namespace Vlaggenactie\Offerteitems\Model\ResourceModel;

class Vlaggenactieofferteoptions extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('vlaggenactie_offerteitemoptions', 'entity_id');
    }
}
?>