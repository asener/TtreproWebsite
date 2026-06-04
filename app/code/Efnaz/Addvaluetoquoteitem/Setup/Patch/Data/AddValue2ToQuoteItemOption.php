<?php
namespace Efnaz\Addvaluetoquoteitem\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\DB\Adapter\AdapterInterface;

class AddValue2ToQuoteItemOption implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
    }

    /**
     * @inheritdoc
     */
    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        
        $connection = $this->moduleDataSetup->getConnection();
        $tableName = $this->moduleDataSetup->getTable('quote_item_option');
        
        // Sütunun var olup olmadığını kontrol et
        if (!$connection->tableColumnExists($tableName, 'value2')) {
            $connection->addColumn(
                $tableName,
                'value2',
                [
                    'type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                    'length' => '64k',
                    'nullable' => true,
                    'comment' => 'Value 2',
                    'after' => 'value'
                ]
            );
            
            // Başarılı ekleme için log
            $logMessage = date('Y-m-d H:i:s') . ' - value2 column successfully added to quote_item_option table';
            file_put_contents(BP . '/var/log/efnaz_addvalue2.log', $logMessage . PHP_EOL, FILE_APPEND);
        }
        
        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * @inheritdoc
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * @inheritdoc
     */
    public function getAliases()
    {
        return [];
    }
}