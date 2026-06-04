<?php
namespace Codealist\CustomerAttributes3\Setup;

use Magento\Framework\Setup\InstallDataInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Eav\Model\Entity\Attribute\SetFactory as AttributeSetFactory;
use Magento\Customer\Model\Customer;
/**
 * @codeCoverageIgnore
 */
class InstallData implements InstallDataInterface
{
    /**
     * @var CustomerSetupFactory
     */
    private $customerSetupFactory;
    /**
     * @var AttributeSetFactory
     */
    private $attributeSetFactory;
    /**
     * InstallData constructor.
     * @param CustomerSetupFactory $customerSetupFactory
     * @param AttributeSetFactory $attributeSetFactory
     */
    public function __construct(
        CustomerSetupFactory $customerSetupFactory,
        AttributeSetFactory $attributeSetFactory
    )
    {
        $this->customerSetupFactory = $customerSetupFactory;
        $this->attributeSetFactory = $attributeSetFactory;
    }
    /**
     * @param ModuleDataSetupInterface $setup
     * @param ModuleContextInterface $context
     */
    public function install(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        $setup->startSetup();

        
        
        /** @var \Magento\Customer\Setup\CustomerSetup $customerSetup */
        $customerSetup = $this->customerSetupFactory->create(['setup' => $setup]);
        $customerEntity = $customerSetup->getEavConfig()->getEntityType(Customer::ENTITY);
        $attributeSetId = $customerEntity->getDefaultAttributeSetId();
        $attributeSet = $this->attributeSetFactory->create();
        $attributeGroupId = $attributeSet->getDefaultGroupId($attributeSetId);

        $attributesToAdd = [];



   




        /********* BEGIN: Add SELECT/DROPDOWN attribute ********* */
       /* $attrCode = 'my_select_attribute';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'My Select Attribute',
            'input' => 'select',
            'source' => \Magento\Eav\Model\Entity\Attribute\Source\Table::class,
            'option' => [
                'values' => [ 'A', 'B', 'C' ]
            ],
            'position' => 101,
            'required' => false,
            'default' => false,
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;*/
        /********* END ********* */
        





        $attrCode = 'contactperson';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Contactperson',
            'input' => 'text',
            'position' => 117,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        
        $attrCode = 'web_url';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Web Url',
            'input' => 'text',
            'position' => 117,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        
        $attrCode = 'order_email';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Order Email',
            'input' => 'text',
            'position' => 117,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        
        $attrCode = 'invoice_email';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Invoice Email',
            'input' => 'text',
            'position' => 117,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        
        $attrCode = 'register_kvk_nummer';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Kvk Number',
            'input' => 'text',
            'position' => 117,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        
        
        
        
        
        /********* BEGIN: Add TEXTAREA attribute ********* */
       /* $attrCode = 'my_textarea_attribute';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'text',
            'label' => 'My Textarea Attribute',
            'input' => 'textarea',
            'position' => 101,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;*/
        /********* END ********* */

        /** Add the attributes to the attribute set and the common forms */
       foreach ($attributesToAdd as $code) {
            $attribute = $customerSetup->getEavConfig()->getAttribute(Customer::ENTITY, $code);
            $attribute->addData([
                'attribute_set_id' => $attributeSetId,
                'attribute_group_id' => $attributeGroupId,
                'used_in_forms' => ['adminhtml_customer','customer_account_create']
            ]);
            $attribute->save();
        }

        $setup->startSetup();
    }

}