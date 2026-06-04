<?php

namespace Vlaggenactie\Offerte\Setup;

use Magento\Framework\Setup\InstallSchemaInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\DB\Adapter\AdapterInterface;

class InstallSchema implements InstallSchemaInterface
{
    public function install(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;

        $installer->startSetup();

        //if (version_compare($context->getVersion(), '1.0.0') < 0){

		$installer->run('CREATE TABLE IF NOT EXISTS vlaggenactie_offerte(
                            id int not null auto_increment, 
                            offer_content varchar(2000), 
                            customer_name varchar(200),
                            customer_email varchar(200),
                            customer_phone varchar(200),
                            primary key(id))');




		//}

        $installer->endSetup();

    }
}