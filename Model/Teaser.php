<?php
namespace Conlabz\Teasers\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

/**
 * Class Teaser
 * @package Conlabz\Teasers\Model
 */
class Teaser extends AbstractModel implements IdentityInterface
{
    const CACHE_TAG = 'conlabz_teasers_teaser';

    protected function _construct()
    {
        $this->_init(ResourceModel\Teaser::class);
    }

    /**
     * @return array
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }
}
