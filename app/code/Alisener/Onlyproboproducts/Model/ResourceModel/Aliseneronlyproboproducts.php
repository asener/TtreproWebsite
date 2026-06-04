<?php
namespace Alisener\Onlyproboproducts\Model\ResourceModel;

class Aliseneronlyproboproducts extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('alisener_onlyproboproducts', 'id');
    }
}
?>