<?php
namespace Alisener\Productionprocess\Model;

class Alisenertranslation extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Alisener\Productionprocess\Model\ResourceModel\Alisenertranslation');
    }
}
?>