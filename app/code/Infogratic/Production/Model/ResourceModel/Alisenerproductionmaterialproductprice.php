<?php
namespace Infogratic\Production\Model\ResourceModel;

class Alisenerproductionmaterialproductprice extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('alisener_materialproductprice', 'id');
    }
}
?>