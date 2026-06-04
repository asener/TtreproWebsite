<?php

namespace Alisener\Onlyproboproducts\Model\ResourceModel\Aliseneronlyproboproducts;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Alisener\Onlyproboproducts\Model\Aliseneronlyproboproducts', 'Alisener\Onlyproboproducts\Model\ResourceModel\Aliseneronlyproboproducts');
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }

}
?>