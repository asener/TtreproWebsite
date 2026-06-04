<?php

namespace Vlaggenactie\Offerteitems\Setup;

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

      //  if (version_compare($context->getVersion(), '1.0.0') < 0){

		$installer->run('CREATE TABLE IF NOT EXISTS vlaggenactie_offerteitems
(
    entity_id int not null auto_increment, 
    offerte_id int,
    quote_item_id int,
    product_name varchar(200),
    options varchar(500),
    qty int,
    price varchar(10),
    tar datetime,
    primary key(entity_id)
)');
$installer->run('CREATE TABLE IF NOT EXISTS vlaggenactie_offerteitemoptions
(
	entity_id int not null auto_increment,
	offerte_id int,
	option_name varchar(100),
	option_value varchar(200),
    primary key(entity_id)
)');


		//demo
//$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
//$scopeConfig = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface');
//$writer = new \Zend\Log\Writer\Stream(BP . '/var/log/updaterates.log');
//$logger = new \Zend\Log\Logger();
//$logger->addWriter($writer);
//$logger->info('updaterates');
//demo 

		//}

        $installer->endSetup();

    }
}