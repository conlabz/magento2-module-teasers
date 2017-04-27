<?php
namespace Conlabz\Teasers\Model;

use Conlabz\Teasers\Api\Data\TeaserInterface;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

/**
 * Class Teaser
 * @package Conlabz\Teasers\Model
 */
class Teaser extends AbstractModel implements TeaserInterface, IdentityInterface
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

    /**
     * @inheritDoc
     */
    public function getImage()
    {
        return $this->_getData(self::IMAGE);
    }

    /**
     * @inheritDoc
     */
    public function getTitle()
    {
        return $this->_getData(self::TITLE);
    }

    /**
     * @inheritDoc
     */
    public function getCreationTime()
    {
        return $this->_getData(self::CREATION_TIME);
    }

    /**
     * @inheritDoc
     */
    public function getUpdateTime()
    {
        return $this->_getData(self::UPDATE_TIME);
    }

    /**
     * @inheritDoc
     */
    public function isActive()
    {
        return $this->_getData(self::IS_ACTIVE);
    }

    /**
     * @inheritDoc
     */
    public function setImage($image)
    {
        return $this->setData(self::IMAGE, $image);
    }

    /**
     * @inheritDoc
     */
    public function setTitle($title)
    {
        return $this->setData(self::TITLE, $title);
    }

    /**
     * @inheritDoc
     */
    public function activate()
    {
        return $this->setData(self::IS_ACTIVE, 1);
    }

    /**
     * @inheritDoc
     */
    public function deactivate()
    {
        return $this->setData(self::IS_ACTIVE, 0);
    }
}
