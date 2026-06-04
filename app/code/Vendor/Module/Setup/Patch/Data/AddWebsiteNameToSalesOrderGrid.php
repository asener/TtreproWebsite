<?php  
namespace Vendor\Module\Setup\Patch\Data;  

use Magento\Framework\Setup\ModuleDataSetupInterface;  
use Magento\Framework\Setup\Patch\DataPatchInterface;  
use Magento\Sales\Setup\SalesSetup;  
use Magento\Sales\Setup\SalesSetupFactory;  
use Magento\Store\Model\StoreManagerInterface;  

class AddWebsiteNameToSalesOrderGrid implements DataPatchInterface  
{  
    /**  
     * @var ModuleDataSetupInterface  
     */  
    private $moduleDataSetup;  

    /**  
     * @var SalesSetupFactory  
     */  
    private $salesSetupFactory;  

    /**  
     * @var StoreManagerInterface  
     */  
    private $storeManager;  

    public function __construct(  
        ModuleDataSetupInterface $moduleDataSetup,  
        SalesSetupFactory $salesSetupFactory,  
        StoreManagerInterface $storeManager  
    ) {  
        $this->moduleDataSetup = $moduleDataSetup;  
        $this->salesSetupFactory = $salesSetupFactory;  
        $this->storeManager = $storeManager;  
    }  

    public function apply()  
    {  
        /** @var SalesSetup $salesSetup */  
        $salesSetup = $this->salesSetupFactory->create(['setup' => $this->moduleDataSetup]);  
        $salesSetup->addAttribute(  
            \Magento\Sales\Model\Order::ENTITY,  
            'website_name',  
            [  
                'type' => 'varchar',  
                'length' => 255,  
                'visible' => true,  
                'required' => false,  
                'user_defined' => true,  
                'label' => 'Website Name',  
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,  
                'used_in_product_listing' => true,  
                'source' => \Vendor\Module\Model\Config\Source\WebsiteOptions::class  
            ]  
        );  
    }  

    public static function getDependencies()  
    {  
        return [];  
    }  

    public function getAliases()  
    {  
        return [];  
    }  
}  