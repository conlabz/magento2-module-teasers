<?php
namespace Conlabz\Teasers\Setup;


use Conlabz\Teasers\Api\Data\GroupInterface;
use Conlabz\Teasers\Api\Data\TeaserInterface;
use Conlabz\Teasers\Model\ResourceModel\Group;
use Conlabz\Teasers\Model\ResourceModel\Teaser;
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

        $teaserTable = $installer->getConnection()->newTable(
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
        $installer->getConnection()->createTable($teaserTable);

        $groupTable = $installer->getConnection()->newTable(
            $installer->getTable(Group::TABLE)
        )->addColumn(
            GroupInterface::GROUP_ID,
            Table::TYPE_INTEGER,
            null,
            ['identity' => true, 'nullable' => false, 'primary' => true, 'unsigned' => true],
            'Entity ID'
        )->addColumn(
            GroupInterface::NAME,
            Table::TYPE_TEXT,
            255,
            ['nullable' => false],
            'Name'
        )->addColumn(
            GroupInterface::TYPE,
            Table::TYPE_TEXT,
            255,
            ['nullable' => false],
            'Type'
        );
        $installer->getConnection()->createTable($groupTable);

        $teaserGroupTable = $installer->getConnection()->newTable(
            $installer->getTable(Teaser::TABLE_RELATION)
        )->addColumn(
            TeaserInterface::TEASER_ID,
            Table::TYPE_INTEGER,
            null,
            ['nullable' => false, 'unsigned' => true]
        )->addColumn(
            GroupInterface::GROUP_ID,
            Table::TYPE_INTEGER,
            null,
            ['nullable' => false, 'unsigned' => true]
        );
        $installer->getConnection()->createTable($teaserGroupTable);

        $installer->getConnection()->addIndex(
            $installer->getTable(Teaser::TABLE_RELATION),
            $installer->getIdxName(Teaser::TABLE_RELATION, TeaserInterface::TEASER_ID),
            TeaserInterface::TEASER_ID
        );

        $installer->getConnection()->addIndex(
            $installer->getTable(Teaser::TABLE_RELATION),
            $installer->getIdxName(Teaser::TABLE_RELATION, GroupInterface::GROUP_ID),
            GroupInterface::GROUP_ID
        );
        
        $installer->getConnection()->addForeignKey(
            $installer->getFkName(
                $installer->getTable(Teaser::TABLE_RELATION),
                TeaserInterface::TEASER_ID,
                $installer->getTable(Teaser::TABLE),
                TeaserInterface::TEASER_ID
            ),
            $installer->getTable(Teaser::TABLE_RELATION),
            TeaserInterface::TEASER_ID,
            $installer->getTable(Teaser::TABLE),
            TeaserInterface::TEASER_ID
        );

        $installer->getConnection()->addForeignKey(
            $installer->getFkName(
                $installer->getTable(Teaser::TABLE_RELATION),
                GroupInterface::GROUP_ID,
                $installer->getTable(Group::TABLE),
                GroupInterface::GROUP_ID
            ),
            $installer->getTable(Teaser::TABLE_RELATION),
            GroupInterface::GROUP_ID,
            $installer->getTable(Group::TABLE),
            GroupInterface::GROUP_ID
        );

        $installer->endSetup();
    }
}
