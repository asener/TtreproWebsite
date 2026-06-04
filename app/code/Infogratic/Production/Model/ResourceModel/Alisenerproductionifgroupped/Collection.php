<?php

namespace Infogratic\Production\Model\ResourceModel\Alisenerproductionifgroupped;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Infogratic\Production\Model\Alisenerproductionifgroupped', 'Infogratic\Production\Model\ResourceModel\Alisenerproductionifgroupped');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>