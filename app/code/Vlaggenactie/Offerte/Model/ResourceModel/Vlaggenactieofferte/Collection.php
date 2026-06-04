<?php

namespace Vlaggenactie\Offerte\Model\ResourceModel\Vlaggenactieofferte;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Vlaggenactie\Offerte\Model\Vlaggenactieofferte', 'Vlaggenactie\Offerte\Model\ResourceModel\Vlaggenactieofferte');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>