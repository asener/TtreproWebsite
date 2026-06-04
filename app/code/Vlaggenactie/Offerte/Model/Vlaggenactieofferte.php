<?php
namespace Vlaggenactie\Offerte\Model;

class Vlaggenactieofferte extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('Vlaggenactie\Offerte\Model\ResourceModel\Vlaggenactieofferte');
    }
}
?>