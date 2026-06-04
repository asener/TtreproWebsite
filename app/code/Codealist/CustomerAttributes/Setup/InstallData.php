<?php
namespace Codealist\CustomerAttributes\Setup;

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
        file_put_contents("xxxx.txt","2");
        
        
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
        




        /********* BEGIN: Add TEXT attribute ********* */
        $attrCode = 'client_id';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Client ID',
            'input' => 'text',
            'position' => 100,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        /********* END ********* */

  /********* BEGIN: Add TEXT attribute ********* */
        $attrCode = 'customer_exact_id';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Customer Exact ID',
            'input' => 'text',
            'position' => 101,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        /********* END ********* */

  /********* BEGIN: Add TEXT attribute ********* */
        $attrCode = 'contactperson';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Contact Person',
            'input' => 'text',
            'position' => 102,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        /********* END ********* */



  /********* BEGIN: Add TEXT attribute ********* */
        $attrCode = 'days_to_invoice';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Days to Invoice',
            'input' => 'text',
            'position' => 103,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        /********* END ********* */



  /********* BEGIN: Add TEXT attribute ********* */
        $attrCode = 'web_url';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Web Url',
            'input' => 'text',
            'position' => 104,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        /********* END ********* */

     /********* BEGIN: Add CHECKBOX attribute ********* */
        $attrCode = 'customer_canpaywithmollie';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'int',
            'label' => 'Customer can pay with mollie',
            'input' => 'boolean',
            'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
            'position' => 105,
            'required' => false,
            'default' => false,
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        /********* END ********* */
      


        $attrCode = 'customer_limit';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Customer Limit',
            'input' => 'text',
            'position' => 106,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;


   /********* BEGIN: Add CHECKBOX attribute ********* */
        $attrCode = 'customer_status';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'int',
            'label' => 'Customer Status',
            'input' => 'boolean',
            'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
            'position' => 107,
            'required' => false,
            'default' => false,
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;
        /********* END ********* */



        $attrCode = 'order_email';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Order Email',
            'input' => 'text',
            'position' => 108,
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
            'position' => 109,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;


        
        $attrCode = 'remaining_limit';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Remaining Limit',
            'input' => 'text',
            'position' => 110,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;

        
        $attrCode = 'journal_code';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Journal Code',
            'input' => 'text',
            'position' => 111,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;


         
        $attrCode = 'register_telefonnummer';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Telephone Number',
            'input' => 'text',
            'position' => 112,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;    

        
        $attrCode = 'register_kvk_nummer';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'KVK-nummer',
            'input' => 'text',
            'position' => 113,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;



        $attrCode = 'register_onderneming';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Onderneming',
            'input' => 'text',
            'position' => 114,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;

        
        $attrCode = 'register_medewerkers';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Medewerkers',
            'input' => 'text',
            'position' => 115,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;


        $attrCode = 'register_functie';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Functie',
            'input' => 'text',
            'position' => 115,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;


        
        $attrCode = 'register_vraag';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Vraag',
            'input' => 'text',
            'position' => 116,
            'required' => false,
            'default' => "",
            'system' => false
        ]);
        $attributesToAdd[] = $attrCode;

        $attrCode = 'customer_company';
        $customerSetup->addAttribute(Customer::ENTITY, $attrCode, [
            'type' => 'varchar',
            'label' => 'Company',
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
                'used_in_forms' => ['adminhtml_customer']
            ]);
            $attribute->save();
        }

        $setup->startSetup();
    }

}