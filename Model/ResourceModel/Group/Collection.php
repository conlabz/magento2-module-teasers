<?php
/**
 * @package Conlabz_Teasers
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */

namespace Conlabz\Teasers\Model\ResourceModel\Group;


use Conlabz\Teasers\Api\Data\GroupInterface;
use Conlabz\Teasers\Model\Group;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(Group::class, GroupInterface::GROUP_ID);
    }
}
