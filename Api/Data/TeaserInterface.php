<?php
/**
 * @package Conlabz_Teasers
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */

namespace Conlabz\Teasers\Api\Data;


interface TeaserInterface
{
    const TEASER_ID     = 'teaser_id';
    const IMAGE         = 'image';
    const TITLE         = 'title';
    const CREATION_TIME = 'creation_time';
    const UPDATE_TIME   = 'update_time';
    const IS_ACTIVE     = 'is_active';

    /**
     * @return int
     */
    public function getId();

    /**
     * @return string
     */
    public function getImage();

    /**
     * @return string
     */
    public function getTitle();

    /**
     * @return \DateTime
     */
    public function getCreationTime();

    /**
     * @return \DateTime
     */
    public function getUpdateTime();

    /**
     * @return boolean
     */
    public function isActive();

    /**
     * @param int $id
     * @return mixed
     */
    public function setId($id);

    /**
     * @param string $image
     * @return mixed
     */
    public function setImage($image);

    /**
     * @param string $title
     * @return mixed
     */
    public function setTitle($title);

    /**
     * @return mixed
     */
    public function activate();

    /**
     * @return mixed
     */
    public function deactivate();
}
