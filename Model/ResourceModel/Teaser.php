<?php
namespace Conlabz\Teasers\Model\ResourceModel;

use Conlabz\Teasers\Api\Data\TeaserInterface;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Class Teaser
 * @package Conlabz\Teasers\Model\ResourceModel
 */
class Teaser extends AbstractDb
{
    const TABLE = 'conlabz_teasers_teaser';
    const TABLE_RELATION = 'conlabz_teasers_teaser_group';

    protected function _construct()
    {
        $this->_init(self::TABLE, TeaserInterface::TEASER_ID);
    }
}
