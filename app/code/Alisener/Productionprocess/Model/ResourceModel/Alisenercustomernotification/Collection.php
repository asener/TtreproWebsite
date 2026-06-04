<?php

namespace Alisener\Productionprocess\Model\ResourceModel\Alisenercustomernotification;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Alisener\Productionprocess\Model\Alisenercustomernotification', 'Alisener\Productionprocess\Model\ResourceModel\Alisenercustomernotification');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>