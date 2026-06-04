<?php

namespace Vlaggenactie\Offerteitems\Model\ResourceModel\Vlaggenactieofferteoptions;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Vlaggenactie\Offerteitems\Model\Vlaggenactieofferteoptions', 'Vlaggenactie\Offerteitems\Model\ResourceModel\Vlaggenactieofferteoptions');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>