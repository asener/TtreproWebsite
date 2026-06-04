<?php

namespace Infogratic\Production\Model\ResourceModel\Alisenerproductionpriceforproduct;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Infogratic\Production\Model\Alisenerproductionpriceforproduct', 'Infogratic\Production\Model\ResourceModel\Alisenerproductionpriceforproduct');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>