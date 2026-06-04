<?php

namespace Alisener\Productionprocess\Model\ResourceModel\Alisenerroles;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Alisener\Productionprocess\Model\Alisenerroles', 'Alisener\Productionprocess\Model\ResourceModel\Alisenerroles');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>