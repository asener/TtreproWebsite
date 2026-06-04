<?php
namespace Alisener\Productionprocess\Model\ResourceModel;

class Alisenercustomernotification extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('productionprocess_customernotification', 'id');
    }
}
?>