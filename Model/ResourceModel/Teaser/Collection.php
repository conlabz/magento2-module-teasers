<?php
namespace Conlabz\Teasers\Model\ResourceModel\Teaser;

use Conlabz\Teasers\Model\ResourceModel\Teaser as TeaserResource;
use Conlabz\Teasers\Model\Teaser;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Class Collection
 * @package Conlabz\Teasers\Model\ResourceModel\Teaser
 */
class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(Teaser::class, TeaserResource::class);
    }
}
