<?php
namespace Vlaggenactie\Offerteitems\Model\ResourceModel;

class Vlaggenactieofferteitems extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('vlaggenactie_offerteitems', 'entity_id');
    }
}
?>