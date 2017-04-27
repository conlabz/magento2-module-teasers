<?php
/**
 * @package Conlabz_Teasers
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */

namespace Conlabz\Teasers\Api\Data;


use Magento\Framework\Api\SearchResultsInterface;

interface TeaserSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get items list.
     *
     * @return TeaserInterface[]
     */
    public function getItems();

    /**
     * Set items list.
     *
     * @param TeaserInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
