<?php
namespace Magento\Customer\Api\Data;

/**
 * ExtensionInterface class for @see \Magento\Customer\Api\Data\AddressInterface
 */
interface AddressExtensionInterface extends \Magento\Framework\Api\ExtensionAttributesInterface
{
    /**
     * @return string|null
     */
    public function getHouseNumber();

    /**
     * @param string $houseNumber
     * @return $this
     */
    public function setHouseNumber($houseNumber);

    /**
     * @return string|null
     */
    public function getToevoeging();

    /**
     * @param string $toevoeging
     * @return $this
     */
    public function setToevoeging($toevoeging);
}
