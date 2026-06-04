<?php
namespace Magento\Customer\Api\Data;

/**
 * Extension class for @see \Magento\Customer\Api\Data\AddressInterface
 */
class AddressExtension extends \Magento\Framework\Api\AbstractSimpleObject implements AddressExtensionInterface
{
    /**
     * @return string|null
     */
    public function getHouseNumber()
    {
        return $this->_get('house_number');
    }

    /**
     * @param string $houseNumber
     * @return $this
     */
    public function setHouseNumber($houseNumber)
    {
        $this->setData('house_number', $houseNumber);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getToevoeging()
    {
        return $this->_get('toevoeging');
    }

    /**
     * @param string $toevoeging
     * @return $this
     */
    public function setToevoeging($toevoeging)
    {
        $this->setData('toevoeging', $toevoeging);
        return $this;
    }
}
