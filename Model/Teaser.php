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

    /**
     * @return string
     */
    public function getText()
    {
        return $this->_getData(self::TEXT);
    }

    /**
     * @return int
     */
    public function getSortOrder()
    {
        return $this->_getData(self::SORT_ORDER);
    }

    /**
     * @return string
     */
    public function getUrl()
    {
        return $this->_getData(self::URL);
    }

    /**
     * @return mixed
     */
    public function getUrlTarget()
    {
        return $this->_getData(self::URL_TARGET);
    }

    /**
     * @param string $text
     * @return mixed
     */
    public function setText($text)
    {
        return $this->setData(self::TEXT, $text);
    }

    /**
     * @param int $sortOrder
     * @return mixed
     */
    public function setSortOrder($sortOrder)
    {
        return $this->setData(self::SORT_ORDER, $sortOrder);
    }

    /**
     * @param string $url
     * @return mixed
     */
    public function setUrl($url)
    {
        return $this->setData(self::URL, $url);
    }

    /**
     * @param mixed $urlTarget
     * @return mixed
     */
    public function setUrlTarget($urlTarget)
    {
        return $this->setData(self::URL_TARGET, $urlTarget);
    }

    /**
     * @return array|int[]
     */
    public function getStores()
    {
        return explode(',', $this->_getData(self::STORES));
    }

    /**
     * @param array $stores
     * @return mixed
     */
    public function setStores(array $stores)
    {
        return $this->setData(self::STORES, implode(',', $stores));
    }
}
