<?php
namespace Conlabz\Teasers\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Class Teaser
 * @package Conlabz\Teasers\Model\ResourceModel
 */
class Teaser extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('conlabz_teasers_teaser', 'teaser_id');
    }
}
