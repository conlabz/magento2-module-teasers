<?php
/**
 * @package Conlabz_Teasers
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */

namespace Conlabz\Teasers\Api\Data;


interface GroupInterface
{
    const GROUP_ID  = 'group_id';
    const TYPE      = 'type';
    const NAME      = 'name';

    /**
     * @return integer
     */
    public function getId();

    /**
     * @param integer $id
     * @return mixed
     */
    public function setId($id);

    /**
     * @return string
     */
    public function getType();

    /**
     * @param string $type
     * @return mixed
     */
    public function setType($type);

    /**
     * @return string
     */
    public function getName();

    /**
     * @param string $name
     * @return mixed
     */
    public function setName($name);
}
