<?php
namespace Conlabz\Teasers\Setup;


use Conlabz\Teasers\Api\Data\TeaserInterface;
use Conlabz\Teasers\Model\Teaser;
use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class InstallSchema implements \Magento\Framework\Setup\InstallSchemaInterface
{
    /**
     * @param SchemaSetupInterface $setup
     * @param ModuleContextInterface $context
     */
    public function install(
        SchemaSetupInterface $setup,
        ModuleContextInterface $context
    ) {
        $installer = $setup;
        $installer->startSetup();

        $table = $installer->getConnection()->newTable(
            $installer->getTable('conlabz_teasers_teaser')
        )->addColumn(
            TeaserInterface::TEASER_ID,
            Table::TYPE_INTEGER,
            null,
            ['identity' => true, 'nullable' => false, 'primary' => true, 'unsigned' => true],
            'Entity ID'
        )->addColumn(
            TeaserInterface::IMAGE,
            Table::TYPE_TEXT,
            255,
            ['nullable' => true],
            'Image'
        )->addColumn(
            TeaserInterface::TITLE,
            Table::TYPE_TEXT,
            255,
            ['nullable' => false],
            'Title'
        )->addColumn(
            TeaserInterface::TEXT,
            Table::TYPE_TEXT,
            65535,
            ['nullable' => true],
            'Text'
        )->addColumn(
            TeaserInterface::SORT_ORDER,
            Table::TYPE_SMALLINT,
            null,
            ['nullable' => false, 'default' => 0],
            'Sort Order'
        )->addColumn(
            TeaserInterface::URL,
            Table::TYPE_TEXT,
            255,
            ['nullable' => true],
            'URL'
        )->addColumn(
            TeaserInterface::URL_TARGET,
            Table::TYPE_TEXT,
            255,
            ['nullable' => true],
            'URL Target'
        )->addColumn(
            TeaserInterface::STORES,
            Table::TYPE_TEXT,
            255,
            ['nullable' => true],
            'Stores'
        )->addColumn(
            TeaserInterface::CREATION_TIME,
            Table::TYPE_TIMESTAMP,
            null,
            ['nullable' => false, 'default' => Table::TIMESTAMP_INIT],
            'Creation Time'
        )->addColumn(
            TeaserInterface::UPDATE_TIME,
            Table::TYPE_TIMESTAMP,
            null,
            ['nullable' => false, 'default' => Table::TIMESTAMP_INIT_UPDATE],
            'Modification Time'
        )->addColumn(
            TeaserInterface::IS_ACTIVE,
            Table::TYPE_SMALLINT,
            null,
            ['nullable' => false, 'default' => '1'],
            'Is Active'
        );
        $installer->getConnection()->createTable($table);
        $installer->endSetup();
    }
}
