<?php

namespace Infogratic\Production\Model\ResourceModel\Alisenerproductionmaterialproductprice;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Infogratic\Production\Model\Alisenerproductionmaterialproductprice', 'Infogratic\Production\Model\ResourceModel\Alisenerproductionmaterialproductprice');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>