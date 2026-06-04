<?php

namespace Vlaggenactie\Offerteitems\Model\ResourceModel\Vlaggenactieofferteitems;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Vlaggenactie\Offerteitems\Model\Vlaggenactieofferteitems', 'Vlaggenactie\Offerteitems\Model\ResourceModel\Vlaggenactieofferteitems');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>